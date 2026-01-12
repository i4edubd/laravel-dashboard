{{--
    ISP Billing Application - Metronic Layout
    This layout replaces AdminLTE and uses Metronic theme components
--}}
@extends('layout.demo1.master')

@section('content')
    <div class="content d-flex flex-column flex-column-fluid" id="kt_content">
        {{-- Page Title --}}
        @if(isset($pageTitle))
        <div class="toolbar" id="kt_toolbar">
            <div id="kt_toolbar_container" class="container-fluid d-flex flex-stack">
                <div class="page-title d-flex align-items-center flex-wrap me-3 mb-5 mb-lg-0">
                    <h1 class="d-flex align-items-center text-dark fw-bolder fs-3 my-1">
                        {{ $pageTitle }}
                        @if(isset($pageSubtitle))
                        <span class="h-20px border-gray-200 border-start ms-3 mx-2"></span>
                        <small class="text-muted fs-7 fw-bold my-1 ms-1">{{ $pageSubtitle }}</small>
                        @endif
                    </h1>
                </div>
                @if(isset($pageActions))
                <div class="d-flex align-items-center gap-2 gap-lg-3">
                    {!! $pageActions !!}
                </div>
                @endif
            </div>
        </div>
        @endif

        {{-- Main Content --}}
        <div class="post d-flex flex-column-fluid" id="kt_post">
            <div id="kt_content_container" class="container-xxl">
                {{-- Display Flash Messages --}}
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <div class="alert-text">{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <div class="alert-text">{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <div class="alert-text">
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                {{-- Page Content --}}
                @yield('page-content')
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    {{-- Page specific scripts can be added here --}}
    @stack('page-scripts')
@endpush
