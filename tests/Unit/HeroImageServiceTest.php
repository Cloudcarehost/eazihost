<?php

use App\Services\HeroImageService;
use Illuminate\Http\Request;

it('selects the hero image without using navigation or later section images', function ($html, $expected) {
    expect((new HeroImageService())->resolve($html, Request::create('https://cloudcarehost.com/about')))
        ->toBe('https://www.cloudcarehost.com'.$expected);
})->with([
    ['<nav><img src="/logo.png"></nav><section><img src="/hero.webp"></section><section><img src="/other.png"></section>', '/hero.webp'],
    ['<section style="background-image: url(\'/background.svg\')"><h1>Domain</h1></section>', '/background.svg'],
    ['<header class="article-hero"><img src="/article.webp"></header><section><img src="/other.png"></section>', '/article.webp'],
    ['<section><h1>Policy</h1></section><section><img src="/other.png"></section>', '/images/cloudcarehost-logo.jpeg'],
]);

it('uses the serving domain for absolute internal hero images', function () {
    expect((new HeroImageService())->resolve('<section><img src="https://cloudcarehost.com/hero.webp"></section>',
        Request::create('https://staging.cloudcarehost.com/about')))
        ->toBe('https://staging.cloudcarehost.com/hero.webp');
});
