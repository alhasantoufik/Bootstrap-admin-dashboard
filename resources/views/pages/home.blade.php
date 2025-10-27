@extends('layouts.master')
@section('content')

    <style>
        .pc-container {
            background: rgba(255, 255, 255, 0.05);
            backdrop-filter: blur(2px);
            -webkit-backdrop-filter: blur(2px);
            border-radius: 20px;
            /* rounded corners */
            border: 1px solid rgba(255, 255, 255, 0.15);
            padding: 20px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
            color: #ffffff !important;
        }

        .text-muted {
            color: rgba(255, 255, 255, 0.7) !important;
        }

        .pc-content {
            background: transparent;
        }

        .card {
            background: rgba(255, 255, 255, 0.059) !important;
            backdrop-filter: blur(80px) !important;
            -webkit-backdrop-filter: blur(8px) !important;
            border: 1px solid rgba(255, 255, 255, 0.174) !important;
            border-radius: 15px !important;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.489) !important;
            color: #ffffff !important;
        }
    </style>


    <div class="pc-container">
        <div class="pc-content">
            <!-- [ Main Content ] start -->
            <div class="row">
                <!-- [ sample-page ] start -->
                <div class="col-xl-12 col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="text-white"><i class="pc-arrow"></i>Overview</h4>
                        </div>
                    </div>
                </div>
                <div class="col-xl-12 col-md-12">
                    <div class="card">
                        <div class="container py-5">
                            <!-- Time Toggle + Date -->
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <h3 class="fw-bold mb-4 text-white">ABC-ERP Overview</h3>
                                <div class="btn-group">
                                    <button class="btn btn-outline-secondary btn-sm">Day</button>
                                    <button class="btn btn-outline-secondary btn-sm">Week</button>
                                    <button class="btn btn-info btn-sm text-white">Month</button>
                                    <button class="btn btn-outline-secondary btn-sm">Year</button>
                                </div>
                                <div class="text-muted small">July 20, 2025</div>
                            </div>
                            <!-- Dashboard Cards -->
                            <div class="row g-3 text-white">
                                <div class="col-md-3 col-sm-6">
                                    <div class="card  text-center p-3">
                                        <h6 class="d-flex align-items-center justify-content-center gap-2 text-white">
                                            <i class="bi bi-bag"></i> Pouch (Used)
                                        </h6>
                                        <h4 class="text-white">360</h4>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="card  text-center p-3">
                                        <h6 class="d-flex align-items-center justify-content-center gap-2 text-white">
                                            <i class="bi bi-box-seam"></i> Carton (Used)
                                        </h6>
                                        <h4 class="text-white">360</h4>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="card  text-center p-3">
                                        <h6 class="d-flex align-items-center justify-content-center gap-2 text-white">
                                            <i class="bi bi-archive"></i> Finish Product Stock
                                        </h6>
                                        <h4 class="text-white">360</h4>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="card bg-secondary text-center p-3">
                                        <h6 class="d-flex align-items-center justify-content-center gap-2 text-white">
                                            <i class="bi bi-droplet"></i> Sample Out
                                        </h6>
                                        <h4 class="text-white">360</h4>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="card bg-secondary text-center p-3">
                                        <h6 class="d-flex align-items-center justify-content-center gap-2 text-white">
                                            <i class="bi bi-exclamation-triangle"></i> Quarantine Stock
                                        </h6>
                                        <h4 class="text-white">360</h4>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="card bg-secondary text-center p-3">
                                        <h6 class="d-flex align-items-center justify-content-center gap-2 text-white">
                                            <i class="bi bi-patch-check"></i> Talcum Powder
                                        </h6>
                                        <h4 class="text-white">360</h4>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="card bg-secondary text-center p-3">
                                        <h6 class="d-flex align-items-center justify-content-center gap-2 text-white">
                                            <i class="bi bi-basket"></i> Bottle
                                        </h6>
                                        <h4 class="text-white">360</h4>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="card bg-secondary text-center p-3">
                                        <h6 class="d-flex align-items-center justify-content-center gap-2 text-white">
                                            <i class="bi bi-bezier"></i> YMB
                                        </h6>
                                        <h4 class="text-white">360</h4>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="card bg-secondary text-center p-3">
                                        <h6 class="d-flex align-items-center justify-content-center gap-2 text-white">
                                            <i class="bi bi-diagram-3"></i> PDA
                                        </h6>
                                        <h4 class="text-white">360</h4>
                                    </div>
                                </div>
                                <div class="col-md-3 col-sm-6">
                                    <div class="card bg-secondary text-center p-3">
                                        <h6 class="d-flex align-items-center justify-content-center gap-2 text-white">
                                            <i class="bi bi-disc"></i> Petri Dish
                                        </h6>
                                        <h4 class="text-white">360</h4>
                                    </div>
                                </div>
                            </div>

                            <!-- Monthly Production Chart -->
                            <div class="card bg-secondary col-md-5 col-sm-8 text-white">
                                <div class="d-flex align-items-end justify-content-between" style="height:150px;">
                                    <div class="bar bg-light" style="height:80px; width:10px;"></div>
                                    <div class="bar bg-light" style="height:120px; width:10px;"></div>
                                    <div class="bar bg-light" style="height:100px; width:10px;"></div>
                                    <div class="bar bg-light" style="height:150px; width:10px;"></div>
                                    <div class="bar bg-light" style="height:90px; width:10px;"></div>
                                    <div class="bar bg-light" style="height:110px; width:10px;"></div>
                                    <div class="bar bg-light" style="height:100px; width:10px;"></div>
                                </div>
                                <div class="d-flex justify-content-between mt-2 text-light small">
                                    <span>Jan</span><span>Feb</span><span>Mar</span><span>Apr</span><span>May</span><span>Jun</span><span>Jul</span>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- [ sample-page ] end -->
            </div>
            <!-- [ Main Content ] end -->
        </div>
    </div>
@endsection