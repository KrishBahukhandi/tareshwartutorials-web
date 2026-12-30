<?php

namespace App\Http\Controllers;

use App\Models\FreeResource;
use App\Support\BundledChapters;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    /** Generic filler words that carry no search value on their own. */
    private const STOPWORDS = ['class', 'grade', 'standard', 'for', 'the', 'of', 'in', 'and', 'a', 'to', 'year', 'note', 'notes', 'pdf', 'ncert', 'cbse'];

    /** Common informal subject abbreviations mapped to how the subject is actually stored. */
    private const SUBJECT_SYNONYMS = [
        'maths' => 'mathematics', 'math' => 'mathematics',
        'phy' => 'physics', 'phys' => 'physics',
        'chem' => 'chemistry',
        'bio' => 'biology',
        'eng' => 'english',
        'hin' => 'hindi',
        'geo' => 'geography',
        'hist' => 'history',
        'eco' => 'economics', 'econ' => 'economics',
        'polsci' => 'political science',
        'sst' => 'social science',
        'acc' => 'accountancy', 'accts' => 'accountancy',
    ];

    public function index(Request $request): View
    {
        $query = $request->query('search', '');
        abort_unless(is_string($query) && mb_strlen($query) <= 120, 400);
        $query = trim($query);

        $results = FreeResource::publishedNotes()->select(['id', 'title', 'subject', 'class_level', 'chapter']);
        // Keep chapter numbers (including 10–12) distinct from the class filter.
        $text = preg_replace('/\b(?:chapter|ch)\.?\s*(\d+)\b/iu', 'chapter$1', mb_strtolower($query));
        $words = preg_split('/[^\p{L}\p{M}\p{N}]+/u', $text, -1, PREG_SPLIT_NO_EMPTY);

        foreach (array_unique($words) as $word) {
            if (in_array($word, self::STOPWORDS, true)) {
                continue;
            }

            if (preg_match('/^(?:class)?(10|11|12)(th)?$/', $word, $match)) {
                $results->where('class_level', $match[1]);

                continue;
            }

            if (preg_match('/^chapter(\d+)$/', $word, $match)) {
                $results->whereIn('chapter', [$match[1], 'Chapter '.$match[1], 'Ch '.$match[1]]);

                continue;
            }

            $pattern = '%'.(self::SUBJECT_SYNONYMS[$word] ?? $word).'%';
            $results->where(function (Builder $filter) use ($pattern): void {
                $filter->whereLike('title', $pattern)
                    ->orWhereLike('subject', $pattern)
                    ->orWhereLike('chapter', $pattern)
                    ->orWhereLike('description', $pattern);
            });
        }

        $results->orderBy('class_level')->orderBy('subject');
        $prescribedIds = collect(BundledChapters::catalog())
            ->filter(fn (array $entry): bool => ($entry['curriculum_label'] ?? null) === 'CBSE chapter')
            ->keys()->all();
        if ($prescribedIds !== []) {
            $placeholders = implode(', ', array_fill(0, count($prescribedIds), '?'));
            $results->orderByRaw("case when id in ({$placeholders}) then 0 else 1 end", $prescribedIds);
        }

        $notes = $results->orderBy('id')->paginate(20)->appends(['search' => $query]);

        return view('public.search', compact('query', 'notes'));
    }
}
