@props(['src', 'alt', 'class' => '', 'width' => null, 'height' => null, 'otherAttributes' => []])

@php
    $defaultImage = RvMedia::getDefaultImage();
    $placeholder = 'data:image/svg+xml,%3Csvg%20xmlns%3D%22http%3A%2F%2Fwww.w3.org%2F2000%2Fsvg%22%20viewBox%3D%220%200%20' . ($width ?? 1) . '%20' . ($height ?? 1) . '%22%3E%3C%2Fsvg%3E';
    $actualSrc = $src ?: $defaultImage;
    $otherAttrString = collect($otherAttributes)->map(fn($value, $key) => $key . '="' . e($value) . '"')->implode(' ');
@endphp

<img
    src="{{ $placeholder }}"
    data-src="{{ $actualSrc }}"
    alt="{{ $alt ?? 'Image' }}"
    class="lazy {{ $class }}"
    @if($width) width="{{ $width }}" @endif
    @if($height) height="{{ $height }}" @endif
    {!! $otherAttrString !!}
    loading="lazy"
    onerror="this.onerror=null; this.src='{{ $defaultImage }}';"
> 