<x-backend-layout title="Update Product">

    @push('styles')
        <link rel="stylesheet" href="{{ asset('backend/dist/css/forms.css') }}">
    @endpush

    <div class="container-fluid pf">

        <div class="pf-head">
            <h1>Update Product</h1>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/admin/dashboard') }}">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ url('/admin/products') }}">Products</a></li>
                <li class="breadcrumb-item active">Update Product</li>
            </ol>
        </div>

        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-lg-8">
                    <div class="card pf-card">
                        <div class="card-header">Product information</div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="productName">Product name</label>
                                <input type="text" id="productName" name="product_name"
                                    class="form-control @error('product_name') is-invalid @enderror"
                                    value="{{ old('product_name', $product->product_name) }}" placeholder="e.g. Seeds and Seedlings">
                                @error('product_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Use a clear name customers can recognize.</small>
                            </div>

                            <div class="form-group">
                                <label for="productPrice">Price</label>
                                <div class="input-group">
                                    <div class="input-group-prepend"><span class="input-group-text">₹</span></div>
                                    <input type="number" id="productPrice" name="price" min="0" step="0.01"
                                        class="form-control @error('price') is-invalid @enderror"
                                        value="{{ old('price', $product->price) }}" placeholder="0.00">
                                </div>
                                @error('price')
                                    <div class="invalid-feedback d-block">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="form-group mb-0">
                                <label for="productDescription">Description</label>
                                <textarea id="productDescription" name="description" rows="7"
                                    class="form-control @error('description') is-invalid @enderror"
                                    placeholder="Describe the product">{{ old('description', $product->description) }}</textarea>
                                @error('description')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4">
                    <div class="card pf-card">
                        <div class="card-header">Product image</div>
                        <div class="card-body">
                            <div class="pf-preview">
                                <img id="imagePreview" class="pf-preview-img" src="{{ asset('storage/' . $product->product_image) }}" alt="{{ $product->product_name }}">
                            </div>
                            <div class="custom-file">
                                <input type="file" id="exampleInputFile" name="product_image" accept="image/*"
                                    class="custom-file-input @error('product_image') is-invalid @enderror">
                                <label class="custom-file-label" for="exampleInputFile">Choose new image</label>
                            </div>
                            @error('product_image')
                                <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Leave empty to keep the current image. Recommended: JPG or PNG, 1:1 ratio.</small>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pf-actions">
                <a href="{{ route('admin.products.table') }}" class="btn btn-outline-secondary mr-2">Cancel</a>
                <button type="submit" class="btn pf-save"><i class="fas fa-save mr-1"></i> Save product</button>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                var input = document.getElementById('exampleInputFile');
                var img = document.getElementById('imagePreview');
                var empty = document.getElementById('imageEmpty');
                var original = img.getAttribute('src');

                input.addEventListener('change', function () {
                    var file = this.files[0];
                    var src = file ? URL.createObjectURL(file) : original;

                    this.nextElementSibling.textContent = file ? file.name : 'Choose new image';
                    if (src) { img.src = src; } else { img.removeAttribute('src'); }
                    img.classList.toggle('d-none', !src);
                    if (empty) { empty.classList.toggle('d-none', !!src); }
                });
            });
        </script>
    @endpush

</x-backend-layout>