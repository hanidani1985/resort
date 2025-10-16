@props(['status'])

@if ($status)
    {{ $status }}
@else
    Please sign in
@endif
