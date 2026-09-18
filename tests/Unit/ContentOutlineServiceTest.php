<?php

use App\Services\ContentOutlineService;

it('builds a usable table of contents and unique heading anchors', function () {
    [$html, $items] = (new ContentOutlineService())->build(
        '<h2>Getting Started</h2><p>Intro</p><h3>Install it</h3><h2>Getting Started</h2>'
    );

    expect($html)
        ->toContain('<h2 id="getting-started">Getting Started</h2>')
        ->toContain('<h3 id="install-it">Install it</h3>')
        ->toContain('<h2 id="getting-started-2">Getting Started</h2>')
        ->and($items)->toBe([
            ['id' => 'getting-started', 'text' => 'Getting Started', 'level' => 2],
            ['id' => 'install-it', 'text' => 'Install it', 'level' => 3],
            ['id' => 'getting-started-2', 'text' => 'Getting Started', 'level' => 2],
        ]);
});

it('keeps explicitly supplied heading ids for stable internal links', function () {
    [$html, $items] = (new ContentOutlineService())->build('<h2 id="dns-records">DNS Records</h2>');

    expect($html)->toBe('<h2 id="dns-records">DNS Records</h2>')
        ->and($items[0])->toBe(['id' => 'dns-records', 'text' => 'DNS Records', 'level' => 2]);
});
