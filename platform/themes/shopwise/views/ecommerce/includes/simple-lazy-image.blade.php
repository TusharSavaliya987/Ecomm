@props(['src', 'alt', 'class' => '', 'width' => null, 'height' => null])

<img 
    src="{{ asset('themes/shopwise/images/placeholder.png') }}" 
    data-src="{{ $src }}" 
    alt="{{ $alt }}" 
    class="lazy-image {{ $class }}"
    @if($width) width="{{ $width }}" @endif
    @if($height) height="{{ $height }}" @endif
    loading="lazy"
> 