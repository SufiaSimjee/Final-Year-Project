@extends('layouts.admin_master')

@section('content')
<main>
    <div class="container-fluid mb-3">
        <h1 class="mt-3 mb-4">Welcome {{ Auth::user()->name }}</h1>
      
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
