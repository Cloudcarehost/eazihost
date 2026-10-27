<?php

it('normalizes the original requested path without leaking the internal public directory', function ($request, $expected) {
    $rules = file_get_contents(__DIR__.'/../../public/.htaccess');
    preg_match('/RewriteCond %\{THE_REQUEST\} (.+)/', $rules, $condition);
    expect($condition)->not->toBeEmpty();
    $matches = [];
    preg_match('~'.$condition[1].'~', $request, $matches);
    expect(isset($matches[1]) ? '/'.$matches[1] : null)->toBe($expected);
    expect($rules)->toContain('RewriteRule ^ /%1 [L,R=301,NE]');
})->with([
    ['GET /wordpress-hosting/ HTTP/1.1', '/wordpress-hosting'],
    ['GET /domain/?currency=USD HTTP/1.1', '/domain'],
    ['GET /blog/example-post///?utm_source=test HTTP/1.1', '/blog/example-post'],
    ['GET /blog/a%20post/ HTTP/1.1', '/blog/a%20post'],
    ['GET / HTTP/1.1', null],
    ['GET /domain HTTP/1.1', null],
]);
