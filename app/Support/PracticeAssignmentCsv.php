<?php

namespace App\Support;

use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;

class PracticeAssignmentCsv
{
    public const MAX_KB = 2048;

    public const MAX_ROWS = 250;

    private const COLUMNS = ['question', 'option_a', 'option_b', 'option_c', 'option_d', 'correct_option', 'solution', 'reasoning', 'topic', 'passage'];

    /** @return list<string> */
    public function columns(string $scope): array
    {
        return $scope === 'full' ? ['chapter_number', ...self::COLUMNS] : self::COLUMNS;
    }

    /** @return array<int, array<string, string>> */
    public function read(UploadedFile $file, string $scope): array
    {
        $text = $file->get();
        if (! mb_check_encoding($text, 'UTF-8') || str_contains($text, "\0")) {
            throw ValidationException::withMessages(['csv' => 'Save your CSV as UTF-8 and try again.']);
        }

        $columns = $this->columns($scope);
        $text = preg_replace('/^\xEF\xBB\xBF/', '', str_replace(["\r\n", "\r"], "\n", $text));
        $offset = 0;
        if ($this->record($text, $offset, 1, count($columns)) !== $columns) {
            throw ValidationException::withMessages(['csv' => 'The header does not match this scope. Download its template and keep the column names in order.']);
        }

        $rows = [];
        $errors = [];
        $seen = [];
        $number = 1;
        while ($offset < strlen($text)) {
            $values = $this->record($text, $offset, ++$number, count($columns));
            if ($values === ['']) {
                continue;
            }
            if (count($rows) >= self::MAX_ROWS) {
                throw ValidationException::withMessages(['csv' => 'Upload up to '.self::MAX_ROWS.' questions at a time.']);
            }
            if (count($values) !== count($columns)) {
                $errors[] = "Row {$number} needs ".count($columns).' columns. Keep empty cells and quote text containing commas.';
            } else {
                $row = array_combine($columns, $values);
                $row['correct_option'] = strtoupper($row['correct_option']);
                $key = $this->key($row['question'], $row['passage']);
                if ($problem = $this->problem($row)) {
                    $errors[] = "Row {$number} — {$problem}";
                } elseif (isset($seen[$key])) {
                    $errors[] = "Row {$number} repeats the question from row {$seen[$key]}.";
                } else {
                    $seen[$key] = $number;
                    $rows[$number] = $row;
                }
            }
            if (count($errors) >= 10) {
                break;
            }
        }

        if ($errors || ! $rows) {
            throw ValidationException::withMessages(['csv' => $errors ?: ['Add at least one question below the header.']]);
        }

        return $rows;
    }

    /**
     * Read a single logical row, including embedded newlines. Reject unclosed quotes
     * instead of letting a broken final field silently consume the remaining rows.
     *
     * @return list<string>
     */
    private function record(string $text, int &$offset, int $number, int $width): array
    {
        $values = [];
        do {
            if (count($values) >= $width || ! preg_match('/\G(?:"(?:[^"]++|"")*+"|[^",\n]*+)(,|\n|\z)/', $text, $match, 0, $offset)) {
                throw ValidationException::withMessages(['csv' => "Row {$number} has an extra column or misplaced quote. Check the template and quote cells containing commas."]);
            }
            $offset += strlen($match[0]);
            $cell = substr($match[0], 0, strlen($match[0]) - strlen($match[1]));
            $values[] = trim(str_starts_with($cell, '"') ? str_replace('""', '"', substr($cell, 1, -1)) : $cell);
        } while ($match[1] === ',');

        return $values;
    }

    public function key(string $question, ?string $passage): string
    {
        return $question."\0".$passage;
    }

    /** @param array<string, string> $row */
    private function problem(array $row): ?string
    {
        foreach ($row as $name => $value) {
            if ($value === '' && ! in_array($name, ['solution', 'topic', 'passage'], true)) {
                return "Fill in {$name}.";
            }
            if ($name === 'topic' && mb_strlen($value) > 255) {
                return 'Keep the topic under 256 characters.';
            }
        }
        if (! in_array($row['correct_option'], ['A', 'B', 'C', 'D'], true)) {
            return 'Use A, B, C or D for correct_option.';
        }
        if (count(array_unique([$row['option_a'], $row['option_b'], $row['option_c'], $row['option_d']])) !== 4) {
            return 'Give four different answer options.';
        }
        if (isset($row['chapter_number']) && ! preg_match('/^[0-9]{1,3}$/D', $row['chapter_number'])) {
            return 'Enter a chapter number from the selected subject.';
        }

        return null;
    }
}
