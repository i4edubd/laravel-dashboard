@extends('layouts.metronic')

@php
    $pageTitle = 'Add New Customer';
    $pageSubtitle = 'Create a new ISP customer account';
@endphp

@section('page-content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Customer Information</h3>
    </div>
    <form action="{{ route('customers.store') }}" method="POST">
        @csrf
        <div class="card-body">
            <div class="row mb-6">
                <label class="col-lg-3 col-form-label required fw-bold fs-6">Full Name</label>
                <div class="col-lg-9">
                    <input type="text" name="name" class="form-control form-control-solid" placeholder="Enter customer name" required />
                </div>
            </div>
            <div class="row mb-6">
                <label class="col-lg-3 col-form-label required fw-bold fs-6">Email</label>
                <div class="col-lg-9">
                    <input type="email" name="email" class="form-control form-control-solid" placeholder="customer@example.com" required />
                </div>
            </div>
            <div class="row mb-6">
                <label class="col-lg-3 col-form-label required fw-bold fs-6">Phone</label>
                <div class="col-lg-9">
                    <input type="tel" name="phone" class="form-control form-control-solid" placeholder="+1 234 567 8900" required />
                </div>
            </div>
            <div class="row mb-6">
                <label class="col-lg-3 col-form-label fw-bold fs-6">Address</label>
                <div class="col-lg-9">
                    <textarea name="address" class="form-control form-control-solid" rows="3" placeholder="Enter full address"></textarea>
                </div>
            </div>
            <div class="row mb-6">
                <label class="col-lg-3 col-form-label required fw-bold fs-6">Connection Type</label>
                <div class="col-lg-9">
                    <select name="connection_type" class="form-select form-select-solid" required>
                        <option value="">Select connection type</option>
                        <option value="pppoe">PPPoE</option>
                        <option value="hotspot">Hotspot</option>
                        <option value="static">Static IP</option>
                    </select>
                </div>
            </div>
            <div class="row mb-6">
                <label class="col-lg-3 col-form-label required fw-bold fs-6">Package</label>
                <div class="col-lg-9">
                    <select name="package" class="form-select form-select-solid" required>
                        <option value="">Select package</option>
                        <option value="basic">Basic 10 Mbps - $19.99/month</option>
                        <option value="standard">Standard 30 Mbps - $34.99/month</option>
                        <option value="premium">Premium 50 Mbps - $49.99/month</option>
                        <option value="ultra">Ultra 100 Mbps - $79.99/month</option>
                    </select>
                </div>
            </div>
            <div class="row mb-6">
                <label class="col-lg-3 col-form-label required fw-bold fs-6">Username</label>
                <div class="col-lg-9">
                    <input type="text" name="username" class="form-control form-control-solid" placeholder="Enter username" required />
                </div>
            </div>
            <div class="row mb-6">
                <label class="col-lg-3 col-form-label required fw-bold fs-6">Password</label>
                <div class="col-lg-9">
                    <input type="password" name="password" class="form-control form-control-solid" placeholder="Enter password" required />
                </div>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-end py-6 px-9">
            <a href="{{ route('customers.index') }}" class="btn btn-light btn-active-light-primary me-2">Cancel</a>
            <button type="submit" class="btn btn-primary">Create Customer</button>
        </div>
    </form>
</div>
@endsection
