@extends('layouts.metronic')

@php
    $pageTitle = 'Card Distributor Dashboard';
    $pageSubtitle = 'Manage voucher cards and distribution';
@endphp

@section('page-content')
{{-- Statistics Cards --}}
<div class="row g-5 g-xl-8">
    <div class="col-xl-3">
        <div class="card card-xl-stretch mb-xl-8">
            <div class="card-body">
                <span class="svg-icon svg-icon-primary svg-icon-3x ms-n1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path opacity="0.3" d="M21 19H3C2.4 19 2 18.6 2 18V6C2 5.4 2.4 5 3 5H21C21.6 5 22 5.4 22 6V18C22 18.6 21.6 19 21 19Z" fill="currentColor"/>
                    </svg>
                </span>
                <div class="text-gray-900 fw-bolder fs-2 mb-2 mt-5">5,240</div>
                <div class="fw-bold text-gray-400">Total Cards</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3">
        <div class="card card-xl-stretch mb-xl-8">
            <div class="card-body">
                <span class="svg-icon svg-icon-success svg-icon-3x ms-n1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M20.5543 4.37824L12.1798 2.02473C12.0626 1.99176 11.9376 1.99176 11.8203 2.02473L3.44572 4.37824C3.18118 4.45258 3 4.6807 3 4.93945V13.569C3 14.6914 3.48509 15.8404 4.4417 16.984C5.17231 17.8575 6.18314 18.7345 7.446 19.5909C9.56752 21.0295 11.6566 21.912 11.7445 21.9488C11.8258 21.9829 11.9129 22 12.0001 22C12.0872 22 12.1744 21.983 12.2557 21.9488C12.3435 21.912 14.4326 21.0295 16.5541 19.5909C17.8169 18.7345 18.8277 17.8575 19.5584 16.984C20.515 15.8404 21 14.6914 21 13.569V4.93945C21 4.6807 20.8189 4.45258 20.5543 4.37824Z" fill="currentColor"/>
                    </svg>
                </span>
                <div class="text-gray-900 fw-bolder fs-2 mb-2 mt-5">3,842</div>
                <div class="fw-bold text-gray-400">Active Cards</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3">
        <div class="card card-xl-stretch mb-xl-8">
            <div class="card-body">
                <span class="svg-icon svg-icon-warning svg-icon-3x ms-n1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M20 8H16C15.4 8 15 8.4 15 9V16H10V17C10 17.6 10.4 18 11 18H16C16.6 18 17 17.6 17 17V10H20C20.6 10 21 9.6 21 9C21 8.4 20.6 8 20 8Z" fill="currentColor"/>
                    </svg>
                </span>
                <div class="text-gray-900 fw-bolder fs-2 mb-2 mt-5">892</div>
                <div class="fw-bold text-gray-400">Sold Today</div>
            </div>
        </div>
    </div>
    <div class="col-xl-3">
        <div class="card card-xl-stretch mb-xl-8">
            <div class="card-body">
                <span class="svg-icon svg-icon-danger svg-icon-3x ms-n1">
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none">
                        <path d="M20 19.725V18.725C20 18.125 19.6 17.725 19 17.725H5C4.4 17.725 4 18.125 4 18.725V19.725H3C2.4 19.725 2 20.125 2 20.725V21.725H22V20.725C22 20.125 21.6 19.725 21 19.725H20Z" fill="currentColor"/>
                    </svg>
                </span>
                <div class="text-gray-900 fw-bolder fs-2 mb-2 mt-5">$18,245</div>
                <div class="fw-bold text-gray-400">Revenue Today</div>
            </div>
        </div>
    </div>
</div>

{{-- Recent Card Sales --}}
<div class="row g-5 g-xl-8">
    <div class="col-xl-12">
        <div class="card card-xl-stretch mb-5 mb-xl-8">
            <div class="card-header border-0 pt-5">
                <h3 class="card-title align-items-start flex-column">
                    <span class="card-label fw-bolder fs-3 mb-1">Recent Card Sales</span>
                    <span class="text-muted mt-1 fw-bold fs-7">Latest voucher card transactions</span>
                </h3>
                <div class="card-toolbar">
                    <a href="#" class="btn btn-sm btn-light-primary">Generate Cards</a>
                </div>
            </div>
            <div class="card-body py-3">
                <div class="table-responsive">
                    <table class="table table-row-dashed table-row-gray-300 align-middle gs-0 gy-4">
                        <thead>
                            <tr class="fw-bolder text-muted">
                                <th class="min-w-150px">Card Number</th>
                                <th class="min-w-140px">Package</th>
                                <th class="min-w-120px">Amount</th>
                                <th class="min-w-100px">Status</th>
                                <th class="min-w-100px">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @for($i = 1; $i <= 10; $i++)
                            <tr>
                                <td><span class="text-dark fw-bolder fs-6">CARD-{{ str_pad($i, 6, '0', STR_PAD_LEFT) }}</span></td>
                                <td><span class="text-dark fw-bolder">{{ ['1 Day', '7 Days', '30 Days', '90 Days'][$i % 4] }}</span></td>
                                <td><span class="text-dark fw-bolder">${{ [5, 15, 40, 100][$i % 4] }}.00</span></td>
                                <td><span class="badge badge-light-{{ $i % 3 == 0 ? 'success' : 'info' }}">{{ $i % 3 == 0 ? 'Used' : 'Available' }}</span></td>
                                <td><span class="text-muted fw-bold">{{ date('M d, Y', strtotime('-'.$i.' hours')) }}</span></td>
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
