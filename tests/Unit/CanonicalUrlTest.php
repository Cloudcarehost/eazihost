<?php

use App\Support\CanonicalUrl;
use Illuminate\Http\Request;

it('builds canonicals from the serving domain without query parameters', function ($url, $preferred, $expected) {
    expect(CanonicalUrl::forRequest(Request::create($url), $preferred))->toBe($expected);
})->with([
    ['http://www.cloudcarehost.com/about-us?utm_source=test', null, 'https://www.cloudcarehost.com/about-us'],
    ['https://cloudcarehost.com/', null, 'https://www.cloudcarehost.com/'],
    ['https://staging.cloudcarehost.com/blog/example', null, 'https://staging.cloudcarehost.com/blog/example'],
    ['https://cloudcarehost.com/blog/example', 'https://staging.cloudcarehost.com/blog/example?currency=INR', 'https://www.cloudcarehost.com/blog/example'],
    ['https://staging.cloudcarehost.com/blog/example', 'https://cloudcarehost.com/blog/example', 'https://staging.cloudcarehost.com/blog/example'],
    ['https://cloudcarehost.com/blog/example', 'http://localhost/blog/example', 'https://www.cloudcarehost.com/blog/example'],
    ['https://cloudcarehost.com/blog/example', 'https://publisher.example/original', 'https://publisher.example/original'],
]);
