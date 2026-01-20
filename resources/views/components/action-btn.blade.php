{{-- 
    PROPS:
    $href: Where the button links to
    $type: The color (primary, danger, warning, etc.)
    $slot: The text inside the button
--}}

<a href="{{ $href }}" class="btn btn-sm btn-{{ $type ?? 'primary' }}">
    {{ $slot }}
</a>