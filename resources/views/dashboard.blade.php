@extends('layouts.admin_master')

@section('content')
<main>
    <div class="container-fluid mb-3 ">

        {{-- Welcome --}}
        <h1 class="mb-4 mt-3">Welcome {{ Auth::user()->name }}</h1>

        {{-- Summary Cards --}}
        @include('admin.dashboard.summary_cards_row1')
        @include('admin.dashboard.summary_cards_row2')

        {{-- Second row: Main Content --}}
        <div class="row mt-3">

            {{-- Left Column --}}
            <div class="col-lg-7 col-md-12 mb-4">

                {{-- Low Stock Products --}}
                @include('admin.dashboard.low_stock_products')

                {{-- Purchase & Sales Summary --}}
                @include('admin.dashboard.purchase_sales_summary')

                {{-- Row for Pie Charts side by side --}}
                <div class="row mt-4">
                    {{-- Category Pie Chart --}}
                    <div class="col-md-6">
                        @include('admin.dashboard.category_chart')
                    </div>

                    {{-- Brand Pie Chart --}}
                    <div class="col-md-6">
                        @include('admin.dashboard.brand_chart')
                    </div>
                </div>


            </div>

            {{-- Right Column --}}
            <div class="col-lg-5 col-md-12 mb-4">
                @include('admin.dashboard.system_user')
                @include('admin.dashboard.monthly_purchases_chart')
                @include('admin.dashboard.monthly_sales_chart')
                @include('admin.dashboard.supplier_chart')
            </div>

        </div>

    </div>
</main>
@endsection
