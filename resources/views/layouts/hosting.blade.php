@if (str_contains((string) $slot, '<!-- cch-page-presentation:v2 -->'))
<x-user-layout><div class="w-full">{{ $slot }}</div></x-user-layout>
@else
@include('layouts.legacy-hosting')
@endif
