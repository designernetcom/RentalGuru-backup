@extends('frontend.layouts.master')
@section('title')
{{$settings->site_name}} || e-Commerce 
@endsection

@section('content')

    <!--============================
        BANNER PART 2 START
    ==============================-->
    @include('frontend.home.sections.banner-slider')
    <!--============================
        BANNER PART 2 END
    ==============================-->


    <!--============================
        FLASH SELL START
    ==============================-->
    @include('frontend.home.sections.flash-sale')
    <!--============================
        FLASH SELL END
    ==============================-->


    <!--============================
       MONTHLY TOP PRODUCT START
    ==============================-->
    {{-- @include('frontend.home.sections.top-category-product') --}}
    <!--============================
       MONTHLY TOP PRODUCT END
    ==============================-->
    {{-- @include('frontend.home.sections.rent_product')
    @include('frontend.home.sections.buy_product') --}}
    
    

    <!--============================
        BRAND SLIDER START
    ==============================-->
    {{-- @include('frontend.home.sections.brand-slider') --}}
    <!--============================
        BRAND SLIDER END
    ==============================-->

    @include('frontend.home.sections.new_arrival')
    <!--============================
        SINGLE BANNER START
    ==============================-->
    @include('frontend.home.sections.single-banner')
    <!--============================
        SINGLE BANNER END
    ==============================-->
      <!-- @include('frontend.home.sections.banner-static') -->

    <!--============================
        HOT DEALS START
    ==============================-->
    {{-- @include('frontend.home.sections.hot-deals') --}}
    
    <!--============================
        HOT DEALS END
    ==============================-->


    <!--============================
        ELECTRONIC PART START
    ==============================-->
    {{-- @include('frontend.home.sections.category-product-slider-one') --}}
    <!--============================
        ELECTRONIC PART END
    ==============================-->


    <!--============================
        ELECTRONIC PART START
    ==============================-->
    {{-- @include('frontend.home.sections.category-product-slider-two') --}}

    <!--============================
        ELECTRONIC PART END
    ==============================-->

@include('frontend.home.sections.about')
    <!--============================
        LARGE BANNER  START
    ==============================-->
    @include('frontend.home.sections.large-banner')

    <!--============================
        LARGE BANNER  END
    ==============================-->


    <!--============================
        WEEKLY BEST ITEM START
    ==============================-->
    {{-- @include('frontend.home.sections.weekly-best-item') --}}
    <!--============================
        WEEKLY BEST ITEM END
    ==============================-->


    <!--============================
      HOME SERVICES START
    ==============================-->
    {{-- @include('frontend.home.sections.services') --}}
    <!--============================
        HOME SERVICES END
    ==============================-->


    <!--============================
        HOME BLOGS START
    ==============================-->
    {{-- @include('frontend.home.sections.blog') --}}
    <!--============================
        HOME BLOGS END
    ==============================-->

@endsection
