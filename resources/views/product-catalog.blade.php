<x-layout>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="{{ asset('frontend/css/catalog.css') }}">

    <div class="container py-5 catalog-page">
        <h1 class="h2 mb-4">All products</h1>

        <label for="tableCategory" class="form-label">Category</label>
        <select id="tableCategory" class="form-select catalog-filter mb-3">
            <option value="">All categories</option>
            @foreach (\App\Models\Product::CATEGORIES as $category)
                <option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>
            @endforeach
        </select>

        <div class="table-responsive">
            <table id="catalogTable" class="table table-hover align-middle w-100">
                <thead>
                    <tr><th>Image</th><th>Product</th><th>Category</th><th>Price</th></tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr data-url="{{ route('catalog.show', $product->id) }}">
                            <td><img class="catalog-thumb" src="{{ asset('storage/' . $product->product_image) }}" alt=""></td>
                            <td><a href="{{ route('catalog.show', $product->id) }}">{{ $product->product_name }}</a></td>
                            <td>{{ $product->category }}</td>
                            <td data-order="{{ $product->price }}">₹{{ number_format($product->price, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        (function ($) {
            var table = $('#catalogTable').DataTable({
                order: [[1, 'asc']],
                columnDefs: [{ targets: 0, orderable: false, searchable: false }]
            });

            function filter() {
                var value = $('#tableCategory').val();
                var pattern = value ? '^' + $.fn.dataTable.util.escapeRegex(value) + '$' : '';
                table.column(2).search(pattern, true, false).draw();
            }

            $('#tableCategory').on('change', filter);
            filter();

            $('#catalogTable tbody').on('click', 'tr[data-url]', function () {
                window.location = $(this).data('url');
            });
        })(jQuery.noConflict(true)); // keeps your site's own jQuery untouched
    </script>
</x-layout>