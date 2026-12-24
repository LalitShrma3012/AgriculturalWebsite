@push('styles')

    <!-- DataTables Bootstrap 4 -->
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-bs4/css/dataTables.bootstrap4.min.css') }}">

    <!-- DataTables Responsive -->
    <link rel="stylesheet" href="{{ asset('backend/plugins/datatables-responsive/css/responsive.bootstrap4.min.css') }}">


@endpush


<x-backend-layout title="Enquiry Management">

    <div class="container-fluid mt-4">

        <!-- Enquiry Card -->
        <div class="card enquiry-card card-outline card-success shadow-sm">

            <!-- Card Header -->
            <div class="card-header d-flex justify-content-between align-items-center">

                <h3 class="card-title font-weight-bold w-100 text-center text-dark mb-0">

                    <i class="fas fa-comments text-success mr-2"></i>
                    Customer Enquiries

                </h3>

            </div>


            <!-- Card Body -->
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

                                    <!-- Serial Number -->
                                    <td class="text-center"></td>


                                    <!-- Customer Name -->
                                    <td class="font-weight-bold">
                                        {{ $enquiry->name }}
                                    </td>


                                    <!-- Email -->
                                    <td>
                                        {{ $enquiry->email }}
                                    </td>


                                    <!-- Phone -->
                                    <td>
                                        {{ $enquiry->phone }}
                                    </td>


                                    <!-- Subject -->
                                    <td>
                                        {{ $enquiry->subject }}
                                    </td>


                                    <!-- Status -->
                                    <td class="text-center">

                                        @if(strtolower($enquiry->status) === 'resolved')

                                            <span class="badge badge-success px-2 py-1">
                                                Resolved
                                            </span>

                                        @else

                                            <span class="badge badge-warning px-2 py-1">
                                                Pending
                                            </span>

                                        @endif

                                    </td>


                                    <!-- Submission Date -->
                                    <td data-order="{{ $enquiry->created_at->timestamp }}">

                                        {{ $enquiry->created_at->format('d M Y, h:i A') }}

                                    </td>


                                    <!-- View Action -->
                                    <td class="text-center">

                                        <button type="button"
                                            class="btn btn-outline-success btn-sm view-enquiry"
                                            title="View Enquiry"

                                            data-toggle="modal"
                                            data-target="#enquiryModal"

                                            data-name="{{ $enquiry->name }}"
                                            data-email="{{ $enquiry->email }}"
                                            data-phone="{{ $enquiry->phone }}"
                                            data-subject="{{ $enquiry->subject }}"
                                            data-message="{{ $enquiry->message }}"
                                            data-status="{{ $enquiry->status }}"
                                            data-date="{{ $enquiry->created_at->format('d M Y, h:i A') }}">

                                            <i class="fas fa-eye"></i>

                                        </button>

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

            </div>


            <!-- Card Footer -->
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

                <!-- Modal Header -->
                <div class="modal-header bg-light border-bottom">

                    <h5 class="modal-title text-dark font-weight-bold">

                        <i class="fas fa-envelope-open-text text-success mr-2"></i>

                        Enquiry Details

                    </h5>

                    <button type="button"
                        class="close text-dark"
                        data-dismiss="modal"
                        aria-label="Close">

                        <span aria-hidden="true">&times;</span>

                    </button>

                </div>


                <!-- Modal Body -->
                <div class="modal-body p-4">

                    <div class="row">

                        <!-- Customer Name -->
                        <div class="col-md-6">

                            <div class="enquiry-detail-label">
                                Customer Name
                            </div>

                            <div class="enquiry-detail-value" id="modalName"></div>

                        </div>


                        <!-- Email -->
                        <div class="col-md-6">

                            <div class="enquiry-detail-label">
                                Email Address
                            </div>

                            <div class="enquiry-detail-value" id="modalEmail"></div>

                        </div>


                        <!-- Phone -->
                        <div class="col-md-6">

                            <div class="enquiry-detail-label">
                                Phone Number
                            </div>

                            <div class="enquiry-detail-value" id="modalPhone"></div>

                        </div>


                        <!-- Subject -->
                        <div class="col-md-6">

                            <div class="enquiry-detail-label">
                                Subject
                            </div>

                            <div class="enquiry-detail-value" id="modalSubject"></div>

                        </div>


                        <!-- Status -->
                        <div class="col-md-6">

                            <div class="enquiry-detail-label">
                                Current Status
                            </div>

                            <div class="enquiry-detail-value" id="modalStatus"></div>

                        </div>


                        <!-- Date -->
                        <div class="col-md-6">

                            <div class="enquiry-detail-label">
                                Submitted On
                            </div>

                            <div class="enquiry-detail-value" id="modalDate"></div>

                        </div>


                        <!-- Message -->
                        <div class="col-12">

                            <div class="enquiry-detail-label">
                                Customer Message
                            </div>

                            <div class="enquiry-message" id="modalMessage"></div>

                        </div>

                    </div>

                </div>


                <!-- Modal Footer -->
                <div class="modal-footer bg-light">

                    <button type="button"
                        class="btn btn-secondary btn-sm"
                        data-dismiss="modal">

                        Close

                    </button>

                </div>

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

            // Initialize DataTable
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
                        orderable: false,

                        render: function (data, type, row, meta) {

                            return meta.row + meta.settings._iDisplayStart + 1;

                        }
                    },

                    {
                        targets: 7,
                        orderable: false,
                        searchable: false
                    }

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


                // Status badge
                let status = enquiry.attr('data-status');

                if (status.toLowerCase() === 'resolved') {

                    $('#modalStatus').html(
                        '<span class="badge badge-success px-2 py-1">Resolved</span>'
                    );

                } else {

                    $('#modalStatus').html(
                        '<span class="badge badge-warning px-2 py-1">Pending</span>'
                    );

                }

            });

        </script>

    @endpush

</x-backend-layout>