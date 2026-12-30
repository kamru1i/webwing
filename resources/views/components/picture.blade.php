@props([
    'src',
    'alt' => '',
    'eager' => false,
    'fetchpriority' => null,
])

@php
    $webp = \App\Support\Media::webpPath($src);
    $dims = \App\Support\Media::dimensions($src);

    $imgAttrs = [];
    if ($dims !== null && ! $attributes->has('width')) {
        $imgAttrs['width'] = $dims['width'];
    }
    if ($dims !== null && ! $attributes->has('height')) {
        $imgAttrs['height'] = $dims['height'];
    }
    if (! $attributes->has('decoding')) {
        $imgAttrs['decoding'] = 'async';
    }
    if (! $eager && ! $attributes->has('loading')) {
        $imgAttrs['loading'] = 'lazy';
    }
    if ($fetchpriority !== null && ! $attributes->has('fetchpriority')) {
        $imgAttrs['fetchpriority'] = $fetchpriority;
    }

    $merged = $attributes->merge($imgAttrs);
@endphp

@if ($webp !== null)
<picture class="ww-picture">
  <source srcset="{{ asset($webp) }}" type="image/webp" />
  <img src="{{ asset($src) }}" alt="{{ $alt }}" {{ $merged }} />
</picture>
@else
<img src="{{ asset($src) }}" alt="{{ $alt }}" {{ $merged }} />
@endif
