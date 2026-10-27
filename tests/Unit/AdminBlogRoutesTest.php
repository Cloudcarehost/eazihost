<?php

use App\Http\Controllers\BlogController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

uses(Tests\TestCase::class);

it('binds admin blog previews by slug and keeps editor routes bound by id', function () {
    $preview = Route::getRoutes()->match(Request::create('/blogs/published-post'));
    expect($preview->getName())->toBe('blogs.show')
        ->and($preview->bindingFieldFor('blog'))->toBe('slug')
        ->and($preview->getActionName())->toBe(BlogController::class.'@show')
        ->and($preview->gatherMiddleware())->toContain('auth');

    $edit = Route::getRoutes()->match(Request::create('/blogs/42/edit'));
    expect($edit->getName())->toBe('blogs.edit')
        ->and($edit->parameter('blog'))->toBe('42')
        ->and($edit->bindingFieldFor('blog'))->toBeNull()
        ->and($edit->gatherMiddleware())->toContain('auth');
});
