<x-backend-layout title="Admin Dashboard">

    @push('styles')
        <link rel="stylesheet" href="{{ asset('backend/dist/css/dashboard.css') }}">
    @endpush

    @php
        $tiles = [
            ['Total products', $totalProducts, 'fa-box-open', 'db-navy', url('/admin/products'), 'Manage products'],
            ['Total enquiries', $totalEnquiries, 'fa-comments', 'db-teal', route('admin.enquiries'), 'View all enquiries'],
            ['Pending enquiries', $pendingEnquiries, 'fa-clock', 'db-ochre', route('admin.enquiries'), 'Go to enquiries'],
            ['Resolved enquiries', $resolvedEnquiries, 'fa-check-circle', 'db-green', route('admin.enquiries'), 'Go to enquiries'],
        ];
        $percent = $totalEnquiries > 0 ? round($resolvedEnquiries / $totalEnquiries * 100) : 0;
    @endphp

    <div class="container-fluid db">

        <div class="db-head">
            <h1>Dashboard</h1>
            <div class="db-crumb"><a href="{{ url('/admin/dashboard') }}">Home</a> / Dashboard</div>
        </div>

        <div class="row">
            @foreach ($tiles as [$label, $value, $icon, $color, $link, $action])
                <div class="col-xl-3 col-sm-6">
                    <a href="{{ $link }}" class="db-tile {{ $color }}">
                        <div class="db-tile-body">
                            <div class="db-tile-value">{{ $value }}</div>
                            <div>{{ $label }}</div>
                        </div>
                        <i class="fas {{ $icon }} db-tile-icon"></i>
                        <div class="db-tile-foot">{{ $action }} <i class="fas fa-arrow-circle-right"></i></div>
                    </a>
                </div>
            @endforeach
        </div>

        <div class="row">
            <div class="col-lg-8">
                <div class="db-panel">
                    <div class="db-panel-head">Enquiry status</div>
                    <div class="db-panel-body db-status">
                        <svg class="db-donut" viewBox="0 0 40 40" role="img" aria-label="{{ $percent }}% of enquiries resolved">
                            <circle class="{{ $totalEnquiries > 0 ? 'pending' : 'empty' }}" cx="20" cy="20" r="15.915" />
                            <circle class="resolved" cx="20" cy="20" r="15.915"
                                stroke-dasharray="{{ $percent }} {{ 100 - $percent }}" transform="rotate(-90 20 20)" />
                            <text x="20" y="22.5">{{ $percent }}%</text>
                        </svg>
                        <ul class="db-legend">
                            <li><span><span class="db-dot pending"></span>Pending</span><strong>{{ $pendingEnquiries }}</strong></li>
                            <li><span><span class="db-dot resolved"></span>Resolved</span><strong>{{ $resolvedEnquiries }}</strong></li>
                            <li><span>Total</span><strong>{{ $totalEnquiries }}</strong></li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="db-panel">
                    <div class="db-panel-head">Quick actions</div>
                    <div class="db-panel-body db-actions">
                        <a class="db-action" href="{{ url('/admin/products') }}"><i class="fas fa-box"></i>Products</a>
                        <a class="db-action" href="{{ route('admin.enquiries') }}"><i class="fas fa-comments"></i>Enquiries</a>
                        <a class="db-action" href="{{ url('/admin/settings') }}"><i class="fas fa-cog"></i>Settings</a>
                        <a class="db-action" href="{{ url('/') }}"><i class="fas fa-globe"></i>Website</a>
                    </div>
                </div>
            </div>
        </div>

    </div>

</x-backend-layout>
