@extends('layouts.admin_master')

@section('content')
<main>
    <div class="container-fluid mb-3">
        <h1 class="mt-2 mb-3">Welcome {{ Auth::user()->name }}</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item active">Dashboard</li>
        </ol>

        {{-- Summary Cards --}}
        @include('admin.dashboard.summary_cards_row1')
        @include('admin.dashboard.summary_cards_row2')

        {{-- Low Stock & Purchase/Sales Summary --}}
        <div class="row mt-4">
            <div class="col-lg-8">
                 @include('admin.dashboard.low_stock_products')
            </div>
             <div class="col-lg-4">
               @include('admin.dashboard.purchase_sales_summary')
            </div>
        </div>
    </div>
</main>
@endsection
