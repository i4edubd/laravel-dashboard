@extends('layouts.metronic')

@php
    $pageTitle = 'My Account';
    $pageSubtitle = 'Hotspot User Portal';
@endphp

@section('page-content')
{{-- Account Overview Card --}}
<div class="row g-5 g-xl-8 mb-5">
    <div class="col-xl-12">
        <div class="card">
            <div class="card-body p-9">
                <div class="d-flex flex-wrap align-items-center mb-7">
                    <div class="symbol symbol-100px symbol-circle me-5">
                        <img src="{{ asset('media/avatars/blank.png') }}" alt="User Avatar" />
                        <div class="bg-success position-absolute rounded-circle translate-middle start-100 top-100 border border-4 border-white h-20px w-20px ms-n3 mt-n3"></div>
                    </div>
                    <div class="flex-grow-1">
                        <div class="d-flex align-items-center justify-content-between flex-wrap mb-2">
                            <div>
                                <a href="#" class="text-gray-900 text-hover-primary fs-2 fw-bolder me-1">{{ Auth::user()->name ?? 'John Doe' }}</a>
                                <span class="badge badge-light-success">Online</span>
                            </div>
                        </div>
                        <div class="d-flex flex-wrap fw-bold fs-6 mb-4 pe-2">
                            <span class="d-flex align-items-center text-gray-400 text-hover-primary me-5 mb-2">
                                <span class="svg-icon svg-icon-4 me-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path opacity="0.3" d="M21 19H3C2.4 19 2 18.6 2 18V6C2 5.4 2.4 5 3 5H21C21.6 5 22 5.4 22 6V18C22 18.6 21.6 19 21 19Z" fill="currentColor"/>
                                        <path d="M21 5H2.99999C2.69999 5 2.49999 5.10005 2.29999 5.30005L11.2 13.3C11.7 13.7 12.4 13.7 12.8 13.3L21.7 5.30005C21.5 5.10005 21.3 5 21 5Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                {{ Auth::user()->email ?? 'user@example.com' }}
                            </span>
                            <span class="d-flex align-items-center text-gray-400 text-hover-primary mb-2">
                                <span class="svg-icon svg-icon-4 me-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                        <path d="M5 9C5 8.44772 5.44772 8 6 8H18C18.5523 8 19 8.44772 19 9V18C19 19.6569 17.6569 21 16 21H8C6.34315 21 5 19.6569 5 18V9Z" fill="currentColor"/>
                                    </svg>
                                </span>
                                Username: hotspot_user123
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Usage Statistics --}}
<div class="row g-5 g-xl-8">
    <div class="col-xl-3">
        <div class="card card-xl-stretch mb-xl-8 bg-light-primary">
            <div class="card-body">
                <span class="svg-icon svg-icon-primary svg-icon-3x ms-n1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <rect opacity="0.3" x="2" y="2" width="20" height="20" rx="10" fill="currentColor"/>
                        <path d="M11.276 13.654C11.276 13.2713 11.3367 12.9447 11.458 12.674C11.5887 12.394 11.738 12.1653 11.906 11.988C12.0833 11.8107 12.3167 11.61 12.606 11.386C12.942 11.1247 13.1893 10.896 13.348 10.7C13.5067 10.4947 13.586 10.2427 13.586 9.944C13.586 9.636 13.4833 9.356 13.278 9.104C13.082 8.84267 12.69 8.712 12.102 8.712C11.486 8.712 11.066 8.866 10.842 9.174C10.6273 9.482 10.52 9.82267 10.52 10.196L7.062 10.196C7.062 9.56133 7.19733 8.98267 7.468 8.46C7.73867 7.92667 8.16867 7.5 8.758 7.18C9.35667 6.86 10.1127 6.7 11.026 6.7C12.494 6.7 13.576 7.03267 14.272 7.698C14.9773 8.35333 15.33 9.15733 15.33 10.11C15.33 10.7167 15.2273 11.1793 15.022 11.498C14.8167 11.8073 14.3913 12.2513 13.746 12.83C13.5367 13.0113 13.3273 13.2273 13.118 13.478C12.9087 13.7193 12.804 14.0333 12.804 14.42L11.276 14.42L11.276 13.654ZM11.192 17.932C10.804 17.932 10.4813 17.8153 10.224 17.582C9.976 17.3487 9.852 17.0527 9.852 16.694C9.852 16.3447 9.976 16.0487 10.224 15.806C10.4813 15.5633 10.804 15.442 11.192 15.442C11.5893 15.442 11.912 15.5633 12.16 15.806C12.4173 16.0487 12.546 16.3447 12.546 16.694C12.546 17.0527 12.4173 17.3487 12.16 17.582C11.912 17.8153 11.5893 17.932 11.192 17.932Z" fill="currentColor"/>
                    </svg>
                </span>
                <div class="text-primary fw-bolder fs-2 mb-2 mt-5">245.5 GB</div>
                <div class="fw-bold text-primary">Data Used</div>
                <div class="text-muted fw-bold fs-7">Out of 500 GB</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3">
        <div class="card card-xl-stretch mb-xl-8 bg-light-success">
            <div class="card-body">
                <span class="svg-icon svg-icon-success svg-icon-3x ms-n1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path opacity="0.3" d="M22 12C22 17.5 17.5 22 12 22C6.5 22 2 17.5 2 12C2 6.5 6.5 2 12 2C17.5 2 22 6.5 22 12ZM12 7C10.3 7 9 8.3 9 10C9 11.7 10.3 13 12 13C13.7 13 15 11.7 15 10C15 8.3 13.7 7 12 7Z" fill="currentColor"/>
                        <path d="M12 22C14.6 22 17 21 18.7 19.4C17.9 16.9 15.2 15 12 15C8.8 15 6.09999 16.9 5.29999 19.4C6.99999 21 9.4 22 12 22Z" fill="currentColor"/>
                    </svg>
                </span>
                <div class="text-success fw-bolder fs-2 mb-2 mt-5">18 Days</div>
                <div class="fw-bold text-success">Time Remaining</div>
                <div class="text-muted fw-bold fs-7">Until Next Billing</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3">
        <div class="card card-xl-stretch mb-xl-8 bg-light-warning">
            <div class="card-body">
                <span class="svg-icon svg-icon-warning svg-icon-3x ms-n1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <rect opacity="0.3" x="13" y="6" width="13" height="2" rx="1" transform="rotate(90 13 6)" fill="currentColor"/>
                        <path d="M12.5657 8.56569L16.75 12.75C17.1642 13.1642 17.8358 13.1642 18.25 12.75C18.6642 12.3358 18.6642 11.6642 18.25 11.25L12.7071 5.70711C12.3166 5.31658 11.6834 5.31658 11.2929 5.70711L5.75 11.25C5.33579 11.6642 5.33579 12.3358 5.75 12.75C6.16421 13.1642 6.83579 13.1642 7.25 12.75L11.4343 8.56569C11.7467 8.25327 12.2533 8.25327 12.5657 8.56569Z" fill="currentColor"/>
                    </svg>
                </span>
                <div class="text-warning fw-bolder fs-2 mb-2 mt-5">50 Mbps</div>
                <div class="fw-bold text-warning">Current Speed</div>
                <div class="text-muted fw-bold fs-7">Download</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3">
        <div class="card card-xl-stretch mb-xl-8 bg-light-info">
            <div class="card-body">
                <span class="svg-icon svg-icon-info svg-icon-3x ms-n1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path opacity="0.3" d="M21.25 18.525L13.05 21.825C12.35 22.125 11.65 22.125 10.95 21.825L2.75 18.525C1.75 18.125 1.75 16.725 2.75 16.325L4.04999 15.825L10.25 18.325C10.85 18.525 11.45 18.625 12.05 18.625C12.65 18.625 13.25 18.525 13.85 18.325L20.05 15.825L21.35 16.325C22.35 16.725 22.35 18.125 21.25 18.525ZM13.05 16.425L21.25 13.125C22.25 12.725 22.25 11.325 21.25 10.925L13.05 7.62502C12.35 7.32502 11.65 7.32502 10.95 7.62502L2.75 10.925C1.75 11.325 1.75 12.725 2.75 13.125L10.95 16.425C11.65 16.725 12.45 16.725 13.05 16.425Z" fill="currentColor"/>
                        <path d="M11.05 11.025L2.84998 7.725C1.84998 7.325 1.84998 5.925 2.84998 5.525L11.05 2.225C11.75 1.925 12.45 1.925 13.15 2.225L21.35 5.525C22.35 5.925 22.35 7.325 21.35 7.725L13.05 11.025C12.45 11.325 11.65 11.325 11.05 11.025Z" fill="currentColor"/>
                    </svg>
                </span>
                <div class="text-info fw-bolder fs-2 mb-2 mt-5">$49.99</div>
                <div class="fw-bold text-info">Monthly Bill</div>
                <div class="text-muted fw-bold fs-7">Premium Package</div>
            </div>
        </div>
    </div>
</div>

{{-- Usage Graph and Quick Links --}}
<div class="row g-5 g-xl-8">
    <div class="col-xl-8">
        <div class="card card-xl-stretch mb-5 mb-xl-8">
            <div class="card-header border-0 pt-5">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bolder fs-3 mb-1">Daily Usage</span>
                    <span class="text-muted mt-1 fw-bold fs-7">Last 7 days bandwidth usage</span>
                </h3>
            </div>
            <div class="card-body">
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
                            <h4 class="text-gray-900 fw-bolder">Usage Chart</h4>
                            <div class="fs-6 text-gray-700">Your daily bandwidth usage chart will be displayed here showing upload and download statistics.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4">
        <div class="card card-xl-stretch mb-5 mb-xl-8">
            <div class="card-header border-0 pt-5">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bolder fs-3 mb-1">Quick Links</span>
                    <span class="text-muted mt-1 fw-bold fs-7">Useful actions</span>
                </h3>
            </div>
            <div class="card-body py-3">
                <div class="d-flex flex-column gap-3">
                    <a href="#" class="btn btn-light-primary">
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path opacity="0.3" d="M19 22H5C4.4 22 4 21.6 4 21V3C4 2.4 4.4 2 5 2H14L20 8V21C20 21.6 19.6 22 19 22Z" fill="currentColor"/>
                                <path d="M15 8H20L14 2V7C14 7.6 14.4 8 15 8Z" fill="currentColor"/>
                            </svg>
                        </span>
                        View Invoices
                    </a>
                    <a href="#" class="btn btn-light-success">
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M20 19.725V18.725C20 18.125 19.6 17.725 19 17.725H5C4.4 17.725 4 18.125 4 18.725V19.725H3C2.4 19.725 2 20.125 2 20.725V21.725H22V20.725C22 20.125 21.6 19.725 21 19.725H20Z" fill="currentColor"/>
                            </svg>
                        </span>
                        Make Payment
                    </a>
                    <a href="#" class="btn btn-light-warning">
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path opacity="0.3" d="M20 15H4C2.9 15 2 14.1 2 13V7C2 6.4 2.4 6 3 6H21C21.6 6 22 6.4 22 7V13C22 14.1 21.1 15 20 15Z" fill="currentColor"/>
                            </svg>
                        </span>
                        Upgrade Package
                    </a>
                    <a href="#" class="btn btn-light-info">
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path opacity="0.3" d="M20 15H4C2.9 15 2 14.1 2 13V7C2 6.4 2.4 6 3 6H21C21.6 6 22 6.4 22 7V13C22 14.1 21.1 15 20 15Z" fill="currentColor"/>
                            </svg>
                        </span>
                        Support Center
                    </a>
                    <a href="#" class="btn btn-light-danger">
                        <span class="svg-icon svg-icon-2">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                                <path d="M11.2929 2.70711C11.6834 2.31658 12.3166 2.31658 12.7071 2.70711L15.2929 5.29289C15.6834 5.68342 15.6834 6.31658 15.2929 6.70711L12.7071 9.29289C12.3166 9.68342 11.6834 9.68342 11.2929 9.29289L8.70711 6.70711C8.31658 6.31658 8.31658 5.68342 8.70711 5.29289L11.2929 2.70711Z" fill="currentColor"/>
                            </svg>
                        </span>
                        Report Issue
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Package Information --}}
<div class="row g-5 g-xl-8">
    <div class="col-xl-12">
        <div class="card card-xl-stretch mb-xl-8">
            <div class="card-header border-0 pt-5">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bolder fs-3 mb-1">Package Information</span>
                    <span class="text-muted mt-1 fw-bold fs-7">Current subscription details</span>
                </h3>
            </div>
            <div class="card-body py-3">
                <div class="table-responsive">
                    <table class="table table-row-bordered table-row-gray-100 align-middle gs-0 gy-3">
                        <tbody>
                            <tr>
                                <td class="fw-bold text-muted" style="width: 200px;">Package Name</td>
                                <td class="text-gray-900 fw-bolder">Premium 50 Mbps</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Download Speed</td>
                                <td class="text-gray-900 fw-bolder">50 Mbps</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Upload Speed</td>
                                <td class="text-gray-900 fw-bolder">20 Mbps</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Data Limit</td>
                                <td class="text-gray-900 fw-bolder">500 GB / Month</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Connection Type</td>
                                <td class="text-gray-900 fw-bolder">Hotspot</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Subscription Start</td>
                                <td class="text-gray-900 fw-bolder">{{ date('F d, Y', strtotime('-12 days')) }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Next Billing Date</td>
                                <td class="text-gray-900 fw-bolder">{{ date('F d, Y', strtotime('+18 days')) }}</td>
                            </tr>
                            <tr>
                                <td class="fw-bold text-muted">Monthly Fee</td>
                                <td class="text-gray-900 fw-bolder">$49.99</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
