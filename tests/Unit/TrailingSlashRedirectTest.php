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
    ['GET /blog/ HTTP/1.1', '/blog'],
    ['GET / HTTP/1.1', null],
    ['GET /domain HTTP/1.1', null],
]);

it('strips public prefix from requested path', function ($request, $expected) {
    $rules = file_get_contents(__DIR__.'/../../public/.htaccess');
    preg_match_all('/RewriteCond %\{THE_REQUEST\} (.+)/', $rules, $conditions);
    expect($conditions[1])->toHaveCount(2);
    $publicCondition = preg_replace('/\s+\[NC\]$/', '', $conditions[1][1]);
    $matches = [];
    preg_match('~'.$publicCondition.'~i', $request, $matches);
    expect(isset($matches[1]) ? '/'.$matches[1] : null)->toBe($expected);
})->with([
    ['GET /public/blog HTTP/1.1', '/blog'],
    ['GET /public/blog/ HTTP/1.1', '/blog/'],
    ['GET /public HTTP/1.1', '/'],
    ['GET /public/ HTTP/1.1', '/'],
    ['GET /public/shared-hosting?currency=USD HTTP/1.1', '/shared-hosting'],
    ['GET /blog HTTP/1.1', null],
]);
