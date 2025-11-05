   {{-- <section class="flat-spacing-2">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="heading-section text-center">
                            
                        </div>
                        <div class="wrap-categories overflow-x-auto style-2 has-boxshadow">
                            <div class="categories-item wow fadeInUp" data-wow-delay="0s">
                                <div class="icon">
                                    <img src="{{ asset('frontend/assets/images/icon/packaging.jpg') }}" style="height: 55px;"/> 
                                </div>
                                <div class="content">
                                    <h5 class="title"><a href="shop-default.html" class="link">Packages</a></h5>
                                    
                                </div>
                            </div>
                            <div class="categories-item wow fadeInUp" data-wow-delay="0.1s">
                                <div class="icon">
                                    <i class="icon-frame-7"></i>
                                </div>
                                <div class="content">
                                    <h5 class="title"><a href="shop-default.html" class="link">Furniture</a></h5>
                                    
                                </div>
                            </div>
                            <div class="categories-item wow fadeInUp" data-wow-delay="0.2s">
                                <div class="icon">
                                    <i class="icon-frame-6"></i>
                                </div>
                                <div class="content">
                                    <h5 class="title"><a href="shop-default.html" class="link">Appliance</a></h5>
                                   
                                </div>
                            </div>
                            <div class="categories-item wow fadeInUp" data-wow-delay="0.3s">
                                <div class="icon">
                                     <img src="{{ asset('frontend/assets/images/icon/images.png') }}" style="height: 65px;"/> 
                                </div>
                                <div class="content">
                                    <h5 class="title"><a href="shop-default.html" class="link">Bikes</a></h5>
                                   
                                </div>
                            </div>
                            <div class="categories-item wow fadeInUp" data-wow-delay="0.4s">
                                <div class="icon">
                                     <img src="{{ asset('frontend/assets/images/icon/fitness.png') }}" style="height: 55px;"/>
                                </div>
                                <div class="content">
                                    <h5 class="title"><a href="shop-default.html" class="link">Fitness</a></h5>
                                    
                                </div>
                            </div>
                
                        </div>
                    </div>
                </div>
            </div>
        </section><!-- /.categories --> --}}

{{-- <section id="wsus__flash_sell" class="wsus__flash_sell_2">
    <div class=" container">
        <div class="row">
            <div class="col-xl-12">
                <div class="offer_time" style="background: url({{asset('frontend/assets/images/banner/banner-7.jpg')}})">
                    <div class="wsus__flash_coundown">
                        <span class=" end_text">Flash Sale</span>
                        <div class="simply-countdown simply-countdown-one"></div>
                        <a class="common_btn" href="{{route('flash-sale')}}">see more <i class="fas fa-caret-right"></i></a>
                    </div>
                </div>
            </div>
        </div>
        <div class="row flash_sell_slider">

            @php
                $products = \App\Models\Product::withAvg('reviews', 'rating')->withCount('reviews')
                    ->with(['variants', 'category', 'productImageGalleries'])->whereIn('id', $flashSaleItems)->get();
            @endphp
            @foreach ($products as $product)
                <x-product-card :product="$product" />
            @endforeach

        </div>
    </div>
</section> --}}



{{-- @push('scripts')
<script>
    $(document).ready(function(){
        simplyCountdown('.simply-countdown-one', {
            year: {{date('Y', strtotime($flashSaleDate->end_date))}},
            month: {{date('m', strtotime($flashSaleDate->end_date))}},
            day: {{date('d', strtotime($flashSaleDate->end_date))}},
        });
    })
</script>
@endpush --}}
