@extends('layouts.metronic')

@php
    $pageTitle = 'Manager Dashboard';
    $pageSubtitle = 'Monitor and manage operations';
@endphp

@section('page-content')
{{-- Statistics Cards --}}
<div class="row g-5 g-xl-8">
    <div class="col-xl-3">
        <div class="card card-xl-stretch mb-xl-8 bg-light-primary">
            <div class="card-body">
                <span class="svg-icon svg-icon-primary svg-icon-3x ms-n1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M16.0173 9H15.3945C14.2833 9 13.263 9.61425 12.7431 10.5963L12.154 11.7091C12.0645 11.8781 12.1072 12.0868 12.2559 12.2071L12.6402 12.5183C13.2631 13.0225 13.7556 13.6691 14.0764 14.4035L14.2321 14.7601C14.2957 14.9058 14.4396 15 14.5987 15H18.6747C19.7297 15 20.4057 13.8774 19.912 12.945L18.6686 10.5963C18.1487 9.61425 17.1285 9 16.0173 9Z" fill="currentColor"/>
                        <path d="M4.65486 14.8559C5.40389 13.1224 7.11161 12 9 12C10.8884 12 12.5961 13.1224 13.3451 14.8559L14.793 18.2067C15.3636 19.5271 14.3955 21 12.9571 21H5.04292C3.60453 21 2.63644 19.5271 3.20698 18.2067L4.65486 14.8559Z" fill="currentColor"/>
                    </svg>
                </span>
                <div class="text-primary fw-bolder fs-2 mb-2 mt-5">1,247</div>
                <div class="fw-bold text-primary">Total Customers</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3">
        <div class="card card-xl-stretch mb-xl-8 bg-light-success">
            <div class="card-body">
                <span class="svg-icon svg-icon-success svg-icon-3x ms-n1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M20 19.725V18.725C20 18.125 19.6 17.725 19 17.725H5C4.4 17.725 4 18.125 4 18.725V19.725H3C2.4 19.725 2 20.125 2 20.725V21.725H22V20.725C22 20.125 21.6 19.725 21 19.725H20Z" fill="currentColor"/>
                    </svg>
                </span>
                <div class="text-success fw-bolder fs-2 mb-2 mt-5">$62,450</div>
                <div class="fw-bold text-success">Revenue This Month</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3">
        <div class="card card-xl-stretch mb-xl-8 bg-light-warning">
            <div class="card-body">
                <span class="svg-icon svg-icon-warning svg-icon-3x ms-n1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path opacity="0.3" d="M20 15H4C2.9 15 2 14.1 2 13V7C2 6.4 2.4 6 3 6H21C21.6 6 22 6.4 22 7V13C22 14.1 21.1 15 20 15Z" fill="currentColor"/>
                    </svg>
                </span>
                <div class="text-warning fw-bolder fs-2 mb-2 mt-5">87</div>
                <div class="fw-bold text-warning">Pending Approvals</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3">
        <div class="card card-xl-stretch mb-xl-8 bg-light-info">
            <div class="card-body">
                <span class="svg-icon svg-icon-info svg-icon-3x ms-n1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path opacity="0.3" d="M20 15H4C2.9 15 2 14.1 2 13V7C2 6.4 2.4 6 3 6H21C21.6 6 22 6.4 22 7V13C22 14.1 21.1 15 20 15Z" fill="currentColor"/>
                    </svg>
                </span>
                <div class="text-info fw-bolder fs-2 mb-2 mt-5">23</div>
                <div class="fw-bold text-info">Active Operators</div>
            </div>
        </div>
    </div>
</div>

{{-- Reports and Team Performance --}}
<div class="row g-5 g-xl-8">
    <div class="col-xl-12">
        <div class="card card-xl-stretch mb-5 mb-xl-8">
            <div class="card-header border-0 pt-5">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bolder fs-3 mb-1">Team Performance</span>
                    <span class="text-muted mt-1 fw-bold fs-7">Operator performance metrics</span>
                </h3>
            </div>
            <div class="card-body py-3">
                <div class="table-responsive">
                    <table class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                        <thead>
                            <tr class="fw-bolder text-muted">
                                <th class="min-w-150px">Operator</th>
                                <th class="min-w-140px">Customers</th>
                                <th class="min-w-120px">Revenue</th>
                                <th class="min-w-100px">Tickets Resolved</th>
                                <th class="min-w-100px">Performance</th>
                            </tr>
                        </thead>
                        <tbody>
                            @for($i = 1; $i <= 8; $i++)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="d-flex justify-content-start flex-column">
                                            <span class="text-dark fw-bolder fs-6">Operator {{ $i }}</span>
                                            <span class="text-muted fw-bold text-muted d-block fs-7">operator{{ $i }}@example.com</span>
                                        </div>
                                    </div>
                                </td>
                                <td><span class="text-dark fw-bolder d-block fs-6">{{ rand(50, 150) }}</span></td>
                                <td><span class="text-dark fw-bolder d-block fs-6">${{ number_format(rand(5000, 15000), 2) }}</span></td>
                                <td><span class="text-dark fw-bolder d-block fs-6">{{ rand(10, 50) }}</span></td>
                                <td>
                                    @php
                                        $performance = rand(70, 100);
                                        $badge = $performance >= 90 ? 'success' : ($performance >= 75 ? 'warning' : 'danger');
                                    @endphp
                                    <span class="badge badge-light-{{ $badge }}">{{ $performance }}%</span>
                                </td>
                            </tr>
                            @endfor
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
