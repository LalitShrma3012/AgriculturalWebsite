<x-backend-layout title="Add Product">

<div class="content-header">
  <div class="container-fluid">
    <div class="row">
      <div class="col-sm-6">
        <h1 class="m-0">Add Product</h1>
      </div>
      <div class="col-sm-6">
        <ol class="breadcrumb float-sm-right">
          <li class="breadcrumb-item"><a href="{{ url('/admin/dashboard') }}">Dashboard</a></li>
          <li class="breadcrumb-item"><a href="{{ url('/admin/products') }}">Products</a></li>
          <li class="breadcrumb-item active">Add Product</li>
        </ol>
      </div>
    </div>
  </div>
</div>

<section class="content">
  <div class="container-fluid">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <form action="{{ route('admin.products.store') }}"
              method="POST"
              enctype="multipart/form-data">
              @csrf

          <div class="card card-primary card-outline shadow-sm">
            <div class="card-header">
              <h3 class="card-title font-weight-bold">
                <i class="fas fa-box-open mr-2"></i>Product information
              </h3>
            </div>

            <div class="card-body">

              <div class="form-group">
                <label for="productName">Product name</label>
                <input type="text"
                    class="form-control form-control-lg @error('product_name') is-invalid @enderror"
                    id="productName"
                    name="product_name"
                    value="{{ old('product_name') }}"
                    placeholder="e.g. Seeds and Seedlings">

                @error('product_name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
                <small class="form-text text-muted">Use a clear name customers can recognize.</small>
              </div>

              <div class="form-group">
                <label for="productPrice">Price</label>
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text">₹</span>
                  </div>
                  <input type="number" class="form-control @error('price') is-invalid @enderror" id="productPrice" name="price" min="0" step="0.01" placeholder="0.00">

                </div>
              </div>


              <div class="form-group">
                <label for="productDescription">Description</label>

                <textarea
                    class="form-control @error('description') is-invalid @enderror"
                    id="productDescription"
                    name="description"
                    rows="4"
                    placeholder="High-germination, heirloom seeds and healthy saplings nurtured for strong roots and abundant harvests.">{{ old('description') }}</textarea>
                    @error('description')
                    <div class="invalid-feedback">{{ $message}}</div>
                    @enderror
              </div>

              <div class="form-group mb-0">
                <label for="exampleInputFile">Product image</label>
                <div class="custom-file">
                  <input type="file" 
                  class="custom-file-input @error('product_image') is-invalid @enderror" 
                  id="exampleInputFile" name="product_image" accept="image/*">
                  <label class="custom-file-label" for="exampleInputFile">Choose product image</label>
                </div>

                @error('product_image')
                    <small class="text-danger">
                        {{ $message }}
                    </small>
                @enderror
                <small class="form-text text-muted">Recommended: JPG or PNG, 1:1 aspect ratio.</small>
              </div>
            </div>

            <div class="card-footer d-flex justify-content-end">
              <a href="{{ url('/admin/products') }}" class="btn btn-outline-secondary mr-2">Cancel</a>
              <button type="submit" class="btn btn-primary px-4">
                <i class="fas fa-plus mr-1"></i> Save product
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</section>

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            var fileInput = document.getElementById('exampleInputFile');

            if (fileInput) {
                fileInput.addEventListener('change', function () {
                    var label = this.nextElementSibling;
                    label.textContent = this.files.length ? this.files[0].name : 'Choose product image';
                });
            }
        });
    </script>
@endpush
</x-backend-layout>