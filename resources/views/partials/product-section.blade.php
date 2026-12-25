<link rel="stylesheet" href="{{ asset('frontend/css/catalog.css') }}">

<!-- Product Catalog Start -->
<section class="container-xxl product-catalog py-5" id="product-catalog" aria-labelledby="product-catalog-title">
    <div class="container">
        <div class="product-section-heading row align-items-end g-4 mb-4">
            <div class="col-lg-7">
                <span class="product-eyebrow product-eyebrow-dark">A taste of the harvest</span>
                <h2 class="display-5 mb-0" id="product-catalog-title">PRODUCTS</h2>
            </div>
            <div class="col-lg-5">
                <label for="homeCategory" class="form-label">Category</label>
                <select id="homeCategory" class="form-select">
                    <option value="">All categories</option>
                    @foreach (\App\Models\Product::CATEGORIES as $category)
                        <option value="{{ $category }}">{{ $category }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="row g-4">
            @foreach ($products as $product)
                <div class="col-lg-4 col-md-6 home-product {{ $loop->index >= 3 ? 'd-none' : '' }}"
                    data-category="{{ $product->category }}">
                    <article class="product-card h-100 position-relative">
                        <div class="product-card-image">
                            <img src="{{ asset('storage/' . $product->product_image) }}" alt="{{ $product->product_name }}">
                        </div>
                        <div class="product-card-body">
                            <h3><a class="stretched-link" href="{{ route('catalog.show', $product->id) }}">{{ $product->product_name }}</a></h3>
                            <strong>₹{{ number_format($product->price, 2) }}</strong>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>

        <p id="homeEmpty" class="text-center d-none">No products in this category yet.</p>

        <div class="text-center mt-4">
            <a id="viewAll" class="btn btn-outline-success rounded-pill px-4" href="{{ route('catalog.index') }}">
                View all products <i class="fas fa-arrow-right ms-2" aria-hidden="true"></i>
            </a>
        </div>
    </div>
</section>
<!-- Product Catalog End -->

<script>
    (function () {
        var select = document.getElementById('homeCategory');
        var link = document.getElementById('viewAll');
        var base = link.getAttribute('href');

        select.addEventListener('change', function () {
            var shown = 0;
            document.querySelectorAll('.home-product').forEach(function (card) {
                var match = !select.value || card.dataset.category === select.value;
                var visible = match && shown < 3;
                if (visible) shown++;
                card.classList.toggle('d-none', !visible);
            });
            document.getElementById('homeEmpty').classList.toggle('d-none', shown > 0);
            link.href = select.value ? base + '?category=' + encodeURIComponent(select.value) : base;
        });
    })();
</script>
