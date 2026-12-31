<?php

namespace App\Support;

use Closure;
use Illuminate\Database\Connection;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PracticeCatalogAdmin
{
    public readonly string $level;

    public readonly ?object $class;

    public readonly ?object $subject;

    private readonly Connection $db;

    public function __construct(private readonly Request $request)
    {
        $this->db = DB::connection('supabase_progress');
        $this->level = $request->route('catalogLevel');
        $classId = $request->route('classId');
        $subjectId = $request->route('subjectId');
        $this->class = $classId ? $this->db->table('classes')->find($classId) : null;
        abort_if($classId && ! $this->class, 404);
        $this->subject = $subjectId ? $this->db->table('subjects')->where('class_id', $classId)->find($subjectId) : null;
        abort_if($subjectId && ! $this->subject, 404);
    }

    /** @return array<string, mixed> */
    public function page(): array
    {
        $edit = $this->requestedEntry('edit');
        $remove = $this->requestedEntry('remove');
        $rows = $this->entries()->orderBy($this->level === 'chapters' ? 'number' : 'name')
            ->orderBy('id')->simplePaginate(25);

        foreach ($rows as $row) {
            $row->bundled = $this->isBundled($row);
        }

        return [
            'level' => $this->level,
            'schoolClass' => $this->class,
            'subject' => $this->subject,
            'rows' => $rows,
            'edit' => $edit,
            'fixedNumber' => $this->level === 'chapters' && $edit && $this->isBundled($edit),
            'remove' => $remove,
            'removeBlocked' => $remove ? $this->removalBlock($remove) : null,
            'parameters' => $this->parameters(),
            'email' => $this->request->attributes->get('practice_admin')->email,
        ];
    }

    /** @param array{label: string, number?: int|string} $input */
    public function save(array $input, ?int $id): void
    {
        $this->mutate(function () use ($input, $id): void {
            $entry = $id === null ? null : $this->entry($id);
            $slug = Str::slug($input['label']) ?: 'name-'.substr(hash('sha256', Str::lower($input['label'])), 0, 24);
            $field = $this->level === 'chapters' ? 'title' : 'name';
            $other = $this->entries()->when($entry, fn (Builder $query) => $query->where('id', '!=', $entry->id));
            if ((clone $other)->where(fn (Builder $query) => $query->where('slug', $slug)
                ->orWhereRaw("LOWER({$field}) = ?", [Str::lower($input['label'])]))->exists()) {
                throw ValidationException::withMessages(['label' => 'This name or title is already in use here.']);
            }

            $values = [$field => $input['label'], 'updated_at' => now()];
            if ($this->level === 'chapters') {
                $number = (int) $input['number'];
                if ($entry && $this->isBundled($entry) && $number !== (int) $entry->number) {
                    throw ValidationException::withMessages(['number' => 'The numbers of the existing Biology chapters are fixed.']);
                }
                if ((clone $other)->where('number', $number)->exists()) {
                    throw ValidationException::withMessages(['number' => 'This chapter number is already in use in this subject.']);
                }
                $values['number'] = $number;
            }

            if ($entry) {
                $this->entries()->where('id', $id)->update($values);
                $this->log('updated', $id);

                return;
            }

            $parent = match ($this->level) {
                'subjects' => ['class_id' => $this->class->id],
                'chapters' => ['subject_id' => $this->subject->id],
                default => [],
            };
            $created = $this->entries()->insertGetId([...$parent, ...$values, 'slug' => $slug, 'created_at' => now()]);
            $this->log('created', $created);
        });
    }

    public function delete(int $id): void
    {
        $this->mutate(function () use ($id): void {
            $entry = $this->entry($id);
            if ($message = $this->removalBlock($entry)) {
                throw ValidationException::withMessages(['remove' => $message]);
            }

            $this->entries()->where('id', $id)->delete();
            $this->log('deleted', $id);
        });
    }

    /** @return array<string, int> */
    public function parameters(): array
    {
        return array_filter(['classId' => $this->class?->id, 'subjectId' => $this->subject?->id]);
    }

    private function entries(): Builder
    {
        return match ($this->level) {
            'classes' => $this->db->table('classes'),
            'subjects' => $this->db->table('subjects')->where('class_id', $this->class->id),
            'chapters' => $this->db->table('chapters')->where('subject_id', $this->subject->id),
        };
    }

    private function requestedEntry(string $key): ?object
    {
        $value = $this->request->query($key);
        abort_if($value !== null && (! is_string($value) || ! ctype_digit($value)), 404);

        return $value === null ? null : $this->entry((int) $value);
    }

    private function entry(int $id): object
    {
        return $this->entries()->find($id) ?? abort(404);
    }

    private function isBundled(object $entry): bool
    {
        return match ($this->level) {
            'classes' => $entry->slug === 'class-12',
            'subjects' => $this->class->slug === 'class-12' && $entry->slug === 'biology',
            'chapters' => $this->class->slug === 'class-12' && $this->subject->slug === 'biology'
                && in_array($entry->slug, PracticeCatalog::biologyChapterSlugs(), true),
        };
    }

    private function removalBlock(object $entry): ?string
    {
        if ($this->isBundled($entry)) {
            return 'This entry belongs to the existing Biology catalogue and cannot be removed.';
        }

        $references = match ($this->level) {
            'classes' => ['subjects' => 'class_id'],
            'subjects' => ['chapters' => 'subject_id', 'assignments' => 'subject_id'],
            'chapters' => ['questions' => 'chapter_id', 'assignments' => 'chapter_id'],
        };
        foreach ($references as $table => $column) {
            if ($this->db->table($table)->where($column, $entry->id)->exists()) {
                return "Remove its linked {$table} first.";
            }
        }

        return null;
    }

    private function mutate(Closure $perform): void
    {
        $this->db->transaction(function () use ($perform): void {
            if ($this->db->getDriverName() === 'pgsql') {
                $this->db->selectOne("SELECT pg_advisory_xact_lock(hashtext('tareshwar:practice:setup'))");
            }

            abort_if($this->class && ! $this->db->table('classes')->where('id', $this->class->id)->exists(), 404);
            abort_if($this->subject && ! $this->db->table('subjects')->where('id', $this->subject->id)->exists(), 404);
            $perform();
        });
    }

    private function log(string $action, int $id): void
    {
        $this->db->table('activity_logs')->insert([
            'admin_id' => $this->request->attributes->get('practice_admin')->id,
            'action' => "catalog.{$this->level}.{$action}:{$id}",
        ]);
    }
}
