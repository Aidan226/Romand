@extends('v2.layout')

@section('body-class', 'catalog-page')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/catalog.css') }}">
@endpush

@section('content')
<section class="catalog-hero" aria-labelledby="catalog-title">
    <div class="catalog-hero-copy">
        <span class="eyebrow">rom&nd Shade Studio</span>
        <h1 id="catalog-title">Find your perfect lip shade.</h1>
        <p>Discover lip colors for your undertone, from sheer gloss to soft matte.</p>
        <a class="button catalog-primary" href="{{ route('shade.finder') }}">Open Shade Finder <span aria-hidden="true">→</span></a>
    </div>
    <img class="catalog-hero-image" src="{{ asset('images/image1/index.jpeg') }}" alt="A lineup of lip tints from peach to deep berry" width="400" height="400" fetchpriority="high">
</section>

<h2 class="catalog-heading" id="collection">Shop the collection</h2>

<div class="toolbar">
    <div class="chips">
        @foreach(['' => 'All', 'lipstick' => 'Lips', 'cushion' => 'Cushion'] as $type => $label)
            <a href="{{ route('home', array_filter(['type' => $type, 'q' => request('q')], fn ($value) => filled($value))) }}#collection"
                @if(request()->routeIs('home') && request('type', '') === $type) aria-current="true" @endif>
                {{ $label }}
            </a>
        @endforeach
    </div>

    <form method="get">
        <input type="hidden" name="type" value="{{ request('type') }}">

        <label class="small">
            Search products
            <input
                name="q"
                maxlength="100"
                placeholder="Search the collection"
                value="{{ request('q') }}"
            >
        </label>
        <button type="submit" class="button catalog-primary">Search</button>
    </form>
</div>

@php
    $visibleProducts = $products->reject(function ($product) {
        return $product->name === 'Juicy Lasting Tint'
            && $product->shades->isEmpty();
    });
@endphp

<div class="grid">
    @forelse($visibleProducts as $product)
        @php
            $first = $product->shades->first();
        @endphp

        <article class="card">
            @if($first && $first->image)
                <img
                    class="product-image"
                    src="{{ asset('images/'.$first->image) }}"
                    alt="{{ $product->name }}"
                    loading="lazy"
                >
            @else
                <div
                    class="palette-art"
                    style="height:250px;border-radius:0;transform:none"
                    aria-hidden="true"
                >
                    @foreach($product->shades->take(4) as $shade)
                        <i style="--c:{{ $shade->shade_hex ?? '#b98175' }};height:120px;width:42px"></i>
                    @endforeach
                </div>
            @endif

            <div class="card-body">
                <span class="eyebrow">
                    {{ $product->brand }} · {{ $product->product_type }}
                </span>

                @if($product->is_demo)
                    <p>
                        <span class="tag">Illustrative demo data</span>
                    </p>
                @endif

                <h3>{{ $product->name }}</h3>

                <p class="muted small">
                    {{ $product->finish }} · {{ $product->shades->count() }} shades
                </p>

                @if($product->shades->isNotEmpty())
                    <div class="swatches catalog-swatches">
                        @foreach($product->shades as $shade)
                            @php
                                $hex = $shade->shade_hex;
                                $hasHex = preg_match('/^#[a-f0-9]{6}$/iD', $hex ?? '');
                                $hasShadePhoto = $product->product_type === 'lipstick' && $shade->image;
                                $preview = $hasHex ? $hex : ($hasShadePhoto ? 'Shade photo · hex unavailable' : 'Color preview unavailable');
                                $label = $shade->shade_name.' · '.$preview;
                            @endphp

                            <a class="catalog-swatch" href="{{ route('product.show', $shade->id) }}"
                                title="{{ $label }}" aria-label="{{ $label }}">
                                @if($hasHex)
                                    <span class="swatch" style="--c:{{ $hex }}" aria-hidden="true"></span>
                                @elseif($hasShadePhoto)
                                    <img src="{{ asset('images/'.$shade->image) }}" alt="" loading="lazy" width="26" height="26">
                                @else
                                    <span class="catalog-swatch-missing" aria-hidden="true">–</span>
                                @endif
                            </a>
                        @endforeach
                    </div>
                    @if($product->shades->every(fn ($shade) => !$shade->shade_hex && ($product->product_type !== 'lipstick' || !$shade->image)))
                        <p class="muted small">Color previews unavailable</p>
                    @endif
                @endif


                @if($first)
                    <p>
                        @if($product->shades->min('price') > 0)
                            From {{ number_format($product->shades->min('price')) }} MMK
                        @else
                            Price to be set
                        @endif
                    </p>

                    <a
                        class="button secondary"
                        href="{{ route('product.show', $first->id) }}"
                    >
                        Explore shades →
                    </a>
                @else
                    <p>No shades added yet.</p>
                @endif
            </div>
        </article>
    @empty
        <p>No products found. Try another category or search.</p>
    @endforelse
</div>
@endsection