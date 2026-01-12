@extends('layouts.metronic')

@php
    $pageTitle = 'Edit Customer';
    $pageSubtitle = 'Update customer information';
@endphp

@section('page-content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title">Customer Information</h3>
    </div>
    <form action="{{ route('customers.update', $customer->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="card-body">
            <div class="row mb-6">
                <label class="col-lg-3 col-form-label required fw-bold fs-6">Full Name</label>
                <div class="col-lg-9">
                    <input type="text" name="name" class="form-control form-control-solid" value="{{ $customer->name ?? '' }}" required />
                </div>
            </div>
            <div class="row mb-6">
                <label class="col-lg-3 col-form-label required fw-bold fs-6">Email</label>
                <div class="col-lg-9">
                    <input type="email" name="email" class="form-control form-control-solid" value="{{ $customer->email ?? '' }}" required />
                </div>
            </div>
            <div class="row mb-6">
                <label class="col-lg-3 col-form-label fw-bold fs-6">Status</label>
                <div class="col-lg-9">
                    <select name="status" class="form-select form-select-solid">
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                        <option value="suspended">Suspended</option>
                    </select>
                </div>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-end py-6 px-9">
            <a href="{{ route('customers.show', $customer->id) }}" class="btn btn-light btn-active-light-primary me-2">Cancel</a>
            <button type="submit" class="btn btn-primary">Update Customer</button>
        </div>
    </form>
</div>
@endsection
