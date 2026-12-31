<?php

namespace App\Support;

use Closure;
use Illuminate\Database\Connection;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PracticeQuestionAdmin
{
    private readonly Connection $db;

    public function __construct(private readonly PracticeAssignmentAdmin $assignments)
    {
        $this->db = DB::connection('supabase_progress');
    }

    /** @return array<string, mixed> */
    public function form(int $assignment, ?int $id): array
    {
        $data = $id === null ? ['draft' => $this->assignments->draft($assignment)] : $this->assignments->detail($assignment, $id);
        $draft = $data['draft'];
        $question = $id === null ? null : $data['questions']->sole();

        return [
            'draft' => $draft,
            'question' => $question,
            'choices' => $question ? $data['options'][$id]->pluck('content', 'label') : [],
            'chapters' => $draft->chapter_id ? [] : $this->db->table('chapters')
                ->where('subject_id', $draft->subject_id)->orderBy('number')->get(['id', 'number', 'title']),
        ];
    }

    /** @param array{prompt:string,options:array<string,string>,correct_option:string,reasoning:string,chapter_id?:int|string|null,topic?:?string,passage?:?string,solution?:?string,revision?:string} $input */
    public function save(int $assignment, ?int $id, array $input, int $admin): int
    {
        return $this->change($assignment, $id, $input['revision'] ?? null, $admin, function (object $draft, ?object $question) use ($input): int {
            $chapter = (int) ($input['chapter_id'] ?? $draft->chapter_id);
            if ($draft->chapter_id ? $chapter !== (int) $draft->chapter_id
                : ! $this->db->table('chapters')->where('subject_id', $draft->subject_id)->where('id', $chapter)->exists()) {
                throw ValidationException::withMessages(['chapter_id' => 'Choose a chapter that belongs to this assignment.']);
            }

            $links = $this->db->table('assignment_questions')->where('assignment_version_id', $draft->version_id);
            $duplicate = (clone $links)->join('questions as q', 'q.id', '=', 'question_id')
                ->where('q.prompt', $input['prompt'])->where('q.passage', $input['passage'] ?? null)
                ->when($question, fn (Builder $query) => $query->where('q.id', '!=', $question->id))->exists();
            if ($duplicate) {
                throw ValidationException::withMessages(['prompt' => 'This draft already contains that question and passage.']);
            }

            $values = [
                'chapter_id' => $chapter, 'difficulty' => $draft->difficulty,
                'prompt' => $input['prompt'], 'correct_option' => $input['correct_option'],
                'reasoning' => $input['reasoning'], 'solution' => $input['solution'] ?? null,
                'passage' => $input['passage'] ?? null, 'topic' => $input['topic'] ?? null, 'updated_at' => now(),
            ];
            if ($question && ! $this->shared($draft, $question)) {
                $id = $question->id;
                $this->db->table('questions')->where('id', $id)->update($values);
                $this->db->table('question_options')->where('question_id', $id)->delete();
            } else {
                $id = $this->db->table('questions')->insertGetId([...$values, 'created_at' => now()]);
                if ($question) {
                    $links->where('question_id', $question->id)->update(['question_id' => $id]);
                } else {
                    $this->db->table('assignment_questions')->insert([
                        'assignment_version_id' => $draft->version_id, 'question_id' => $id,
                        'position' => $links->count() + 1,
                    ]);
                }
            }
            $options = [];
            foreach ($input['options'] as $label => $content) {
                $options[] = ['question_id' => $id, 'label' => $label, 'content' => $content];
            }
            $this->db->table('question_options')->insert($options);

            return $id;
        });
    }

    public function remove(int $assignment, int $id, string $revision, int $admin): void
    {
        $this->change($assignment, $id, $revision, $admin, function (object $draft, object $question): int {
            $links = $this->db->table('assignment_questions')->where('assignment_version_id', $draft->version_id);
            $links->where('position', '>=', $question->position);
            $tail = (clone $links)->where('position', '>', $question->position)->orderBy('position')->pluck('question_id');
            $links->delete();
            if ($tail->isNotEmpty()) {
                $this->db->table('assignment_questions')->insert($tail->map(fn (int $id, int $offset): array => [
                    'assignment_version_id' => $draft->version_id, 'question_id' => $id, 'position' => $question->position + $offset,
                ])->all());
            }
            if (! $this->shared($draft, $question)) {
                $this->db->table('question_options')->where('question_id', $question->id)->delete();
                $this->db->table('questions')->where('id', $question->id)->delete();
            }

            return $question->id;
        }, true);
    }

    private function shared(object $draft, object $question): bool
    {
        return $this->db->table('assignment_questions')->where('question_id', $question->id)
            ->where('assignment_version_id', '!=', $draft->version_id)->exists();
    }

    private function change(int $assignment, ?int $id, ?string $revision, int $admin, Closure $perform, bool $remove = false): int
    {
        return $this->db->transaction(function () use ($assignment, $id, $revision, $admin, $perform, $remove): int {
            if ($this->db->getDriverName() === 'pgsql') {
                $this->db->selectOne("SELECT pg_advisory_xact_lock(hashtext('tareshwar:practice:setup'))");
            }
            $data = $id === null ? ['draft' => $this->assignments->draft($assignment)] : $this->assignments->detail($assignment, $id);
            $draft = $data['draft'];
            $question = $id === null ? null : $data['questions']->sole();
            if ($question && $question->revision !== $revision) {
                throw ValidationException::withMessages(['revision' => 'This question changed in another tab. Reopen it from the draft before making changes.'])
                    ->redirectTo(route('practice-admin.assignments.show', $assignment));
            }
            $saved = $perform($draft, $question);
            $this->db->table('assignment_versions')->where('id', $draft->version_id)->update(['updated_at' => now()]);
            $this->db->table('assignments')->where('id', $assignment)->update(['updated_at' => now()]);
            $action = $remove ? 'removed' : ($question ? 'updated' : 'added');
            $this->db->table('activity_logs')->insert(['admin_id' => $admin, 'action' => "assignment.{$assignment}.question.{$action}:{$saved}"]);

            return $saved;
        });
    }
}
