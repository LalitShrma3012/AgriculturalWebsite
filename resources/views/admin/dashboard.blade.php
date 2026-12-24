
<x-backend-layout title="Admin Dashboard">

    @push('styles')
        <link rel="stylesheet" href="{{ asset('backend/dist/css/custom.css') }}">
        <style>
            .dashboard-wrapper {
                padding: 10px 5px 25px;
            }

            .dashboard-welcome {
                background: linear-gradient(120deg, #172b3a, #254b42);
                color: #fff;
                border-radius: 12px;
                padding: 25px 30px;
                margin-bottom: 25px;
                box-shadow: 0 5px 18px rgba(0,0,0,.08);
            }

            .dashboard-welcome h3 {
                font-weight: 700;
                margin-bottom: 7px;
            }

            .dashboard-welcome p {
                color: #d0ded9;
                margin-bottom: 0;
                font-size: 14px;
            }

            .dashboard-card {
                background: #fff;
                border: 1px solid #edf0f2;
                border-radius: 12px;
                min-height: 175px;
                padding: 20px;
                margin-bottom: 20px;
                box-shadow: 0 3px 12px rgba(0,0,0,.045);
                transition: transform .2s ease, box-shadow .2s ease;
            }

            .dashboard-card:hover {
                transform: translateY(-4px);
                box-shadow: 0 7px 20px rgba(0,0,0,.09);
            }

            .dashboard-card-top {
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-bottom: 22px;
            }

            .dashboard-icon {
                width: 46px;
                height: 46px;
                border-radius: 11px;
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 20px;
            }

            .icon-green { background: #e6f5ed; color: #24945b; }
            .icon-blue { background: #e8f0ff; color: #3974d8; }
            .icon-orange { background: #fff1df; color: #e69a31; }
            .icon-purple { background: #f1eaff; color: #8656c9; }

            .dashboard-label {
                color: #77818b;
                font-size: 13px;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: .5px;
            }

            .dashboard-number {
                font-size: 30px;
                font-weight: 700;
                color: #263746;
                line-height: 1.2;
            }

            .dashboard-subtitle {
                color: #9aa2aa;
                font-size: 12px;
                margin-top: 7px;
            }

            .enquiry-stat {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 7px 0;
                border-bottom: 1px solid #f0f1f3;
                font-size: 13px;
            }

            .enquiry-stat:last-child {
                border-bottom: 0;
            }

            .enquiry-stat strong {
                color: #263746;
                font-size: 15px;
            }

            .dashboard-placeholder {
                color: #9aa2aa;
                font-size: 13px;
                margin-top: 12px;
            }
        </style>
    @endpush

    <div class="container-fluid dashboard-wrapper">

        <!-- Welcome Header -->
        <div class="dashboard-welcome">
            <h3>
                <i class="fas fa-leaf mr-2"></i>
                Welcome to Root & Harvest
            </h3>
            <p>Manage your products, enquiries and website activities from one place.</p>
        </div>

        <!-- Dashboard Cards -->
        <div class="row">

            <!-- Card 1: Products -->
            <div class="col-xl-3 col-md-6">
                <div class="dashboard-card">
                    <div class="dashboard-card-top">
                        <div class="dashboard-label">Total Products</div>
                        <div class="dashboard-icon icon-green">
                            <i class="fas fa-box-open"></i>
                        </div>
                    </div>

                    <div class="dashboard-number">{{ $totalProducts }}</div>
                    <div class="dashboard-subtitle">Products available in your store</div>
                </div>
            </div>

            <!-- Card 2: Enquiries -->
            <div class="col-xl-3 col-md-6">
                <div class="dashboard-card">
                    <div class="dashboard-card-top mb-2">
                        <div class="dashboard-label">Enquiry Overview</div>
                        <div class="dashboard-icon icon-blue">
                            <i class="fas fa-comments"></i>
                        </div>
                    </div>

                    <div class="enquiry-stat">
                        <span>Total Enquiries</span>
                        <strong>{{ $totalEnquiries }}</strong>
                    </div>

                    <div class="enquiry-stat">
                        <span>Pending</span>
                        <strong class="text-warning">{{ $pendingEnquiries }}</strong>
                    </div>

                    <div class="enquiry-stat">
                        <span>Resolved</span>
                        <strong class="text-success">{{ $resolvedEnquiries }}</strong>
                    </div>
                </div>
            </div>

            <!-- Card 3: Other -->
            <div class="col-xl-3 col-md-6">
                <div class="dashboard-card">
                    <div class="dashboard-card-top">
                        <div class="dashboard-label">Other Statistics</div>
                        <div class="dashboard-icon icon-orange">
                            <i class="fas fa-chart-line"></i>
                        </div>
                    </div>

                    <div class="dashboard-number">--</div>
                    <div class="dashboard-subtitle">Additional insights coming soon</div>
                </div>
            </div>

            <!-- Card 4: Other -->
            <div class="col-xl-3 col-md-6">
                <div class="dashboard-card">
                    <div class="dashboard-card-top">
                        <div class="dashboard-label">Other Activities</div>
                        <div class="dashboard-icon icon-purple">
                            <i class="fas fa-layer-group"></i>
                        </div>
                    </div>

                    <div class="dashboard-number">--</div>
                    <div class="dashboard-subtitle">More dashboard features coming soon</div>
                </div>
            </div>

        </div>
    </div>

</x-backend-layout>
