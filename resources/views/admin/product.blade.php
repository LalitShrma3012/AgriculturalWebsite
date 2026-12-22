
<x-backend-layout title="Product Table">

  <div class="container mt-4">

    <!-- Top Bar -->
    <div class="d-flex justify-content-between align-items-center mb-3">
      <h4 class="mb-0 fw-bold">
        <i class="bi bi-box-seam-fill text-primary me-2"></i>Products
      </h4>

      <a href="{{ route('admin.products.create') }}" class="btn btn-primary">
        <i class="bi bi-plus-lg me-1"></i> Add Product
      </a>
    </div>

    <!-- Product Table -->
    <div class="table-responsive">
      <table class="table table-hover align-middle border">

        <thead class="table-light">
          <tr>
            <th scope="col">Image</th>
            <th scope="col" class="w-25">Product</th>
            <th scope="col">Price</th>
            <th scope="col">Description</th>
            <th scope="col" class="text-center">Action</th>
          </tr>
        </thead>

        <tbody>

          @forelse($products as $product)
            <tr>
              <td>
                <img
                  src="{{ asset('storage/' . $product->product_image) }}"
                  width="80"
                  height="80"
                  alt="{{ $product->product_name }}"
                  class="rounded border"
                  style="object-fit: cover;"
                >
              </td>

              <td>{{ $product->product_name }}</td>

              <td>₹{{ number_format($product->price, 2) }}</td>

              <td>{{ $product->description }}</td>

              <!-- Action Buttons -->
              <td class="text-center">
                <div class="d-flex justify-content-center gap-2">

                  <!-- Update Button: GET Request -->
                  <a
                    href="{{ route('admin.products.edit', $product->id) }}"
                    class="btn btn-sm btn-warning"
                  >
                    <i class="bi bi-pencil-square me-1"></i> Update
                  </a>

                  <!-- Delete Button: DELETE Request -->
                  <form
                    action="{{ route('admin.products.delete', $product->id) }}"
                    method="POST"
                    onsubmit="return confirm('Are you sure you want to delete this product?');"
                  >
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-sm btn-danger">
                      <i class="bi bi-trash me-1"></i> Delete
                    </button>
                  </form>

                </div>
              </td>
            </tr>

          @empty
            <tr>
              <td colspan="5" class="text-center text-muted py-4">
                No products found.
              </td>
            </tr>
          @endforelse

        </tbody>
      </table>
    </div>

  </div>

  @push('scripts')
    <script src="{{ asset('backend/plugins/chart.js/Chart.min.js') }}"></script>
    <script src="{{ asset('backend/dist/js/demo.js') }}"></script>
    <script src="{{ asset('backend/dist/js/pages/dashboard3.js') }}"></script>
  @endpush

</x-backend-layout>
