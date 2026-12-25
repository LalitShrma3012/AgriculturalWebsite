@push('styles')
    <!-- DataTables Bootstrap 4 -->
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">
    <!-- DataTables Responsive -->
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">
@endpush

<x-backend-layout title="Enquiry Management">

    <div class="container-fluid mt-4">

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">&times;</button>
            </div>
        @endif

        <!-- Enquiry Card -->
        <div class="card enquiry-card card-outline card-success shadow-sm">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h3 class="card-title font-weight-bold w-100 text-center text-dark mb-0">
                    <i class="fas fa-comments text-success mr-2"></i>Customer Enquiries
                </h3>
            </div>

            <div class="card-body p-3">
                <div class="table-responsive">
                    <table id="enquiriesTable" class="table table-hover table-bordered table-sm">
                        <thead class="thead-light">
                            <tr>
                                <th class="text-center" style="width: 60px;">S.No.</th>
                                <th style="min-width: 140px;">Customer Name</th>
                                <th style="min-width: 170px;">Email</th>
                                <th style="min-width: 110px;">Phone</th>
                                <th style="min-width: 150px;">Subject</th>
                                <th class="text-center" style="width: 110px;">Status</th>
                                <th style="min-width: 140px;">Submitted On</th>
                                <th class="text-center" style="width: 90px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($enquiries as $enquiry)
                                <tr>
                                    <td class="text-center"></td>
                                    <td class="font-weight-bold">{{ $enquiry->name }}</td>
                                    <td>{{ $enquiry->email }}</td>
                                    <td>{{ $enquiry->phone }}</td>
                                    <td>{{ $enquiry->subject }}</td>
                                    <td class="text-center">
                                        @if(strtolower($enquiry->status) === 'resolved')
                                            <span class="badge badge-success px-2 py-1">Resolved</span>
                                        @else
                                            <span class="badge badge-warning px-2 py-1">Pending</span>
                                        @endif
                                    </td>
                                    <td data-order="{{ $enquiry->created_at->timestamp }}">
                                        {{ $enquiry->created_at->format('d M Y, h:i A') }}
                                    </td>
                                    <td class="text-center">
                                        <button type="button" class="btn btn-outline-success btn-sm view-enquiry"
                                            title="View Enquiry" data-toggle="modal" data-target="#enquiryModal"
                                            data-name="{{ $enquiry->name }}" data-email="{{ $enquiry->email }}"
                                            data-phone="{{ $enquiry->phone }}" data-subject="{{ $enquiry->subject }}"
                                            data-message="{{ $enquiry->message }}" data-status="{{ $enquiry->status }}"
                                            data-date="{{ $enquiry->created_at->format('d M Y, h:i A') }}"
                                            data-url="{{ route('admin.enquiries.resolve', $enquiry->id) }}">
                                            <i class="fas fa-eye"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card-footer small">
                <i class="fas fa-info-circle mr-1 text-success"></i>
                View and manage enquiries submitted through your website.
            </div>
        </div>
    </div>

    <!-- Enquiry Details Modal -->
    <div class="modal fade" id="enquiryModal" tabindex="-1" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content border-0 shadow-lg">

                <div class="modal-header bg-light border-bottom">
                    <h5 class="modal-title text-dark font-weight-bold">
                        <i class="fas fa-envelope-open-text text-success mr-2"></i>Enquiry Details
                    </h5>
                    <button type="button" class="close text-dark" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

                <div class="modal-body p-4">
                    <div class="row">
                        @foreach ([
                            'modalName' => 'Customer Name', 'modalEmail' => 'Email Address',
                            'modalPhone' => 'Phone Number', 'modalSubject' => 'Subject',
                            'modalStatus' => 'Current Status', 'modalDate' => 'Submitted On',
                        ] as $id => $label)
                            <div class="col-md-6 mb-3">
                                <div class="small text-muted">{{ $label }}</div>
                                <div class="font-weight-bold text-break" id="{{ $id }}"></div>
                            </div>
                        @endforeach

                        <div class="col-12">
                            <div class="small text-muted mb-1">Customer Message</div>
                            <div class="bg-light border rounded p-3 text-break" id="modalMessage"></div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer bg-light">
                    <form id="resolveForm" method="POST" class="m-0">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-success btn-sm">
                            <i class="fas fa-check mr-1"></i>Resolved
                        </button>
                    </form>
                    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
                </div>

            </div>
        </div>
    </div>

    @push('scripts')
        <script src="{{ asset('backend/plugins/datatables/jquery.dataTables.min.js') }}"></script>
        <script src="{{ asset('backend/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js') }}"></script>
        <script src="{{ asset('backend/plugins/datatables-responsive/js/dataTables.responsive.min.js') }}"></script>
        <script src="{{ asset('backend/plugins/datatables-responsive/js/responsive.bootstrap4.min.js') }}"></script>

        <script>
            // Only S.No. (0) and Submitted On (6) are sortable.
            // Submitted On sorts by the data-order timestamp on each cell.
            $('#enquiriesTable').DataTable({
                paging: true,
                searching: true,
                ordering: true,
                responsive: true,
                pageLength: 10,
                lengthChange: true,
                order: [[6, 'desc']],
                columnDefs: [
                    {
                        targets: 0,
                        searchable: false,
                        type: 'num',
                        render: function (data, type, row, meta) {
                            return meta.row + 1;
                        }
                    },
                    { targets: [1, 2, 3, 4, 5], orderable: false },
                    { targets: 7, orderable: false, searchable: false }
                ]
            });

            // View Enquiry Details
            $(document).on('click', '.view-enquiry', function () {
                let enquiry = $(this);

                $('#modalName').text(enquiry.attr('data-name'));
                $('#modalEmail').text(enquiry.attr('data-email'));
                $('#modalPhone').text(enquiry.attr('data-phone'));
                $('#modalSubject').text(enquiry.attr('data-subject'));
                $('#modalMessage').text(enquiry.attr('data-message'));
                $('#modalDate').text(enquiry.attr('data-date'));

                let resolved = enquiry.attr('data-status').toLowerCase() === 'resolved';

                $('#modalStatus').html(resolved
                    ? '<span class="badge badge-success px-2 py-1">Resolved</span>'
                    : '<span class="badge badge-warning px-2 py-1">Pending</span>');

                // Point the form at this enquiry; hide the button if already resolved
                $('#resolveForm')
                    .attr('action', enquiry.attr('data-url'))
                    .toggleClass('d-none', resolved);
            });
        </script>
    @endpush

</x-backend-layout>