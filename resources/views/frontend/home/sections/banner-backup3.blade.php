     <!-- .silideshow -->
      <div
        class="tf-slideshow style-default slider-nav-sw slider-effect-fade efect-2"
      >
                    <div
      dir="ltr"
      class="swiper tf-sw-slideshow"
      data-preview="2.2"         
      data-tablet="2.2"          
      data-mobile="1"          
      data-centered="false"   
      data-space="5"          
      data-space-mb="5"      
      data-loop="true"         
      data-auto-play="true"   
      data-pagination="1"      
      data-pagination-md="1"   
      data-pagination-lg="1"  
    >
          <div class="swiper-wrapper">
              @foreach ($sliders as $slider)
            <div class="swiper-slide">
              <div class="wrap-slider slide-1">
                <div class="img-style">
                  <img
                    class="lazyload"
                    data-src="{{$slider->banner}}"
                    src="{{$slider->banner}}"
                    alt="banner-cls"
                  />
                </div>
                <div class="box-content">
                  <div class="box-title">
                     {{-- <h3>{!! $slider->type !!}</h3>
                    <h1 class="text-white fade-item fade-item-1">
                      {!! $slider->title !!}
                    </h1>       
                     <h6>start at {{$settings->currency_icon}}{{$slider->starting_price}}</h6>
                                        <a class="common_btn" href="{{$slider->btn_url}}">shop now</a>     --}}
                                     
                                        
                  </div>
                  {{-- <a
                    href="shop-default.html"
                    class="tf-btn btn-white fade-item fade-item-3"
                    >Explore Collection <i class="icon-arrow-up-right"></i
                  ></a> --}}
                </div>
              </div>
            </div>
                   @endforeach
          </div>
          <div class="wrap-pagination">
            <div class="container">
              <div
                class="sw-dots sw-pagination-slider type-dot-line justify-content-center"
              ></div>
            </div>
          </div>
          <div
            class="sw-button swiper-button-next navigation-next-slider"
          ></div>
          <div
            class="sw-button swiper-button-prev navigation-prev-slider"
          ></div>
        </div>
      </div>
      <!-- /.silideshow -->
