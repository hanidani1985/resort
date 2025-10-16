@php
    $now = \Carbon\Carbon::now();
    $year = $now->year;
@endphp
<footer class="footer d-none d-sm-block">
    <p>2024 @if($year != '2024') - {{$year}} @endif © OxydTech Resort manager. All rights reserved!</p>
    <ul class="footer__nav">
        <a href="{{route('dashboard')}}">Home</a>
        @if(Auth::user()->hasAnyPermission(['resort create', 'resort view', 'resort edit', 'resort delete']))
            <a href="{{route('houses.index')}}">Houses</a>
        @endif
    </ul>
</footer>