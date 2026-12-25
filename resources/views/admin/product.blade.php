@push('styles')
  <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
  <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">

  <style>
    /* Product Card */
    .product-card {
      border: none;
      border-radius: 10px;
      overflow: hidden;
    }

    .product-card .card-header {
      background: #ffffff;
      border-bottom: 1px solid #e9ecef;
      padding: 18px;
    }

    .product-card .card-body {
      background: #ffffff;
    }

    .product-card .card-footer {
      background: #f8f9fa;
      color: #6c757d;
      border-top: 1px solid #e9ecef;
    }

    /* Product Table */
    #productsTable {
      color: #343a40;
      background-color: #ffffff;
    }

    #productsTable thead th {
      background-color: #f8f9fa;
      color: #495057;
      font-weight: 600;
      border-bottom: 2px solid #dee2e6;
      white-space: nowrap;
      vertical-align: middle;
    }

    #productsTable tbody td {
      vertical-align: middle;
    }

    #productsTable tbody tr:hover {
      background-color: #f8fbf8;
    }

    /* DataTables Search */
    .dataTables_wrapper .dataTables_filter input,
    .dataTables_wrapper .dataTables_length select {
      border: 1px solid #ced4da;
      border-radius: 5px;
      padding: 5px 10px;
      outline: none;
      background-color: #ffffff;
    }

    .dataTables_wrapper .dataTables_filter input:focus,
    .dataTables_wrapper .dataTables_length select:focus {
      border-color: #80bdff;
      box-shadow: 0 0 0 0.15rem rgba(0, 123, 255, 0.15);
    }

    /* Pagination */
    .dataTables_wrapper .page-item.active .page-link {
      background-color: #28a745;
      border-color: #28a745;
      color: #ffffff;
    }

    .dataTables_wrapper .page-link {
      color: #28a745;
    }

    .dataTables_wrapper .page-link:hover {
      background-color: #eaf5ed;
      color: #218838;
    }

    /* Product Image */
    .product-preview {
      transition: transform 0.2s ease;
    }

    .product-preview:hover {
      transform: scale(1.08);
    }

    /* Modal */
    #productImageModal .modal-header {
      background-color: #f8f9fa;
      border-bottom: 1px solid #e9ecef;
    }

    #productImageModal .modal-title {
      color: #343a40;
      font-weight: 600;
    }
  </style>
@endpush


<x-backend-layout title="Product Table">

  <div class="container-fluid mt-4">

    <!-- Product Card -->
    <div class="card product-card card-outline card-success shadow-sm">

      <!-- Card Header -->
      <div class="card-header d-flex justify-content-between align-items-center">

        <h3 class="card-title font-weight-bold w-100 text-center text-dark mb-0">
          <i class="fas fa-boxes text-success mr-2"></i>
          Product
        </h3>

        <a href="{{ route('admin.products.create') }}" class="btn btn-success btn-sm shadow-sm" title="Add New Product"
          style="position: absolute; right: 15px;">
          <i class="fas fa-plus"></i>
        </a>

      </div>

      <!-- Card Body -->
      <div class="card-body p-3">

        <div class="table-responsive">

          <table id="productsTable" class="table table-hover table-bordered table-sm">

            <thead class="thead-light">
              <tr>
                <th class="text-center" style="width: 60px;">S.No.</th>
                <th class="text-center" style="width: 75px;">Image</th>
                <th style="width: 180px;">Product Name</th>
                <th style="width: 110px;">Price</th>
                <th class="text-center" style="width: 120px;">Actions</th>
              </tr>
            </thead>

            <tbody>

              @foreach($products as $product)

                <tr>

                  <!-- Serial Number -->
                  <td class="text-center"></td>

                  <!-- Product Image -->
                  <td class="text-center align-middle">
                    <img src="{{ asset('storage/' . $product->product_image) }}" width="45" height="45"
                      alt="{{ $product->product_name }}" class="rounded border product-preview"
                      style="object-fit: cover; cursor: pointer;" data-toggle="modal" data-target="#productImageModal"
                      data-image="{{ asset('storage/' . $product->product_image) }}"
                      data-name="{{ $product->product_name }}">
                  </td>

                  <!-- Product Name -->
                  <td class="align-middle font-weight-bold">
                    {{ $product->product_name }}
                  </td>

                  <!-- Price -->
                  <td class="align-middle text-success font-weight-bold">
                    ₹{{ number_format($product->price, 2) }}
                  </td>

                  <!-- Actions -->
                  <td class="text-center align-middle">

                    <div class="d-flex justify-content-center">

                      <a href="{{ route('admin.products.edit', $product->id) }}"
                        class="btn btn-outline-success btn-sm mx-1" title="Edit Product">
                        <i class="fas fa-edit"></i>
                      </a>

                      <form action="{{ route('admin.products.delete', $product->id) }}" method="POST"
                        onsubmit="return confirm('Are you sure you want to delete this product?');">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-outline-danger btn-sm mx-1" title="Delete Product">
                          <i class="fas fa-trash-alt"></i>
                        </button>

                      </form>

                    </div>

                  </td>

                </tr>

              @endforeach

            </tbody>
          </table>

        </div>

      </div>

      <!-- Product Image Preview Modal -->
      <div class="modal fade" id="productImageModal" tabindex="-1" role="dialog">

        <div class="modal-dialog modal-dialog-centered" role="document">

          <div class="modal-content border-0 shadow-lg">

            <!-- Modal Header -->
            <div class="modal-header">

              <h5 class="modal-title" id="productModalTitle">
                Product Preview
              </h5>

              <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close">
                <span aria-hidden="true">&times;</span>
              </button>

            </div>

            <!-- Modal Body -->
            <div class="modal-body text-center p-4">

              <div class="card shadow-sm border-0 mb-0">

                <div class="card-body p-2">

                  <img src="" id="modalProductImage" class="img-fluid rounded" alt="Product Image"
                    style="max-height: 400px; width: 100%; object-fit: contain;">

                </div>

                <div class="card-footer bg-white">
                  <h6 class="font-weight-bold mb-0" id="modalProductName"></h6>
                </div>

              </div>

            </div>

          </div>

        </div>

      </div>

      <!-- Card Footer -->
      <div class="card-footer small">
        <i class="fas fa-info-circle mr-1 text-success"></i>
        Manage your products using the edit and delete actions.
      </div>

    </div>

  </div>


  @push('scripts')

    <!-- DataTables Core -->
    <script src="{{ asset('backend/plugins/datatables/jquery.dataTables.min.js') }}"></script>

    <!-- Bootstrap 4 Integration -->
    <script src="{{ asset('backend/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>

    <!-- Responsive Extension -->
    <script src="{{ asset('backend/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>

    <script src="{{ asset('backend/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>

    <script>
      $('#productsTable').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        responsive: true,
        pageLength: 10,
        lengthChange: true,
        order: [[0, 'asc']],

        columnDefs: [
          {
            // S.No.: each product keeps its number, so it can be sorted
            targets: 0,
            orderable: true,
            searchable: false,
            type: 'num',
            render: function (data, type, row, meta) {
              return meta.row + 1;
            }
          },
          {
            // Price: sort by the number, not the "₹2,025.00" text
            targets: 3,
            orderable: true,
            type: 'num',
            render: function (data, type) {
              if (type === 'sort' || type === 'type') {
                var text = $('<div>').html(data).text();
                return parseFloat(text.replace(/[^0-9.]/g, '')) || 0;
              }
              return data;
            }
          },
          {
            // Image and Actions: no sorting or searching
            targets: [1, 4],
            orderable: false,
            searchable: false
          },
          {
            // Product Name: searchable, but not sortable
            targets: 2,
            orderable: false
          }
        ]
      });

      // Product Image Preview
      $(document).on('click', '.product-preview', function () {
        let imageUrl = $(this).attr('data-image');
        let productName = $(this).attr('data-name');

        $('#modalProductImage').attr('src', imageUrl);
        $('#modalProductName').text(productName);
        $('#productModalTitle').text(productName);
      });
    </script>

  @endpush

</x-backend-layout>