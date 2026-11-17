@php($pageRobots = trim($__env->yieldContent('meta_robots')))
@if ($pageRobots !== '')
    <meta name="robots" content="{{ $pageRobots }}">
@elseif (\App\Support\SearchIndexing::allowed(request()))
    <meta name="robots" content="index, follow">
@else
    <meta name="robots" content="noindex, nofollow, noarchive">
@endif
