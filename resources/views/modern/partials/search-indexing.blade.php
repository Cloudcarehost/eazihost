@if (!\App\Support\SearchIndexing::allowed(request()))
    <meta name="robots" content="noindex, nofollow, noarchive">
@endif
