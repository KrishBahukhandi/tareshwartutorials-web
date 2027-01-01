<?php

test('the site navigation highlights only the current section', function (string $page, string $active) {
    $html = $this->get($page)->assertOk()->getContent();
    preg_match('/<nav\b[^>]*id="primary-links"[^>]*>(.*?)<\/nav>/s', $html, $nav);

    expect($nav)->toHaveCount(2);
    preg_match_all('/<a\b[^>]*aria-current="page"[^>]*>([^<]+)<\/a>/', $nav[1], $current);
    expect($current[1])->toBe([$active]);

    foreach (['Home', 'Class 10', 'Class 11', 'Class 12', 'Practice'] as $link) {
        expect($nav[1])->toContain('>'.$link.'</a>');
    }
})->with([
    'home' => ['/', 'Home'],
    'class notes' => ['/notes?class=12', 'Class 12'],
    'practice with a class selected' => ['/practice?class=12&subject=biology', 'Practice'],
    'practice progress' => ['/practice/progress', 'Practice'],
]);
