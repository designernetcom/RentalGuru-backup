@extends('frontend.layouts.master')

@section('title')
{{$settings->site_name}} || Became a Vendor Today
@endsection

@section('content')
<section id="wsus__breadcrumb">
  <div class="wsus_breadcrumb_overlay">
      <div class="container">
          <div class="row">
              <div class="col-12">
                  <h4>User Dashboard</h4>
                  <ul>
                      <li><a href="#">home</a></li>
                      <li><a href="#"></a></li>
                  </ul>
              </div>
          </div>
      </div>
  </div>
</section>
  <!--=============================
    DASHBOARD START
  ==============================-->
  <section id="wsus__dashboard">
    <div class="container">
        
      <div class="row">
        <div class="col-xl-3 col-xxl-3 col-lg-3"> 
          @include('frontend.dashboard.layouts.sidebar')

        </div>
        <div class="col-xl-8 col-xxl-8 col-lg-8 ms-auto">
          <div class="dashboard_content mt-2 mt-md-0">
            <h3><i class="far fa-user"></i> Vendor Request</h3>
            <div class="wsus__dashboard_profile">
              <div class="wsus__dash_pro_area">
                {!!@$content->content!!}
              </div>
            </div>
            <br>
            <div class="wsus__dashboard_profile">
                <div class="wsus__dash_pro_area">
                    <form action="{{route('user.vendor-request.create')}}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="wsus__dash_pro_single">
                            <i class="fas fa-user-tie" aria-hidden="true"></i>
                            <input type="file" name="shop_image" placeholder="Shop Banner Image">
                        </div>
                        <div class="wsus__dash_pro_single">
                            <i class="fas fa-user-tie" aria-hidden="true"></i>
                            <input type="text" name="shop_name" placeholder="Shop Name">
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="wsus__dash_pro_single">
                                    <i class="fas fa-user-tie" aria-hidden="true"></i>
                                    <input type="text" name="shop_email" placeholder="Shop Email">
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="wsus__dash_pro_single">
                                    <i class="fas fa-user-tie" aria-hidden="true"></i>
                                    <input type="text" name="shop_phone" placeholder="Shop Phone">
                                </div>
                            </div>
                        </div>
                        <div class="wsus__dash_pro_single">
                            <i class="fas fa-user-tie" aria-hidden="true"></i>
                            <input type="text" name="shop_address" placeholder="Shop Address">
                        </div>

                        <div class="wsus__dash_pro_single">
                            <textarea name="about" placeholder="About You"></textarea>
                        </div>

                        <button type="submit" class="btn btn-primary">Submit</button>

                    </form>
                </div>
              </div>
          </div>
        </div>
      </div>
    </div>
  </section>
  <!--=============================
    DASHBOARD START
  ==============================-->
@endsection

