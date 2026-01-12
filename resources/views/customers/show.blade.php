@extends('layouts.metronic')

@php
    $pageTitle = 'Customer Details';
    $pageSubtitle = 'View complete customer information';
    // Fallback to id 1 for demonstration - in production, handle missing customer with 404
    $customerId = $customer->id ?? 1;
    $pageActions = '<a href="'.route('customers.edit', $customerId).'" class="btn btn-sm btn-primary">
        <span class="svg-icon svg-icon-2">
            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                <path opacity="0.3" d="M21.4 8.35303L19.241 10.511L13.485 4.755L15.643 2.59595C16.0248 2.21423 16.5426 1.99988 17.0825 1.99988C17.6224 1.99988 18.1402 2.21423 18.522 2.59595L21.4 5.474C21.7817 5.85581 21.9962 6.37355 21.9962 6.91345C21.9962 7.45335 21.7817 7.97122 21.4 8.35303Z" fill="currentColor"/>
                <path d="M11.072 6.16795L6.815 10.426L4.656 8.26795L8.913 4.01095L11.072 6.16795Z" fill="currentColor"/>
                <path d="M16.243 13.013L12.485 9.25495L4.343 17.397L3.686 20.743C3.59803 21.1962 3.67266 21.6662 3.89732 22.0678C4.12198 22.4694 4.48074 22.7762 4.91133 22.9363C5.34192 23.0965 5.81547 23.1002 6.24844 22.9467C6.68141 22.7931 7.04382 22.4915 7.273 22.099L9.828 18.972L11.986 21.129L16.243 13.013Z" fill="currentColor"/>
            </svg>
        </span>
        Edit Customer
    </a>
    <a href="'.route('customers.index').'" class="btn btn-sm btn-light">Back to List</a>';
@endphp

@section('page-content')
{{-- Customer Header Card --}}
<div class="card mb-5 mb-xl-10">
    <div class="card-body pt-9 pb-0">
        <!--begin::Details-->
        <div class="d-flex flex-wrap flex-sm-nowrap mb-3">
            <!--begin::Image-->
            <div class="me-7 mb-4">
                <div class="symbol symbol-100px symbol-lg-160px symbol-fixed position-relative">
                    <img src="{{ asset('media/avatars/blank.png') }}" alt="Customer Avatar" />
                    <div class="position-absolute translate-middle bottom-0 start-100 mb-6 bg-success rounded-circle border border-4 border-white h-20px w-20px"></div>
                </div>
            </div>
            <!--end::Image-->

            <!--begin::Info-->
            <div class="flex-grow-1">
                <!--begin::Title-->
                <div class="d-flex justify-content-between align-items-start flex-wrap mb-2">
                    <!--begin::User-->
                    <div class="d-flex flex-column">
                        <div class="d-flex align-items-center mb-2">
                            <a href="#" class="text-gray-900 text-hover-primary fs-2 fw-bolder me-1">
                                {{ $customer->name ?? 'John Doe' }}
                            </a>
                            <a href="#">
                                <span class="svg-icon svg-icon-1 svg-icon-primary">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24px" height="24px" viewBox="0 0 24 24">
                                        <path d="M10.0813 3.7242C10.8849 2.16438 13.1151 2.16438 13.9187 3.7242V3.7242C14.4016 4.66147 15.4909 5.1127 16.4951 4.79139V4.79139C18.1663 4.25668 19.7433 5.83365 19.2086 7.50485V7.50485C18.8873 8.50905 19.3385 9.59842 20.2758 10.0813V10.0813C21.8356 10.8849 21.8356 13.1151 20.2758 13.9187V13.9187C19.3385 14.4016 18.8873 15.491 19.2086 16.4951V16.4951C19.7433 18.1663 18.1663 19.7433 16.4951 19.2086V19.2086C15.491 18.8873 14.4016 19.3385 13.9187 20.2758V20.2758C13.1151 21.8356 10.8849 21.8356 10.0813 20.2758V20.2758C9.59842 19.3385 8.50905 18.8873 7.50485 19.2086V19.2086C5.83365 19.7433 4.25668 18.1663 4.79139 16.4951V16.4951C5.1127 15.491 4.66147 14.4016 3.7242 13.9187V13.9187C2.16438 13.1151 2.16438 10.8849 3.7242 10.0813V10.0813C4.66147 9.59842 5.1127 8.50905 4.79139 7.50485V7.50485C4.25668 5.83365 5.83365 4.25668 7.50485 4.79139V4.79139C8.50905 5.1127 9.59842 4.66147 10.0813 3.7242V3.7242Z" fill="#00A3FF"/>
                                        <path class="permanent" d="M14.8563 9.1903C15.0606 8.94984 15.3771 8.9385 15.6175 9.14289C15.858 9.34728 15.8229 9.66433 15.6185 9.9048L11.863 14.6558C11.6554 14.9001 11.2876 14.9258 11.048 14.7128L8.47656 12.4271C8.24068 12.2174 8.21944 11.8563 8.42911 11.6204C8.63877 11.3845 8.99996 11.3633 9.23583 11.5729L11.3706 13.4705L14.8563 9.1903Z" fill="white"/>
                                    </svg>
                                </span>
                            </a>
                        </div>
                        <div class="d-flex flex-wrap fw-bold fs-6 mb-4 pe-2">
                            <a href="#" class="d-flex align-items-center text-gray-400 text-hover-primary me-5 mb-2">
                                <span class="svg-icon svg-icon-4 me-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3" d="M21 19H3C2.4 19 2 18.6 2 18V6C2 5.4 2.4 5 3 5H21C21.6 5 22 5.4 22 6V18C22 18.6 21.6 19 21 19Z" fill="currentColor"/>
                                        <path d="M21 5H2.99999C2.69999 5 2.49999 5.10005 2.29999 5.30005L11.2 13.3C11.7 13.7 12.4 13.7 12.8 13.3L21.7 5.30005C21.5 5.10005 21.3 5 21 5Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                {{ $customer->email ?? 'john.doe@example.com' }}
                            </a>
                            <a href="#" class="d-flex align-items-center text-gray-400 text-hover-primary me-5 mb-2">
                                <span class="svg-icon svg-icon-4 me-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M5 20H19V21C19 21.6 18.6 22 18 22H6C5.4 22 5 21.6 5 21V20ZM19 3C19 2.4 18.6 2 18 2H6C5.4 2 5 2.4 5 3V4H19V3Z" fill="currentColor"/>
                                        <path opacity="0.3" d="M19 4H5V20H19V4Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                {{ $customer->phone ?? '+1 234 567 8900' }}
                            </a>
                            <a href="#" class="d-flex align-items-center text-gray-400 text-hover-primary mb-2">
                                <span class="svg-icon svg-icon-4 me-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3" d="M18.0624 15.3453L13.1624 20.7453C12.5624 21.4453 11.5624 21.4453 10.9624 20.7453L6.06242 15.3453C4.56242 13.6453 3.76242 11.4453 4.06242 8.94534C4.56242 5.34534 7.46242 2.44534 11.0624 2.04534C15.8624 1.54534 19.9624 5.24534 19.9624 9.94534C19.9624 12.0453 19.2624 13.9453 18.0624 15.3453Z" fill="currentColor"/>
                                        <path d="M12.0624 13.0453C13.7193 13.0453 15.0624 11.7022 15.0624 10.0453C15.0624 8.38849 13.7193 7.04535 12.0624 7.04535C10.4056 7.04535 9.06241 8.38849 9.06241 10.0453C9.06241 11.7022 10.4056 13.0453 12.0624 13.0453Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                {{ $customer->address ?? 'San Francisco, USA' }}
                            </a>
                        </div>
                    </div>
                    <!--end::User-->

                    <!--begin::Actions-->
                    <div class="d-flex my-4">
                        <div class="me-0">
                            <button class="btn btn-sm btn-icon btn-bg-light btn-active-color-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">
                                <i class="bi bi-three-dots fs-3"></i>
                            </button>
                            <div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-800 menu-state-bg-light-primary fw-bold w-200px py-3" data-kt-menu="true">
                                <div class="menu-item px-3">
                                    <div class="menu-content text-muted pb-2 px-3 fs-7 text-uppercase">Actions</div>
                                </div>
                                <div class="menu-item px-3">
                                    <a href="#" class="menu-link px-3">Send Email</a>
                                </div>
                                <div class="menu-item px-3">
                                    <a href="#" class="menu-link px-3">Send SMS</a>
                                </div>
                                <div class="menu-item px-3">
                                    <a href="#" class="menu-link px-3" data-bs-toggle="modal" data-bs-target="#kt_modal_suspend">Suspend Account</a>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!--end::Actions-->
                </div>
                <!--end::Title-->

                <!--begin::Stats-->
                <div class="d-flex flex-wrap flex-stack">
                    <div class="d-flex flex-column flex-grow-1 pe-8">
                        <div class="d-flex flex-wrap">
                            <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="fs-2 fw-bolder">{{ $customer->connection_type ?? 'PPPoE' }}</div>
                                </div>
                                <div class="fw-bold fs-6 text-gray-400">Connection Type</div>
                            </div>
                            <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <span class="svg-icon svg-icon-3 svg-icon-success me-2">
                                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                            <rect opacity="0.5" x="13" y="6" width="13" height="2" rx="1" transform="rotate(90 13 6)" fill="currentColor"/>
                                            <path d="M12.5657 8.56569L16.75 12.75C17.1642 13.1642 17.8358 13.1642 18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25L12.7071 5.70711C12.3166 5.31658 11.6834 5.31658 11.2929 5.70711L5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75C6.16421 13.1642 6.83579 13.1642 7.25 12.75L11.4343 8.56569C11.7467 8.25327 12.2533 8.25327 12.5657 8.56569Z" fill="currentColor"/>
                                        </svg>
                                    </span>
                                    <div class="fs-2 fw-bolder">{{ $customer->bandwidth ?? '50 Mbps' }}</div>
                                </div>
                                <div class="fw-bold fs-6 text-gray-400">Bandwidth</div>
                            </div>
                            <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="fs-2 fw-bolder">{{ $customer->monthly_fee ?? '$49.99' }}</div>
                                </div>
                                <div class="fw-bold fs-6 text-gray-400">Monthly Fee</div>
                            </div>
                            <div class="border border-gray-300 border-dashed rounded min-w-125px py-3 px-4 me-6 mb-3">
                                <div class="d-flex align-items-center">
                                    <div class="fs-2 fw-bolder">
                                        <span class="badge badge-light-success">{{ $customer->status ?? 'Active' }}</span>
                                    </div>
                                </div>
                                <div class="fw-bold fs-6 text-gray-400">Status</div>
                            </div>
                        </div>
                    </div>
                </div>
                <!--end::Stats-->
            </div>
            <!--end::Info-->
        </div>
        <!--end::Details-->

        <!--begin::Navs-->
        <ul class="nav nav-stretch nav-line-tabs nav-line-tabs-2x border-transparent fs-5 fw-bolder">
            <li class="nav-item mt-2">
                <a class="nav-link text-active-primary ms-0 me-10 py-5 active" data-bs-toggle="tab" href="#kt_tab_pane_overview">Overview</a>
            </li>
            <li class="nav-item mt-2">
                <a class="nav-link text-active-primary ms-0 me-10 py-5" data-bs-toggle="tab" href="#kt_tab_pane_billing">Billing History</a>
            </li>
            <li class="nav-item mt-2">
                <a class="nav-link text-active-primary ms-0 me-10 py-5" data-bs-toggle="tab" href="#kt_tab_pane_usage">Usage Statistics</a>
            </li>
            <li class="nav-item mt-2">
                <a class="nav-link text-active-primary ms-0 me-10 py-5" data-bs-toggle="tab" href="#kt_tab_pane_tickets">Support Tickets</a>
            </li>
            <li class="nav-item mt-2">
                <a class="nav-link text-active-primary ms-0 me-10 py-5" data-bs-toggle="tab" href="#kt_tab_pane_settings">Settings</a>
            </li>
        </ul>
        <!--end::Navs-->
    </div>
</div>

{{-- Tab Content --}}
<div class="tab-content" id="myTabContent">
    {{-- Overview Tab --}}
    <div class="tab-pane fade show active" id="kt_tab_pane_overview" role="tabpanel">
        <div class="row g-5 g-xl-8">
            {{-- Account Information Card --}}
            <div class="col-xl-6">
                <div class="card card-xl-stretch mb-xl-8">
                    <div class="card-header border-0 pt-5">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label fw-bolder fs-3 mb-1">Account Information</span>
                            <span class="text-muted mt-1 fw-bold fs-7">Customer account details</span>
                        </h3>
                    </div>
                    <div class="card-body py-3">
                        <div class="table-responsive">
                            <table class="table table-row-bordered table-row-gray-100 align-middle gs-0 gy-3">
                                <tbody>
                                    <tr>
                                        <td class="fw-bold text-muted">Customer ID</td>
                                        <td class="text-gray-900 fw-bolder">{{ $customer->id ?? 'C-12345' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-muted">Username</td>
                                        <td class="text-gray-900 fw-bolder">{{ $customer->username ?? 'johndoe' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-muted">Registration Date</td>
                                        <td class="text-gray-900 fw-bolder">{{ $customer->created_at ?? '2024-01-15' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-muted">Package</td>
                                        <td class="text-gray-900 fw-bolder">{{ $customer->package ?? 'Premium 50 Mbps' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-muted">IP Address</td>
                                        <td class="text-gray-900 fw-bolder">{{ $customer->ip_address ?? '192.168.1.100' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-muted">MAC Address</td>
                                        <td class="text-gray-900 fw-bolder">{{ $customer->mac_address ?? '00:1A:2B:3C:4D:5E' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Connection Details Card --}}
            <div class="col-xl-6">
                <div class="card card-xl-stretch mb-xl-8">
                    <div class="card-header border-0 pt-5">
                        <h3 class="card-title align-items-start flex-column">
                            <span class="card-label fw-bolder fs-3 mb-1">Connection Details</span>
                            <span class="text-muted mt-1 fw-bold fs-7">Network configuration</span>
                        </h3>
                    </div>
                    <div class="card-body py-3">
                        <div class="table-responsive">
                            <table class="table table-row-bordered table-row-gray-100 align-middle gs-0 gy-3">
                                <tbody>
                                    <tr>
                                        <td class="fw-bold text-muted">Connection Type</td>
                                        <td class="text-gray-900 fw-bolder">{{ $customer->connection_type ?? 'PPPoE' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-muted">Download Speed</td>
                                        <td class="text-gray-900 fw-bolder">{{ $customer->download_speed ?? '50 Mbps' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-muted">Upload Speed</td>
                                        <td class="text-gray-900 fw-bolder">{{ $customer->upload_speed ?? '20 Mbps' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-muted">Last Online</td>
                                        <td class="text-gray-900 fw-bolder">{{ $customer->last_online ?? '2 hours ago' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-muted">Total Data Used</td>
                                        <td class="text-gray-900 fw-bolder">{{ $customer->data_used ?? '245.5 GB' }}</td>
                                    </tr>
                                    <tr>
                                        <td class="fw-bold text-muted">Router Model</td>
                                        <td class="text-gray-900 fw-bolder">{{ $customer->router_model ?? 'Mikrotik RB750' }}</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Billing History Tab --}}
    <div class="tab-pane fade" id="kt_tab_pane_billing" role="tabpanel">
        <div class="card card-xl-stretch mb-5 mb-xl-8">
            <div class="card-header border-0 pt-5">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bolder fs-3 mb-1">Billing History</span>
                    <span class="text-muted mt-1 fw-bold fs-7">Payment records and invoices</span>
                </h3>
                <div class="card-toolbar">
                    <a href="#" class="btn btn-sm btn-light-primary">
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path opacity="0.3" d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM15 17C15 16.4 14.6 16 14 16H8C7.4 16 7 16.4 7 17C7 17.6 7.4 18 8 18H14C14.6 18 15 17.6 15 17ZM17 12C17 11.4 16.6 11 16 11H8C7.4 11 7 11.4 7 12C7 12.6 7.4 13 8 13H16C16.6 13 17 12.6 17 12ZM17 7C17 6.4 16.6 6 16 6H8C7.4 6 7 6.4 7 7C7 7.6 7.4 8 8 8H16C16.6 8 17 7.6 17 7Z" fill="currentColor"/>
                                <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="currentColor"/>
                            </svg>
                        </span>
                        Download Report
                    </a>
                </div>
            </div>
            <div class="card-body py-3">
                <div class="table-responsive">
                    <table class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                        <thead>
                            <tr class="fw-bolder text-muted">
                                <th class="min-w-150px">Invoice ID</th>
                                <th class="min-w-140px">Date</th>
                                <th class="min-w-120px">Amount</th>
                                <th class="min-w-100px">Status</th>
                                <th class="min-w-100px text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @for($i = 1; $i <= 5; $i++)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="d-flex justify-content-start flex-column">
                                            <a href="#" class="text-dark fw-bolder text-hover-primary fs-6">INV-{{ 1000 + $i }}</a>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <a href="#" class="text-dark fw-bolder text-hover-primary d-block fs-6">{{ date('F d, Y', strtotime('-'.$i.' month')) }}</a>
                                </td>
                                <td class="text-dark fw-bolder d-block fs-6">${{ 49.99 }}</td>
                                <td>
                                    <span class="badge badge-light-success">Paid</span>
                                </td>
                                <td>
                                    <div class="d-flex justify-content-end flex-shrink-0">
                                        <a href="#" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1">
                                            <span class="svg-icon svg-icon-3">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                    <path d="M15.43 8.56949L10.744 15.1395C10.6422 15.282 10.5804 15.4492 10.5651 15.6236C10.5498 15.7981 10.5815 15.9734 10.657 16.1315L13.194 21.4425C13.2737 21.6097 13.3991 21.751 13.5557 21.8499C13.7123 21.9488 13.8938 22.0014 14.079 22.0015H14.117C14.3087 21.9941 14.4941 21.9307 14.6502 21.8191C14.8062 21.7075 14.9261 21.5526 14.995 21.3735L21.933 3.33649C22.0011 3.15918 22.0164 2.96594 21.977 2.78013C21.9376 2.59432 21.8452 2.4239 21.711 2.28949C21.5767 2.15509 21.4062 2.06242 21.2204 2.02278C21.0346 1.98314 20.8414 1.99807 20.664 2.06549L2.627 9.00349C2.44784 9.07236 2.29306 9.19218 2.18146 9.34824C2.06986 9.5043 2.00647 9.68979 1.99912 9.88149C1.99178 10.0732 2.04078 10.2626 2.1402 10.4265C2.23962 10.5904 2.38571 10.7215 2.558 10.8035L7.869 13.3405C8.02708 13.4159 8.20238 13.4476 8.37683 13.4322C8.55128 13.4169 8.71853 13.3551 8.861 13.2535L15.43 8.56949Z" fill="currentColor"/>
                                                </svg>
                                            </span>
                                        </a>
                                        <a href="#" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm me-1">
                                            <span class="svg-icon svg-icon-3">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                    <path opacity="0.3" d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22ZM15 17C15 16.4 14.6 16 14 16H8C7.4 16 7 16.4 7 17C7 17.6 7.4 18 8 18H14C14.6 18 15 17.6 15 17ZM17 12C17 11.4 16.6 11 16 11H8C7.4 11 7 11.4 7 12C7 12.6 7.4 13 8 13H16C16.6 13 17 12.6 17 12ZM17 7C17 6.4 16.6 6 16 6H8C7.4 6 7 6.4 7 7C7 7.6 7.4 8 8 8H16C16.6 8 17 7.6 17 7Z" fill="currentColor"/>
                                                    <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="currentColor"/>
                                                </svg>
                                            </span>
                                        </a>
                                        <a href="#" class="btn btn-icon btn-bg-light btn-active-color-primary btn-sm">
                                            <span class="svg-icon svg-icon-3">
                                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                                    <path d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z" fill="currentColor"/>
                                                    <path opacity="0.5" d="M5 5C5 4.44772 5.44772 4 6 4H18C18.5523 4 19 4.44772 19 5V5C19 5.55228 18.5523 6 18 6H6C5.44772 6 5 5.55228 5 5V5Z" fill="currentColor"/>
                                                    <path opacity="0.5" d="M9 4C9 3.44772 9.44772 3 10 3H14C14.5523 3 15 3.44772 15 4V4H9V4Z" fill="currentColor"/>
                                                </svg>
                                            </span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Usage Statistics Tab --}}
    <div class="tab-pane fade" id="kt_tab_pane_usage" role="tabpanel">
        <div class="card card-xl-stretch mb-5 mb-xl-8">
            <div class="card-header border-0 pt-5">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bolder fs-3 mb-1">Usage Statistics</span>
                    <span class="text-muted mt-1 fw-bold fs-7">Bandwidth and data usage</span>
                </h3>
            </div>
            <div class="card-body py-3">
                <div class="notice d-flex bg-light-primary rounded border-primary border border-dashed p-6">
                    <span class="svg-icon svg-icon-2tx svg-icon-primary me-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="10" fill="currentColor"/>
                            <rect x="11" y="14" width="7" height="2" rx="1" transform="rotate(-90 11 14)" fill="currentColor"/>
                            <rect x="11" y="17" width="2" height="2" rx="1" transform="rotate(-90 11 17)" fill="currentColor"/>
                        </svg>
                    </span>
                    <div class="d-flex flex-stack flex-grow-1">
                        <div class="fw-bold">
                            <h4 class="text-gray-900 fw-bolder">Usage Monitoring</h4>
                            <div class="fs-6 text-gray-700">Real-time bandwidth monitoring and historical usage data will be displayed here with charts and graphs.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Support Tickets Tab --}}
    <div class="tab-pane fade" id="kt_tab_pane_tickets" role="tabpanel">
        <div class="card card-xl-stretch mb-5 mb-xl-8">
            <div class="card-header border-0 pt-5">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bolder fs-3 mb-1">Support Tickets</span>
                    <span class="text-muted mt-1 fw-bold fs-7">Customer support history</span>
                </h3>
                <div class="card-toolbar">
                    <a href="#" class="btn btn-sm btn-light-primary">Create Ticket</a>
                </div>
            </div>
            <div class="card-body py-3">
                <div class="table-responsive">
                    <table class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                        <thead>
                            <tr class="fw-bolder text-muted">
                                <th class="min-w-150px">Ticket ID</th>
                                <th class="min-w-140px">Subject</th>
                                <th class="min-w-120px">Date</th>
                                <th class="min-w-100px">Priority</th>
                                <th class="min-w-100px">Status</th>
                                <th class="min-w-100px text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td><a href="#" class="text-dark fw-bolder text-hover-primary fs-6">#TKT-12345</a></td>
                                <td class="text-dark fw-bolder">Connection Issue</td>
                                <td>{{ date('M d, Y') }}</td>
                                <td><span class="badge badge-light-warning">Medium</span></td>
                                <td><span class="badge badge-light-info">In Progress</span></td>
                                <td class="text-end">
                                    <a href="#" class="btn btn-sm btn-light btn-active-light-primary">View</a>
                                </td>
                            </tr>
                            <tr>
                                <td><a href="#" class="text-dark fw-bolder text-hover-primary fs-6">#TKT-12344</a></td>
                                <td class="text-dark fw-bolder">Billing Query</td>
                                <td>{{ date('M d, Y', strtotime('-3 days')) }}</td>
                                <td><span class="badge badge-light-success">Low</span></td>
                                <td><span class="badge badge-light-success">Resolved</span></td>
                                <td class="text-end">
                                    <a href="#" class="btn btn-sm btn-light btn-active-light-primary">View</a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    {{-- Settings Tab --}}
    <div class="tab-pane fade" id="kt_tab_pane_settings" role="tabpanel">
        <div class="card card-xl-stretch mb-5 mb-xl-8">
            <div class="card-header border-0 pt-5">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bolder fs-3 mb-1">Account Settings</span>
                    <span class="text-muted mt-1 fw-bold fs-7">Manage customer account settings</span>
                </h3>
            </div>
            <div class="card-body py-3">
                <div class="notice d-flex bg-light-warning rounded border-warning border border-dashed p-6">
                    <span class="svg-icon svg-icon-2tx svg-icon-warning me-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                            <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="10" fill="currentColor"/>
                            <rect x="11" y="14" width="7" height="2" rx="1" transform="rotate(-90 11 14)" fill="currentColor"/>
                            <rect x="11" y="17" width="2" height="2" rx="1" transform="rotate(-90 11 17)" fill="currentColor"/>
                        </svg>
                    </span>
                    <div class="d-flex flex-stack flex-grow-1">
                        <div class="fw-bold">
                            <h4 class="text-gray-900 fw-bolder">Settings Management</h4>
                            <div class="fs-6 text-gray-700">Account settings including password reset, package changes, and service modifications will be available here.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('page-scripts')
<script>
    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });
</script>
@endpush
