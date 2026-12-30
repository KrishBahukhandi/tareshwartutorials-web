<?php

namespace App\Http\Controllers;

use App\Support\NoteCatalog;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [
            ['loc' => route('home')],
            ['loc' => route('practice.index')],
            ['loc' => route('practice.history.sample')],
            ['loc' => route('practice.history.part-three')],
            ['loc' => route('projects.consumer-rights')],
        ];
        foreach (NoteCatalog::all()->groupBy('class_level') as $class => $notes) {
            $urls[] = ['loc' => route('notes.index', ['class' => $class])];
            foreach ($notes->pluck('subject')->unique() as $subject) {
                $urls[] = ['loc' => route('notes.index', ['class' => $class, 'subject' => $subject])];
            }
            foreach ($notes as $note) {
                $urls[] = ['loc' => route('notes.show', $note), 'lastmod' => $note->updated_at?->toAtomString()];
            }
        }

        return response()->view('sitemap', compact('urls'))->header('Content-Type', 'application/xml');
    }

    public function robots(): Response
    {
        $rules = ['User-agent: *', 'Disallow: /admin', 'Disallow: /login', 'Disallow: /forgot-password',
            'Disallow: /reset-password', 'Disallow: /change-password', '', 'Sitemap: '.route('sitemap')];

        return response(implode("\n", $rules), 200)->header('Content-Type', 'text/plain');
    }
}
