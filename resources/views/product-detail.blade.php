<x-layout>
    <link rel="stylesheet" href="{{ asset('frontend/css/catalog.css') }}">

    <div class="container py-5">
        <a href="{{ route('catalog.index') }}" class="d-inline-block mb-4">&larr; All products</a>

        <div class="row g-5">
            <div class="col-md-5">
                <div class="detail-image">
                    <img src="{{ asset('storage/' . $product->product_image) }}" alt="{{ $product->product_name }}">
                </div>
            </div>
            <div class="col-md-7">
                @if ($product->category)
                    <span class="badge bg-success mb-2">{{ $product->category }}</span>
                @endif
                <h1 class="h2">{{ $product->product_name }}</h1>
                <p class="h4 mb-4">₹{{ number_format($product->price, 2) }}</p>
                <p>{!! nl2br(e($product->description)) !!}</p>
                <a href="{{ url('/contact') }}" class="btn btn-success rounded-pill px-4">Ask us about this product</a>
            </div>
        </div>
    </div>
</x-layout>