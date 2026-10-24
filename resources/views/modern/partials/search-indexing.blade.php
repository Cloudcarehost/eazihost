@if (\App\Support\SearchIndexing::allowed(request()))
    <meta name="robots" content="index, follow">
@else
    <meta name="robots" content="noindex, nofollow, noarchive">
@endif
