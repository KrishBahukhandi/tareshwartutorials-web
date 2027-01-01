<?php

namespace App\Support;

use Illuminate\Database\Connection;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class PracticeAssignmentAdmin
{
    private readonly Connection $db;

    public function __construct(private readonly PracticeAssignmentCsv $csv)
    {
        $this->db = DB::connection('supabase_progress');
    }

    /** @return array<string, mixed> */
    public function page(): array
    {
        $catalog = $this->db->table('classes as c')->leftJoin('subjects as s', 's.class_id', '=', 'c.id')
            ->leftJoin('chapters as ch', 'ch.subject_id', '=', 's.id')
            ->orderBy('c.name')->orderBy('s.name')->orderBy('ch.number')
            ->get(['c.id as class_id', 'c.name as class_name', 's.id as subject_id', 's.name as subject_name',
                'ch.id as chapter_id', 'ch.number', 'ch.title']);

        return [
            'classes' => $catalog->unique('class_id')
                ->map(fn (object $row): object => (object) ['id' => $row->class_id, 'name' => $row->class_name]),
            'subjects' => $catalog->whereNotNull('subject_id')->unique('subject_id')
                ->map(fn (object $row): object => (object) ['id' => $row->subject_id, 'class_id' => $row->class_id, 'name' => $row->subject_name]),
            'chapters' => $catalog->whereNotNull('chapter_id')
                ->map(fn (object $row): object => (object) ['id' => $row->chapter_id, 'subject_id' => $row->subject_id, 'number' => $row->number, 'title' => $row->title]),
            'levels' => PracticeCatalog::DIFFICULTIES,
            'maxRows' => PracticeAssignmentCsv::MAX_ROWS,
            'maxMb' => PracticeAssignmentCsv::MAX_KB / 1024,
            'published' => PracticePublications::listing()->simplePaginate(10, pageName: 'published'),
            'drafts' => $this->drafts()->selectSub($this->db->table('assignment_questions')
                ->whereColumn('assignment_version_id', 'v.id')->selectRaw('count(*)'), 'question_count')
                ->orderByDesc('a.id')->simplePaginate(10),
        ];
    }

    private function drafts(): Builder
    {
        return $this->db->table('assignments as a')->join('subjects as s', 's.id', '=', 'a.subject_id')
            ->join('classes as c', 'c.id', '=', 's.class_id')
            ->leftJoin('chapters as ch', 'ch.id', '=', 'a.chapter_id')
            ->join('assignment_versions as v', 'v.assignment_id', '=', 'a.id')
            ->where('a.status', 'draft')->where('v.version', 1)->whereNull('v.published_at')
            ->select(['a.id', 'a.title', 'a.difficulty', 'a.subject_id', 'a.chapter_id', 's.slug as subject_slug', 's.name as subject', 'c.name as school_class',
                'ch.number', 'ch.title as chapter', 'v.id as version_id']);
    }

    public function draft(int $id): object
    {
        return $this->drafts()->where('a.id', $id)
            ->selectSub($this->db->table('assignment_versions')->whereColumn('assignment_id', 'a.id')
                ->selectRaw('max(version)'), 'latest_version')->first() ?? abort(404);
    }

    /** @return array<string, mixed> */
    public function detail(int $id, ?int $questionId = null): array
    {
        $draft = $this->draft($id);
        $questions = $this->db->table('assignment_questions as aq')
            ->join('questions as q', 'q.id', '=', 'aq.question_id')
            ->join('chapters as ch', 'ch.id', '=', 'q.chapter_id')
            ->where('aq.assignment_version_id', $draft->version_id)
            ->when($questionId !== null, fn (Builder $query) => $query->where('q.id', $questionId))
            ->orderBy('aq.position')->get(['q.*', 'aq.position', 'ch.number', 'ch.title as chapter', 'ch.subject_id']);
        abort_if($questionId !== null && $questions->isEmpty(), 404);
        $options = $this->db->table('question_options')->whereIn('question_id', $questions->pluck('id'))
            ->orderBy('label')->get(['question_id', 'label', 'content'])->groupBy('question_id');

        foreach ($questions as $question) {
            $question->revision = hash('sha256', serialize([$question, $options->get($question->id, collect())->all()]));
        }

        $revision = hash('sha256', serialize([$draft, $questions->pluck('revision')->all()]));

        return compact('draft', 'questions', 'options', 'revision');
    }

    public function publish(int $id, string $revision, int $admin): void
    {
        $this->db->transaction(function () use ($id, $revision, $admin): void {
            $this->lockCatalog();
            $data = $this->detail($id);
            if ($data['questions']->isEmpty()) {
                throw ValidationException::withMessages(['publish' => 'Add at least one question before publishing.']);
            }
            if ($data['revision'] !== $revision) {
                throw ValidationException::withMessages(['publish' => 'This draft changed. Review the updated questions before publishing.']);
            }

            $version = $data['draft']->latest_version + 1;
            $this->db->table('assignment_versions')->insert([
                'assignment_id' => $id, 'version' => $version,
                'snapshot' => json_encode(PracticeSnapshot::fromDraft($data), JSON_THROW_ON_ERROR),
                'published_at' => now(), 'created_at' => now(), 'updated_at' => now(),
            ]);
            $this->setStatus($id, 'published', $version, $admin);
        });
    }

    public function unpublish(int $id, int $version, int $admin): void
    {
        $this->db->transaction(function () use ($id, $version, $admin): void {
            $this->lockCatalog();
            $current = PracticePublications::listing()->where('a.id', $id)->first() ?? abort(404);
            if ((int) $current->version !== $version) {
                throw ValidationException::withMessages(['unpublish' => 'The published version changed. Check the latest version and try again.']);
            }
            $this->setStatus($id, 'draft', $version, $admin);
        });
    }

    private function lockCatalog(): void
    {
        if ($this->db->getDriverName() === 'pgsql') {
            $this->db->selectOne("SELECT pg_advisory_xact_lock(hashtext('tareshwar:practice:setup'))");
        }
    }

    private function setStatus(int $id, string $status, int $version, int $admin): void
    {
        $this->db->table('assignments')->where('id', $id)->update(['status' => $status, 'updated_at' => now()]);
        $action = $status === 'published' ? 'published' : 'unpublished';
        $this->db->table('activity_logs')->insert(['admin_id' => $admin, 'action' => "assignment.{$id}.{$action}:{$version}"]);
    }

    /** @param array{class_id:int|string, subject_id:int|string, scope:string, chapter_id?:int|string|null, difficulty:string, title:string, source?:string, csv?:UploadedFile} $input */
    public function create(array $input, int $admin): int
    {
        $rows = ($input['source'] ?? 'csv') === 'manual' ? [] : $this->csv->read($input['csv'], $input['scope']);

        return $this->db->transaction(function () use ($input, $admin, $rows): int {
            $this->lockCatalog();
            $subject = (int) $input['subject_id'];
            if (! $this->db->table('subjects')->where('class_id', $input['class_id'])->where('id', $subject)->exists()) {
                throw ValidationException::withMessages(['subject_id' => 'Select a subject in this class.']);
            }
            $chapters = $this->db->table('chapters')->where('subject_id', $subject)->pluck('id', 'number');
            if ($chapters->isEmpty()) {
                throw ValidationException::withMessages(['subject_id' => 'Add a chapter to this subject in Manage catalog first.']);
            }
            $chapter = $input['scope'] === 'chapter' ? (int) $input['chapter_id'] : null;
            if ($chapter && ! $chapters->contains($chapter)) {
                throw ValidationException::withMessages(['chapter_id' => 'Select a chapter in this subject.']);
            }

            $slug = (Str::limit(Str::slug($input['title']), 180, '') ?: 'assignment').'-'.Str::lower((string) Str::ulid());
            $timestamps = ['created_at' => now(), 'updated_at' => now()];
            $id = $this->db->table('assignments')->insertGetId([
                'subject_id' => $subject, 'chapter_id' => $chapter, 'title' => $input['title'],
                'slug' => $slug, 'difficulty' => $input['difficulty'], 'status' => 'draft', ...$timestamps,
            ]);
            $version = $this->db->table('assignment_versions')->insertGetId([
                'assignment_id' => $id, 'version' => 1, ...$timestamps,
            ]);

            $questions = [];
            foreach ($rows as $number => $row) {
                $chapterId = $chapter ?? $chapters->get((int) $row['chapter_number']);
                if (! $chapterId) {
                    throw ValidationException::withMessages(['csv' => "Row {$number} — chapter {$row['chapter_number']} is missing from this subject."]);
                }
                $questions[] = [
                    'chapter_id' => $chapterId, 'difficulty' => $input['difficulty'], 'prompt' => $row['question'],
                    'passage' => $row['passage'] === '' ? null : $row['passage'],
                    'topic' => $row['topic'] === '' ? null : $row['topic'],
                    'solution' => $row['solution'] === '' ? null : $row['solution'],
                    'reasoning' => $row['reasoning'], 'correct_option' => $row['correct_option'], ...$timestamps,
                ];
            }
            if ($rows) {
                $this->storeQuestions($version, $questions, $rows);
                $this->db->table('imports')->insert([
                    'admin_id' => $admin, 'assignment_id' => $id, 'status' => 'completed', 'row_count' => count($rows), ...$timestamps,
                ]);
            }
            $this->db->table('activity_logs')->insert(['admin_id' => $admin, 'action' => "assignment.draft.created:{$id}"]);

            return $id;
        });
    }

    /**
     * Match returned IDs by validated unique question and passage, independent of database return order.
     *
     * @param  list<array<string, mixed>>  $questions
     * @param  array<int, array<string, string>>  $rows
     */
    private function storeQuestions(int $version, array $questions, array $rows): void
    {
        $ids = $this->db->table('questions')->insertOrIgnoreReturning($questions, ['id', 'prompt', 'passage'])
            ->keyBy(fn (object $q): string => $this->csv->key($q->prompt, $q->passage));
        if ($ids->count() !== count($rows)) {
            throw new RuntimeException('Incomplete question import.');
        }
        $links = [];
        $options = [];
        foreach (array_values($rows) as $index => $row) {
            $id = $ids[$this->csv->key($row['question'], $row['passage'])]->id;
            $links[] = ['assignment_version_id' => $version, 'question_id' => $id, 'position' => $index + 1];
            foreach (['A', 'B', 'C', 'D'] as $label) {
                $options[] = ['question_id' => $id, 'label' => $label, 'content' => $row['option_'.strtolower($label)]];
            }
        }
        $this->db->table('question_options')->insert($options);
        $this->db->table('assignment_questions')->insert($links);
    }
}
