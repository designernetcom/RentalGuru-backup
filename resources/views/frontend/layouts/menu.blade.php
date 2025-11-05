@php
    $categories = \App\Models\Category::where('status', 1)
    ->with(['subCategories' => function($query){
        $query->where('status', 1)
        ->with(['childCategories' => function($query){
            $query->where('status', 1);
        }]);
    }])
    ->get();
@endphp

 <nav class="wsus__main_menu d-none d-lg-block" style="background-color:#FAFAFA;">
    <div class="container">
        <div class="row">
            <div class="col-xl-12">
                <div class="relative_contect d-flex">
                    <div class="wsus_menu_category_bar">
                        <i class="far fa-bars"></i>
                    </div>
       

                    <ul class="wsus__menu_item">
                        <li><a  class="{{setActive(['home'])}}" href="{{url('/')}}" style="color:#000;font-weight:650;font-size:17px;">Home</a></li>
                        
                          <li><a href="{{route('furniture.index')}}" style="color:#000;font-weight:650;font-size:17px;">Furniture</a></li>
                          <li><a href="{{route('packages.index')}}" style="color:#000;font-weight:650;font-size:17px;">Packages</a></li>
                          <li><a href="" style="color:#000;font-weight:650;font-size:17px;">How It Works</a></li>

                        <li><a class="{{setActive(['about'])}}" href="{{route('about')}}" style="color:#000;font-weight:650;font-size:17px;">About Us</a></li>
                        <li><a class="{{setActive(['contact'])}}" href="{{route('contact')}}" style="color:#000;font-weight:650;font-size:17px;">Contact</a></li>
                        <!-- <li><a class="{{setActive(['terms-and-conditions'])}}" href="{{route('terms-and-conditions')}}" style="color:#000;font-weight:450;font-size:17px;">Privacy Policy</a></li> -->
                          <li><a href="{{route('blog')}}" style="color:#000;font-weight:650;font-size:17px;">Blog</a></li>

                    </ul>
                    <ul class="wsus__menu_item wsus__menu_item_right">
                        
                           <!-- <li><a href="{{route('appliances.index')}}" style="color:#000;font-weight:450;font-size:17px;">Appliances</a></li>
                            <li><a href="{{route('bikes.index')}}" style="color:#000;font-weight:450;font-size:17px;">Bikes</a></li> -->
                             {{-- <li><a href="{{route('fitness.rent')}}">Fitness</a></li> --}}
                        <!-- <li><a href="{{route('product-traking.index')}}">track order</a></li> -->
                        @if (auth()->check())
                        @if (auth()->user()->role === 'user')
                        <li><a href="{{route('user.dashboard')}}">my account</a></li>
                        @elseif (auth()->user()->role === 'vendor')
                        <li><a href="{{route('vendor.dashbaord')}}">Vendor Dashboard</a></li>
                        @elseif (auth()->user()->role === 'admin')
                        <li><a href="{{route('admin.dashbaord')}}">Admin Dashboard</a></li>

                        @endif
                        @else

                        <li><a href="{{route('login')}}"></a></li>
                        @endif 
                    </ul>
                </div>
            </div>
        </div>
    </div>
</nav> 


<section id="wsus__mobile_menu">
    <span class="wsus__mobile_menu_close"><i class="fal fa-times"></i></span>
    <ul class="wsus__mobile_menu_header_icon d-inline-flex">
        <li>
            <a href="{{ route('user.wishlist.index') }}">
                <i class="fal fa-heart"></i>
                <span id="wishlist_count">
                    @if (auth()->check())
                        {{ \App\Models\Wishlist::where('user_id', auth()->user()->id)->count() }}
                    @else
                        0
                    @endif
                </span>
            </a>
        </li>
        <li>
            @if (auth()->check())
                @if (auth()->user()->role === 'user')
                    <a href="{{ route('user.dashboard') }}"><i class="fal fa-user"></i></a>
                @elseif (auth()->user()->role === 'vendor')
                    <a href="{{ route('vendor.dashbaord') }}"><i class="fal fa-user"></i></a>
                @elseif (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashbaord') }}"><i class="fal fa-user"></i></a>
                @endif
            @else
                <a href="{{ route('login') }}"><i class="fal fa-user"></i></a>
            @endif
        </li>
    </ul>
    <form action="{{ route('products.index') }}">
        <input type="text" placeholder="Search..." name="search" value="{{ request()->search }}">
        <button type="submit"><i class="far fa-search"></i></button>
    </form>

    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
        <li class="nav-item" role="presentation">
            <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" role="tab" aria-controls="pills-home" aria-selected="true">Categories</button>
        </li>
        <li class="nav-item" role="presentation">
            <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" role="tab" aria-controls="pills-profile" aria-selected="false">Main Menu</button>
        </li>
    </ul>
    <div class="tab-content" id="pills-tabContent">
        <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
            <div class="wsus__mobile_menu_main_menu">
                <div class="accordion accordion-flush" id="accordionFlushExample">
                    @foreach ($categories as $categoryItem)
                        <div class="accordion-item">
                            <h2 class="accordion-header">
                                <button type="button" 
                                        class="accordion-button {{ count($categoryItem->subCategories) > 0 ? '' : 'no-collapse' }} collapsed" 
                                        @if (count($categoryItem->subCategories) > 0)
                                            data-bs-toggle="collapse" 
                                            data-bs-target="#flush-collapse-{{ $loop->index }}" 
                                            aria-expanded="false" 
                                            aria-controls="flush-collapse-{{ $loop->index }}"
                                        @endif>
                                    <i class="{{ $categoryItem->icon }}"></i> {{ $categoryItem->name }}
                                </button>
                            </h2>
                            @if (count($categoryItem->subCategories) > 0)
                                <div id="flush-collapse-{{ $loop->index }}" class="accordion-collapse collapse" data-bs-parent="#accordionFlushExample">
                                    <div class="accordion-body">
                                        <ul>
                                            @foreach ($categoryItem->subCategories as $subCategoryItem)
                                                <li><a href="{{ route('products.index', ['subcategory' => $subCategoryItem->slug]) }}">{{ $subCategoryItem->name }}</a></li>
                                            @endforeach
                                        </ul>
                                    </div>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
        <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
            <div class="wsus__mobile_menu_main_menu">
                <ul class="wsus_mobile_menu_category">
                    <li><a href="{{ route('home') }}" >Home</a></li>
                    <!-- <li><a href="{{ route('vendor.index') }}">Vendor</a></li>
                    <li><a href="{{ route('blog') }}">Blog</a></li> -->
                    <li><a href="{{ route('about') }}">About Us</a></li>
                    <li><a href="{{ route('contact') }}">Contact</a></li>
                    <li><a href="{{ route('product-traking.index') }}">Track Order</a></li>
                    <li><a href="{{ route('flash-sale') }}">Flash Sale</a></li>
                </ul>
            </div>
        </div>
    </div>
</section>
