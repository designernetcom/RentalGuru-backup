<section id="wsus__hot_deals" class="wsus__hot_deals_2">
    <div class="container">

        <div class="wsus__hot_large_item">
            <div class="row">
                <div class="col-xl-12 col-sm-6">
                    <div class="wsus__section_header justify-content-start">
                        <div class="monthly_top_filter2 mb-1">
                            <button class="active auto_click" data-filter=".new_arrival">New Arrival</button>
                 
                        </div>
                    </div>
                </div>
            </div>
                    <div class="row flash_sell_slider" style="">
                        

            @php
                $products = \App\Models\Product::withAvg('reviews', 'rating')->withCount('reviews')
                    ->with(['variants', 'category', 'productImageGalleries'])->whereIn('id', $flashSaleItems)->get();
            @endphp
            @foreach ($typeBaseProducts as $key => $products)
                    @foreach ($products as $product)
                        <x-product-card :product="$product" :key="$key" />
                    @endforeach
                @endforeach

        </div>
   
        </div>
    </div>

</section>
{{-- <section id="wsus__hot_deals" class="wsus__hot_deals_2">
    <div class="container">

        <div class="wsus__hot_large_item">
            <div class="row">
                <div class="col-xl-12">
                    <div class="wsus__section_header justify-content-start">
                        <div class="monthly_top_filter2 mb-1">
                            <button class="active auto_click" data-filter=".featured_product">Featured Product</button>
                 
                        </div>
                    </div>
                </div>
            </div>
                    <div class="row flash_sell_slider">

            @php
                $products = \App\Models\Product::withAvg('reviews', 'rating')->withCount('reviews')
                    ->with(['variants', 'category', 'productImageGalleries'])->whereIn('id', $flashSaleItems)->get();
            @endphp
            @foreach ($typeBaseProducts as $key => $products)
                    @foreach ($products as $product)
                        <x-product-card :product="$product" :key="$key" />
                    @endforeach
                @endforeach

        </div>
   
        </div>
    </div>

</section>
<section id="wsus__hot_deals" class="wsus__hot_deals_2">
    <div class="container">

        <div class="wsus__hot_large_item">
            <div class="row">
                <div class="col-xl-12">
                    <div class="wsus__section_header justify-content-start">
                        <div class="monthly_top_filter2 mb-1">
                            <button class="active auto_click" data-filter=".top_product">Top Product</button>
                 
                        </div>
                    </div>
                </div>
            </div>
                    <div class="row flash_sell_slider">

            @php
                $products = \App\Models\Product::withAvg('reviews', 'rating')->withCount('reviews')
                    ->with(['variants', 'category', 'productImageGalleries'])->whereIn('id', $flashSaleItems)->get();
            @endphp
            @foreach ($typeBaseProducts as $key => $products)
                    @foreach ($products as $product)
                        <x-product-card :product="$product" :key="$key" />
                    @endforeach
                @endforeach

        </div>
   
        </div>
    </div>

</section> --}}




<section id="wsus__large_banner">
    <div class="container-fluid">
        <div class="row">
            <div class="cl-xl-12">
              
                <a href="">
                    <img class="img-gluid" src="{{asset('frontend/assets/images/banner/wrcb_banner_unlmtd_slim.png')}}" alt="">
                </a>
                
            </div>
        </div>
    </div>
</section>
