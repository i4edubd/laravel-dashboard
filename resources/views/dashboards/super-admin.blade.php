@extends('layouts.metronic')

@php
    $pageTitle = 'Super Admin Dashboard';
    $pageSubtitle = 'Complete system overview and management';
@endphp

@section('page-content')
{{-- Statistics Cards Row --}}
<div class="row g-5 g-xl-8">
    {{-- Total Customers Card --}}
    <div class="col-xl-3">
        <div class="card card-xl-stretch mb-xl-8">
            <div class="card-body">
                <span class="svg-icon svg-icon-primary svg-icon-3x ms-n1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M16.0173 9H15.3945C14.2833 9 13.263 9.61425 12.7431 10.5963L12.154 11.7091C12.0645 11.8781 12.1072 12.0868 12.2559 12.2071L12.6402 12.5183C13.2631 13.0225 13.7556 13.6691 14.0764 14.4035L14.2321 14.7601C14.2957 14.9058 14.4396 15 14.5987 15H18.6747C19.7297 15 20.4057 13.8774 19.912 12.945L18.6686 10.5963C18.1487 9.61425 17.1285 9 16.0173 9Z" fill="currentColor"/>
                        <rect opacity="0.3" x="14" y="4" width="4" height="4" rx="2" fill="currentColor"/>
                        <path d="M4.65486 14.8559C5.40389 13.1224 7.11161 12 9 12C10.8884 12 12.5961 13.1224 13.3451 14.8559L14.793 18.2067C15.3636 19.5271 14.3955 21 12.9571 21H5.04292C3.60453 21 2.63644 19.5271 3.20698 18.2067L4.65486 14.8559Z" fill="currentColor"/>
                        <rect opacity="0.3" x="6" y="5" width="6" height="6" rx="3" fill="currentColor"/>
                    </svg>
                </span>
                <div class="text-gray-900 fw-bolder fs-2 mb-2 mt-5">4,567</div>
                <div class="fw-bold text-gray-400">Total Customers</div>
            </div>
        </div>
    </div>

    {{-- Active Connections Card --}}
    <div class="col-xl-3">
        <div class="card card-xl-stretch mb-xl-8">
            <div class="card-body">
                <span class="svg-icon svg-icon-success svg-icon-3x ms-n1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path opacity="0.3" d="M11 6.5C11 9 9 11 6.5 11C4 11 2 9 2 6.5C2 4 4 2 6.5 2C9 2 11 4 11 6.5ZM17.5 2C15 2 13 4 13 6.5C13 9 15 11 17.5 11C20 11 22 9 22 6.5C22 4 20 2 17.5 2ZM6.5 13C4 13 2 15 2 17.5C2 20 4 22 6.5 22C9 22 11 20 11 17.5C11 15 9 13 6.5 13ZM17.5 13C15 13 13 15 13 17.5C13 20 15 22 17.5 22C20 22 22 20 22 17.5C22 15 20 13 17.5 13Z" fill="currentColor"/>
                        <path d="M17.5 16C17.5 16 17.4 16 17.5 16L16.7 15.3C16.1 14.7 15.7 13.9 15.6 13.1C15.5 12.4 15.5 11.6 15.6 10.8C15.7 9.99999 16.1 9.19998 16.7 8.59998L17.4 7.90002H17.5C18.3 7.90002 19 7.20002 19 6.40002C19 5.60002 18.3 4.90002 17.5 4.90002C16.7 4.90002 16 5.60002 16 6.40002V6.5L15.3 7.20001C14.7 7.80001 13.9 8.19999 13.1 8.29999C12.4 8.39999 11.6 8.39999 10.8 8.29999C9.99999 8.19999 9.20001 7.80001 8.60001 7.20001L7.89999 6.5V6.40002C7.89999 5.60002 7.19999 4.90002 6.39999 4.90002C5.59999 4.90002 4.89999 5.60002 4.89999 6.40002C4.89999 7.20002 5.59999 7.90002 6.39999 7.90002H6.5L7.20001 8.59998C7.80001 9.19998 8.19999 9.99999 8.29999 10.8C8.39999 11.5 8.39999 12.3 8.29999 13.1C8.19999 13.9 7.80001 14.7 7.20001 15.3L6.5 16H6.39999C5.59999 16 4.89999 16.7 4.89999 17.5C4.89999 18.3 5.59999 19 6.39999 19C7.19999 19 7.89999 18.3 7.89999 17.5V17.4L8.60001 16.7C9.20001 16.1 9.99999 15.7 10.8 15.6C11.5 15.5 12.3 15.5 13.1 15.6C13.9 15.7 14.7 16.1 15.3 16.7L16 17.4V17.5C16 18.3 16.7 19 17.5 19C18.3 19 19 18.3 19 17.5C19 16.7 18.3 16 17.5 16Z" fill="currentColor"/>
                    </svg>
                </span>
                <div class="text-gray-900 fw-bolder fs-2 mb-2 mt-5">4,124</div>
                <div class="fw-bold text-gray-400">Active Connections</div>
            </div>
        </div>
    </div>

    {{-- Monthly Revenue Card --}}
    <div class="col-xl-3">
        <div class="card card-xl-stretch mb-xl-8">
            <div class="card-body">
                <span class="svg-icon svg-icon-warning svg-icon-3x ms-n1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M20 19.725V18.725C20 18.125 19.6 17.725 19 17.725H5C4.4 17.725 4 18.125 4 18.725V19.725H3C2.4 19.725 2 20.125 2 20.725V21.725H22V20.725C22 20.125 21.6 19.725 21 19.725H20Z" fill="currentColor"/>
                        <path opacity="0.3" d="M22 6.725V7.725C22 8.325 21.6 8.725 21 8.725H18C18.6 8.725 19 9.125 19 9.725C19 10.325 18.6 10.725 18 10.725V15.725C18.6 15.725 19 16.125 19 16.725V17.725H15V16.725C15 16.125 15.4 15.725 16 15.725V10.725C15.4 10.725 15 10.325 15 9.725C15 9.125 15.4 8.725 16 8.725H13C13.6 8.725 14 9.125 14 9.725C14 10.325 13.6 10.725 13 10.725V15.725C13.6 15.725 14 16.125 14 16.725V17.725H10V16.725C10 16.125 10.4 15.725 11 15.725V10.725C10.4 10.725 10 10.325 10 9.725C10 9.125 10.4 8.725 11 8.725H8C8.6 8.725 9 9.125 9 9.725C9 10.325 8.6 10.725 8 10.725V15.725C8.6 15.725 9 16.125 9 16.725V17.725H5V16.725C5 16.125 5.4 15.725 6 15.725V10.725C5.4 10.725 5 10.325 5 9.725C5 9.125 5.4 8.725 6 8.725H3C2.4 8.725 2 8.325 2 7.725V6.725L11 2.225C11.6 1.925 12.4 1.925 13 2.225L22 6.725Z" fill="currentColor"/>
                    </svg>
                </span>
                <div class="text-gray-900 fw-bolder fs-2 mb-2 mt-5">$228,450</div>
                <div class="fw-bold text-gray-400">Monthly Revenue</div>
            </div>
        </div>
    </div>

    {{-- Support Tickets Card --}}
    <div class="col-xl-3">
        <div class="card card-xl-stretch mb-xl-8">
            <div class="card-body">
                <span class="svg-icon svg-icon-danger svg-icon-3x ms-n1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path opacity="0.3" d="M20 15H4C2.9 15 2 14.1 2 13V7C2 6.4 2.4 6 3 6H21C21.6 6 22 6.4 22 7V13C22 14.1 21.1 15 20 15ZM13 12H11C10.5 12 10 12.4 10 13V16C10 16.5 10.4 17 11 17H13C13.6 17 14 16.6 14 16V13C14 12.4 13.6 12 13 12Z" fill="currentColor"/>
                        <path d="M14 6V5H10V6H8V5C8 3.9 8.9 3 10 3H14C15.1 3 16 3.9 16 5V6H14ZM20 15H14V16C14 16.6 13.5 17 13 17H11C10.5 17 10 16.6 10 16V15H4C3.6 15 3.3 14.9 3 14.7V18C3 19.1 3.9 20 5 20H19C20.1 20 21 19.1 21 18V14.7C20.7 14.9 20.4 15 20 15Z" fill="currentColor"/>
                    </svg>
                </span>
                <div class="text-gray-900 fw-bolder fs-2 mb-2 mt-5">42</div>
                <div class="fw-bold text-gray-400">Open Tickets</div>
            </div>
        </div>
    </div>
</div>

{{-- Charts and Recent Activity --}}
<div class="row g-5 g-xl-8">
    {{-- Revenue Chart --}}
    <div class="col-xl-8">
        <div class="card card-xl-stretch mb-5 mb-xl-8">
            <div class="card-header border-0 pt-5">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bolder fs-3 mb-1">Revenue Overview</span>
                    <span class="text-muted mt-1 fw-bold fs-7">Monthly revenue trends</span>
                </h3>
                <div class="card-toolbar">
                    <button type="button" class="btn btn-sm btn-icon btn-color-primary btn-active-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <rect x="10" y="10" width="4" height="4" rx="2" fill="currentColor"/>
                                <rect x="17" y="10" width="4" height="4" rx="2" fill="currentColor"/>
                                <rect x="3" y="10" width="4" height="4" rx="2" fill="currentColor"/>
                            </svg>
                        </span>
                    </button>
                </div>
            </div>
            <div class="card-body">
                <div class="notice d-flex bg-light-info rounded border-info border border-dashed p-6">
                    <span class="svg-icon svg-icon-2tx svg-icon-info me-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="10" fill="currentColor"/>
                            <rect x="11" y="14" width="7" height="2" rx="1" transform="rotate(-90 11 14)" fill="currentColor"/>
                            <rect x="11" y="17" width="2" height="2" rx="1" transform="rotate(-90 11 17)" fill="currentColor"/>
                        </svg>
                    </span>
                    <div class="d-flex flex-stack flex-grow-1">
                        <div class="fw-bold">
                            <h4 class="text-gray-900 fw-bolder">Revenue Chart</h4>
                            <div class="fs-6 text-gray-700">Interactive chart showing revenue trends over the past 12 months would be displayed here using Chart.js or ApexCharts.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- System Status --}}
    <div class="col-xl-4">
        <div class="card card-xl-stretch mb-5 mb-xl-8">
            <div class="card-header border-0 pt-5">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bolder fs-3 mb-1">System Status</span>
                    <span class="text-muted mt-1 fw-bold fs-7">Server and network health</span>
                </h3>
            </div>
            <div class="card-body py-3">
                <div class="mb-7">
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge badge-circle badge-success me-3" style="width: 12px; height: 12px;"></span>
                        <div class="flex-grow-1">
                            <a href="#" class="text-gray-800 text-hover-primary fw-bold fs-6">RADIUS Server</a>
                            <span class="text-muted fw-bold d-block">Online - 99.9% uptime</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge badge-circle badge-success me-3" style="width: 12px; height: 12px;"></span>
                        <div class="flex-grow-1">
                            <a href="#" class="text-gray-800 text-hover-primary fw-bold fs-6">Billing System</a>
                            <span class="text-muted fw-bold d-block">Operational</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge badge-circle badge-warning me-3" style="width: 12px; height: 12px;"></span>
                        <div class="flex-grow-1">
                            <a href="#" class="text-gray-800 text-hover-primary fw-bold fs-6">Backup Server</a>
                            <span class="text-muted fw-bold d-block">Maintenance Mode</span>
                        </div>
                    </div>
                    <div class="d-flex align-items-center mb-3">
                        <span class="badge badge-circle badge-success me-3" style="width: 12px; height: 12px;"></span>
                        <div class="flex-grow-1">
                            <a href="#" class="text-gray-800 text-hover-primary fw-bold fs-6">SMS Gateway</a>
                            <span class="text-muted fw-bold d-block">Active</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Recent Customers and Activities --}}
<div class="row g-5 g-xl-8">
    {{-- Recent Customers --}}
    <div class="col-xl-6">
        <div class="card card-xl-stretch mb-5 mb-xl-8">
            <div class="card-header border-0 pt-5">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bolder fs-3 mb-1">Recent Customers</span>
                    <span class="text-muted mt-1 fw-bold fs-7">Latest customer registrations</span>
                </h3>
                <div class="card-toolbar">
                    <a href="{{ route('customers.index') }}" class="btn btn-sm btn-light-primary">View All</a>
                </div>
            </div>
            <div class="card-body py-3">
                <div class="table-responsive">
                    <table class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                        <thead>
                            <tr class="fw-bolder text-muted">
                                <th class="min-w-150px">Customer</th>
                                <th class="min-w-140px">Package</th>
                                <th class="min-w-120px">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @for($i = 1; $i <= 5; $i++)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="d-flex justify-content-start flex-column">
                                            <a href="{{ route('customers.show', $i) }}" class="text-dark fw-bolder text-hover-primary fs-6">Customer {{ $i }}</a>
                                            <span class="text-muted fw-bold text-muted d-block fs-7">customer{{ $i }}@example.com</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="text-dark fw-bolder d-block fs-6">Premium 50 Mbps</span>
                                </td>
                                <td>
                                    <span class="badge badge-light-success">Active</span>
                                </td>
                            </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent Activity --}}
    <div class="col-xl-6">
        <div class="card card-xl-stretch mb-xl-8">
            <div class="card-header border-0 pt-5">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bolder fs-3 mb-1">Recent Activity</span>
                    <span class="text-muted mt-1 fw-bold fs-7">System activity log</span>
                </h3>
            </div>
            <div class="card-body py-3">
                <div class="timeline-label">
                    @for($i = 1; $i <= 5; $i++)
                    <div class="timeline-item">
                        <div class="timeline-label fw-bolder text-gray-800 fs-6">{{ $i }}h</div>
                        <div class="timeline-badge">
                            <i class="fa fa-genderless text-{{ ['warning', 'success', 'danger', 'primary', 'info'][$i % 5] }} fs-1"></i>
                        </div>
                        <div class="timeline-content fw-bolder text-gray-800 ps-3">
                            {{ ['New customer registration', 'Payment received', 'Support ticket created', 'Package upgraded', 'Connection restored'][$i % 5] }}
                            <span class="text-muted fw-bold d-block">by Admin User</span>
                        </div>
                    </div>
                    @endfor
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
