@extends('layouts.admin_master')

@section('content')
<main>
    <div class="container-fluid mb-3 ">

        {{-- Welcome --}}
        <h1 class=" mb-4 mt-3">Welcome {{ Auth::user()->name }}</h1>

        {{-- Summary Cards --}}
        @include('admin.dashboard.summary_cards_row1')
        @include('admin.dashboard.summary_cards_row2')

        {{-- Second row: Monthly Purchases Chart + Low Stock --}}
        <div class="row mt-3">
            <div class="col-lg-7 col-md-12 mb-4">
                @include('admin.dashboard.low_stock_products')
                @include('admin.dashboard.purchase_sales_summary')
            </div>
            <div class="col-lg-5 col-md-12 mb-4">
                @include('admin.dashboard.system_user')
                @include('admin.dashboard.monthly_purchases_chart')
                @include('admin.dashboard.monthly_sales_chart')
            </div>
        </div>

    </div>
</main>
@endsection
