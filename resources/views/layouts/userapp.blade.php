{{-- Updated pages opt in through a marker carried with their template. --}}
@if (str_contains((string) $slot, '<!-- cch-page-presentation:v2 -->'))
    @include('layouts.modern-userapp')
@else
    @include('layouts.legacy-userapp')
@endif
