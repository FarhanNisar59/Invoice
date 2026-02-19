<head>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/css/bootstrap.min.css">
    <script src="https://code.jquery.com/jquery-3.3.1.slim.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.3.1/js/bootstrap.min.js"></script>
</head>
@extends('admin.layout.master')

@section('title')
Dashboard
@endsection

@section('content')
<main id="main" class="main">

    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/dashboard">Dashboard</a></li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">
        <div class="row">
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card info-card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Invoices</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-primary text-white">
                                <i class="bi bi-file-earmark-text"></i>
                            </div>
                            <div class="ps-3">
                                <h6>{{ $invoiceCount }}</h6>
                                <span class="text-muted small">Total Invoices</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card info-card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Items</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-success text-white">
                                <i class="bi bi-basket"></i>
                            </div>
                            <div class="ps-3">
                                <h6>{{ $itemCount }}</h6>
                                <span class="text-muted small">Total Items</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card info-card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Expenses</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-danger text-white">
                                <i class="bi bi-cash-stack"></i>
                            </div>
                            <div class="ps-3">
                                <h6>{{ $expenseCount }}</h6>
                                <span class="text-muted small">Total Expenses</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card info-card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Mileage</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-warning text-white">
                                <i class="bi bi-car-front"></i>
                            </div>
                            <div class="ps-3">
                                <h6>{{ $mileageCount }}</h6>
                                <span class="text-muted small">Total Mileages</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card info-card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">Time Entries</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-info text-white">
                                <i class="bi bi-clock"></i>
                            </div>
                            <div class="ps-3">
                                <h6>{{ $timeCount }}</h6>
                                <span class="text-muted small">Total Time Records</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </section>
</main>
@endsection

