<?php

use Illuminate\Support\Facades\Blade;

uses(Tests\TestCase::class);

it('compiles article templates into valid PHP', function (string $view) {
    $source = file_get_contents(resource_path('views/'.$view.'.blade.php'));
    $compiled = Blade::compileString($source);

    // TOKEN_PARSE raises ParseError for orphaned else/endif statements.
    expect(token_get_all($compiled, TOKEN_PARSE))->not->toBeEmpty();
    expect($compiled)->not->toContain('@if(', '@endif', '@else');
})->with(['user/single-kb', 'user/single-blog', 'user/partials/single-content', 'user/partials/content-toc']);
