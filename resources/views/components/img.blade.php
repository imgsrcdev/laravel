<img
    src="{{ $src() }}"
    @if ($srcset()) srcset="{{ $srcset() }}" sizes="{{ $sizes }}" @endif
    @if ($width) width="{{ $width }}" @endif
    @if ($height) height="{{ $height }}" @endif
    alt="{{ $alt }}"
    loading="{{ $loading }}"
    decoding="async"
    {{ $attributes }}
/>
