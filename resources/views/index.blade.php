
<!doctype html>
<html class="no-js" lang="zxx">
<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>tplinternational</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="manifest" href="site.webmanifest">
    <link rel="shortcut icon" type="image/x-icon" href="assets/img/favicon.ico">

    <!-- CSS here -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
   <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    
</head>
<style>
    .text-green{
        color: #88C736;
    }
    .bento-item {
    height: 200px;
    border-radius: 15px;
    overflow: hidden;
    position: relative;
    transition: transform 0.3s ease;
    }

    .bento-item:hover {
    transform: scale(1.05);
    }

    .bento-tall {
    height: 410px;
    }

    .bento-content {
    position: absolute;
    bottom: 0;
    left: 0;
    right: 0;
    padding: 15px;
    background: rgba(0, 0, 0, 0.6);
    color: white;
    }

    .bento-item img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    }
    .bg_image{
        background-image: url('/image/ayurvadic.jpg');
        background-repeat: no-repeat; 
        background-size: cover;
        height: 400px;
    }
    #navigation {
        display: flex;
        gap: 2px; /* adjust space between items */
        align-items: center;
        padding: 0;
        margin: 0;
        list-style: none;
    }
</style>


<body>
    <!-- ? Preloader Start -->
    <div id="preloader-active">
        <div class="preloader d-flex align-items-center justify-content-center">
            <div class="preloader-inner position-relative">
                <div class="preloader-circle"></div>
                <div class="preloader-img text-green">
                <img width="130" class="img-fluid" src="assets/img/logo/logo.png" alt="">                </div>
            </div>
        </div>
    </div>
    <!-- Preloader Start -->
    <header>
        <!--? Header Start -->
        <div class="header-area">
            <div class="main-header header-sticky">
                <div class="container-fluid">
                    <div class="row align-items-center">
                        <!-- Logo -->
                        <div class="col-xl-2 col-lg-2 col-md-1">
                            <div class="logo">
                                <a href="index.html"><img width="130" class="img-fluid" src="assets/img/logo/logo.png" alt=""></a>                            
                            </div>
                        </div>
                        <div class="col-xl-10 col-lg-10 col-md-10">
                            <div class="menu-main d-flex align-items-center justify-content-end w-100">
                                <!-- Main-menu -->
                                <div class="main-menu f-right d-none d-lg-block">
                                    <nav>
                                        <ul id="navigation">

                                            <li><a href="javascript:void(0)">For Travel Agents</a></li>
                                            <li><a href="javascript:void(0)">Support</a></li>
                                        </ul>
                                    </nav>
                                </div>
                                <div class="header-right-btn f-right d-none d-lg-block ml-15">
                                    <a href="javascript:void(0)" class="btn header-btn text-white" style="font-weight: 600; font-size:18px" >Login / Signup</a>
                                </div>
                            </div>
                        </div>
                        <!-- Mobile Menu -->
                        <div class="col-12">
                            <div class="mobile_menu d-block d-lg-none"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Header End -->
    </header>
    
    <main>


        <div class="main_banner"  style="background-image: url(assets/img/back4.jpg);"> 
            <div class="flight-search-card container mt-4 p-4 shadow rounded-4" >

                <!-- TAB Navigation -->
                <ul class="nav nav-tabs top-nav mb-4" id="mainTab" role="tablist">
                    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#flights">✈ Flights</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#hotels">🏨 Hotels</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#holidays">🎉 Holidays</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#bus">🚌 Bus</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#train">🚆 Trains</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#cabs">🚖 Cabs</button></li>
                </ul>

                <!-- ================= TAB CONTENT ================= -->
                <div class="tab-content">

                    <!-- ========= FLIGHT TAB ========= -->
                    <div class="tab-pane fade show active" id="flights">

                    

                        <div class="row g-4 ">
                            <div class="col-md-3">
                                <label class="form-label">Departure From</label>
                                <input type="text" class="form-control" value="New Delhi">
                                <small class="text-muted">DEL, IGI Airport</small>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Going To</label>
                                <input type="text" class="form-control" value="Mumbai">
                                <small class="text-muted">BOM, Chhatrapati Shivaji</small>
                            </div>

                            <div class="col-md-2">
                                <label class="form-label">Departure Date</label>
                                <input type="date" class="form-control">
                            </div>

                            <div class="col-md-2">
                                <label class="form-label">Travellers</label>
                                <select class="form-select">
                                    <option>1 Traveller</option>
                                    <option>2 Travellers</option>
                                    <option>3 Travellers</option>
                                </select>
                            </div>

                            <div class="col-md-2">
                                <a href="#contact" class="btn header-btn" style="color: #1D4772;">Search</a>
                            </div>
                        </div>

                        
                    </div>

                    <!-- ========= HOTELS TAB ========= -->
                    <div class="tab-pane fade" id="hotels">
                        <div class="row g-4 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label">City / Hotel Name</label>
                                <input type="text" class="form-control" placeholder="Enter City">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Check In</label>
                                <input type="date" class="form-control">
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Check Out</label>
                                <input type="date" class="form-control">
                            </div>

                            <div class="col-md-2">
                                <button class="btn btn-danger w-100 py-2">Search Hotels</button>
                            </div>
                        </div>
                    </div>

                    <!-- ========= HOLIDAY TAB ========= -->
                    <div class="tab-pane fade" id="holidays">
                        <h5>Select Your Holiday Package</h5>
                        <input class="form-control w-50 my-3" placeholder="Search Holiday Destination">
                        <button class="btn btn-danger">Find Packages</button>
                    </div>

                    <div class="tab-pane fade" id="bus"><h5>🚌 Bus Booking Coming Soon...</h5></div>
                    <div class="tab-pane fade" id="train"><h5>🚆 Train Booking Panel</h5></div>
                    <div class="tab-pane fade" id="cabs"><h5>🚖 Cab Booking Search</h5></div>

                </div>
            </div>
        </div>

        <!-- <section class="offer-section py-5">
            <div class="container">

                <h2 class="fw-bold mb-4">Special Offers</h2> -->

                <!-- TABS -->
                <!-- <ul class="nav nav-pills justify-content-start offer-tabs mb-4" id="offerTab" role="tablist">
                    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#all">All</button></li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#holiday">Holidays</button></li>
                </ul> -->

                <!-- <div class="tab-content" id="pills-tabContent"> -->

                    <!-- ================= TAB 1: ALL ================= -->
                    <!-- <div class="tab-pane fade show active" id="all" role="tabpanel">
                        <div class="swiper offerSwiper">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="offer-card">
                                        <div class="left">
                                            <img src="assets/img/flight/img1.png" alt="flight">
                                            <div class="bank-tag">
                                                <span>ICICI Bank</span>
                                            </div>
                                        </div>

                                        <div class="right">
                                            <h3>Up to Rs. 1,500 OFF*</h3>
                                            <p>On Domestic Flights</p>
                                            <small>*Offer Valid on ICICI Bank Credit Card Transactions Only.</small>

                                            <div class="coupon">YRICICICC</div>
                                            <a href="#" class="details">View Details</a>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="swiper-slide">
                                    <div class="offer-card">
                                        <div class="left">
                                            <img src="assets/img/flight/img2.png" alt="flight">
                                            <div class="bank-tag">
                                                <span>ICICI Bank</span>
                                            </div>
                                        </div>

                                        <div class="right">
                                            <h3>Up to Rs. 1,500 OFF*</h3>
                                            <p>On Domestic Flights</p>
                                            <small>*Offer Valid on ICICI Bank Credit Card Transactions Only.</small>

                                            <div class="coupon">YRICICICC</div>
                                            <a href="#" class="details">View Details</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="offer-card">
                                        <div class="left">
                                            <img src="assets/img/flight/img3.png" alt="flight">
                                            <div class="bank-tag">
                                                <span>ICICI Bank</span>
                                            </div>
                                        </div>

                                        <div class="right">
                                            <h3>Up to Rs. 1,500 OFF*</h3>
                                            <p>On Domestic Flights</p>
                                            <small>*Offer Valid on ICICI Bank Credit Card Transactions Only.</small>

                                            <div class="coupon">YRICICICC</div>
                                            <a href="#" class="details">View Details</a>
                                        </div>

                                    </div>
                                </div>
                            
                                <div class="swiper-slide">
                                    <div class="offer-card">
                                        <div class="left">
                                            <img src="assets/img/flight/img1.png" alt="flight">
                                            <div class="bank-tag">
                                                <span>ICICI Bank</span>
                                            </div>
                                        </div>

                                        <div class="right">
                                            <h3>Up to Rs. 1,500 OFF*</h3>
                                            <p>On Domestic Flights</p>
                                            <small>*Offer Valid on ICICI Bank Credit Card Transactions Only.</small>

                                            <div class="coupon">YRICICICC</div>
                                            <a href="#" class="details">View Details</a>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div> -->

                    <!-- ================= TAB 4: Holidays ================= -->
                    <!-- <div class="tab-pane fade" id="holiday" role="tabpanel">
                        <div class="swiper offerSwiper">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="offer-card">
                                        <div class="left">
                                            <img src="assets/img/blog/pic1.png" alt="flight">
                                            <div class="bank-tag">
                                                <span>ICICI Bank</span>
                                            </div>
                                        </div>

                                        <div class="right">
                                            <h3>Up to Rs. 1,500 OFF*</h3>
                                            <p>On Domestic Flights</p>
                                            <small>*Offer Valid on ICICI Bank Credit Card Transactions Only.</small>

                                            <div class="coupon">YRICICICC</div>
                                            <a href="#" class="details">View Details</a>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="swiper-slide">
                                    <div class="offer-card">
                                        <div class="left">
                                            <img src="assets/img/blog/pic1.png" alt="flight">
                                            <div class="bank-tag">
                                                <span>ICICI Bank</span>
                                            </div>
                                        </div>

                                        <div class="right">
                                            <h3>Up to Rs. 1,500 OFF*</h3>
                                            <p>On Domestic Flights</p>
                                            <small>*Offer Valid on ICICI Bank Credit Card Transactions Only.</small>

                                            <div class="coupon">YRICICICC</div>
                                            <a href="#" class="details">View Details</a>
                                        </div>
                                    </div>
                                </div>

                                <div class="swiper-slide">
                                    <div class="offer-card">
                                        <div class="left">
                                            <img src="assets/img/blog/pic1.png" alt="flight">
                                            <div class="bank-tag">
                                                <span>ICICI Bank</span>
                                            </div>
                                        </div>

                                        <div class="right">
                                            <h3>Up to Rs. 1,500 OFF*</h3>
                                            <p>On Domestic Flights</p>
                                            <small>*Offer Valid on ICICI Bank Credit Card Transactions Only.</small>

                                            <div class="coupon">YRICICICC</div>
                                            <a href="#" class="details">View Details</a>
                                        </div>

                                    </div>
                                </div>
                            
                                <div class="swiper-slide">
                                    <div class="offer-card">
                                        <div class="left">
                                            <img src="assets/img/blog/pic1.png" alt="flight">
                                            <div class="bank-tag">
                                                <span>ICICI Bank</span>
                                            </div>
                                        </div>

                                        <div class="right">
                                            <h3>Up to Rs. 1,500 OFF*</h3>
                                            <p>On Domestic Flights</p>
                                            <small>*Offer Valid on ICICI Bank Credit Card Transactions Only.</small>

                                            <div class="coupon">YRICICICC</div>
                                            <a href="#" class="details">View Details</a>
                                        </div>
                                    </div>
                                </div>


                            </div>
                        </div>
                    </div> -->

                <!-- </div>

            </div>
        </section> -->

        <section class="offer-section py-5">
            <div class="container">
        
                <h2 class="fw-bold mb-4 text-center">Special Offers</h2>
        
                <!-- TABS -->
                <ul class="nav nav-pills justify-content-start offer-tabs mb-4" id="offerTab" role="tablist">
                    <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#all">All</button>
                    </li>
                    <li class="nav-item"><button class="nav-link" data-bs-toggle="tab"
                            data-bs-target="#holiday">Holidays</button></li>
                </ul>
        
                <div class="tab-content" id="pills-tabContent">
        
                    <!-- ================= TAB 1: ALL ================= -->
                    <div class="tab-pane fade show active" id="all" role="tabpanel">
                        <div class="swiper offerSwiper">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="offer-card">
                                        <div class="left">
                                            <img src="assets/img/blog/pic1.png" alt="flight">
                                            <div class="bank-tag">
                                                <span>ICICI Bank</span>
                                            </div>
                                        </div>
        
                                        <div class="right">
                                            <h3>Up to Rs. 1,500 OFF*</h3>
                                            <p>On Domestic Flights</p>
                                            <small>*Offer Valid on ICICI Bank Credit Card Transactions Only.</small>
        
                                            <div class="coupon">YRICICICC</div>
                                            <a href="#" class="details">View Details</a>
                                        </div>
                                    </div>
                                </div>
        
                                <div class="swiper-slide">
                                    <div class="offer-card">
                                        <div class="left">
                                            <img src="assets/img/blog/pic1.png" alt="flight">
                                            <div class="bank-tag">
                                                <span>ICICI Bank</span>
                                            </div>
                                        </div>
        
                                        <div class="right">
                                            <h3>Up to Rs. 1,500 OFF*</h3>
                                            <p>On Domestic Flights</p>
                                            <small>*Offer Valid on ICICI Bank Credit Card Transactions Only.</small>
        
                                            <div class="coupon">YRICICICC</div>
                                            <a href="#" class="details">View Details</a>
                                        </div>
                                    </div>
                                </div>
        
                                <div class="swiper-slide">
                                    <div class="offer-card">
                                        <div class="left">
                                            <img src="assets/img/blog/pic1.png" alt="flight">
                                            <div class="bank-tag">
                                                <span>ICICI Bank</span>
                                            </div>
                                        </div>
        
                                        <div class="right">
                                            <h3>Up to Rs. 1,500 OFF*</h3>
                                            <p>On Domestic Flights</p>
                                            <small>*Offer Valid on ICICI Bank Credit Card Transactions Only.</small>
        
                                            <div class="coupon">YRICICICC</div>
                                            <a href="#" class="details">View Details</a>
                                        </div>
        
                                    </div>
                                </div>
        
                                <div class="swiper-slide">
                                    <div class="offer-card">
                                        <div class="left">
                                            <img src="assets/img/blog/pic1.png" alt="flight">
                                            <div class="bank-tag">
                                                <span>ICICI Bank</span>
                                            </div>
                                        </div>
        
                                        <div class="right">
                                            <h3>Up to Rs. 1,500 OFF*</h3>
                                            <p>On Domestic Flights</p>
                                            <small>*Offer Valid on ICICI Bank Credit Card Transactions Only.</small>
        
                                            <div class="coupon">YRICICICC</div>
                                            <a href="#" class="details">View Details</a>
                                        </div>
                                    </div>
                                </div>
        
        
                            </div>
                        </div>
                    </div>
        
                    <!-- ================= TAB 4: Holidays ================= -->
                    <div class="tab-pane fade" id="holiday" role="tabpanel">
                        <div class="swiper offerSwiper">
                            <div class="swiper-wrapper">
                                <div class="swiper-slide">
                                    <div class="offer-card">
                                        <div class="left">
                                            <img src="assets/img/blog/pic1.png" alt="flight">
                                            <div class="bank-tag">
                                                <span>ICICI Bank</span>
                                            </div>
                                        </div>
        
                                        <div class="right">
                                            <h3>Up to Rs. 1,500 OFF*</h3>
                                            <p>On Domestic Flights</p>
                                            <small>*Offer Valid on ICICI Bank Credit Card Transactions Only.</small>
        
                                            <div class="coupon">YRICICICC</div>
                                            <a href="#" class="details">View Details</a>
                                        </div>
                                    </div>
                                </div>
        
                                <div class="swiper-slide">
                                    <div class="offer-card">
                                        <div class="left">
                                            <img src="assets/img/blog/pic1.png" alt="flight">
                                            <div class="bank-tag">
                                                <span>ICICI Bank</span>
                                            </div>
                                        </div>
        
                                        <div class="right">
                                            <h3>Up to Rs. 1,500 OFF*</h3>
                                            <p>On Domestic Flights</p>
                                            <small>*Offer Valid on ICICI Bank Credit Card Transactions Only.</small>
        
                                            <div class="coupon">YRICICICC</div>
                                            <a href="#" class="details">View Details</a>
                                        </div>
                                    </div>
                                </div>
        
                                <div class="swiper-slide">
                                    <div class="offer-card">
                                        <div class="left">
                                            <img src="assets/img/blog/pic1.png" alt="flight">
                                            <div class="bank-tag">
                                                <span>ICICI Bank</span>
                                            </div>
                                        </div>
        
                                        <div class="right">
                                            <h3>Up to Rs. 1,500 OFF*</h3>
                                            <p>On Domestic Flights</p>
                                            <small>*Offer Valid on ICICI Bank Credit Card Transactions Only.</small>
        
                                            <div class="coupon">YRICICICC</div>
                                            <a href="#" class="details">View Details</a>
                                        </div>
        
                                    </div>
                                </div>
        
                                <div class="swiper-slide">
                                    <div class="offer-card">
                                        <div class="left">
                                            <img src="assets/img/blog/pic1.png" alt="flight">
                                            <div class="bank-tag">
                                                <span>ICICI Bank</span>
                                            </div>
                                        </div>
        
                                        <div class="right">
                                            <h3>Up to Rs. 1,500 OFF*</h3>
                                            <p>On Domestic Flights</p>
                                            <small>*Offer Valid on ICICI Bank Credit Card Transactions Only.</small>
        
                                            <div class="coupon">YRICICICC</div>
                                            <a href="#" class="details">View Details</a>
                                        </div>
                                    </div>
                                </div>
        
        
                            </div>
                        </div>
                    </div>
        
                </div>
        
            </div>
        </section>

        


        <section class="flight-destinations py-4">
            <div class="container">

                <h2 class="fw-bold mb-4 text-center">Continental Packages</h2>

            <div class="swiper continentalSwiper">
            <div class="swiper-wrapper">

                <!-- Slide 1 -->
                 @foreach($continent as $cont)
                <div class="swiper-slide">
                    <a class="destination-card" href="{{ route('packages.continent', $cont->id) }}">

                        <div class="dest-img" style="background-image: url('{{ asset($cont->image) }}');"></div>
                        <div class="dest-content">
                            <!-- <h5>Mumbai</h5> -->
                            <p class="mb-0 small">{{ $cont->name }}</p>
                            
                        </div>
                    </a>
                </div>
@endforeach



            </div>

        </div>

                <div class="text-center mt-3">
                    <a href="#" class="see-all">See all the locations ↗</a>
                </div>

            </div>
        </section>



        

        <section class="trending-destinations py-5" style="background: url(assets/img/design.png);">
            <div class="container">
        
                <h2 class="text-center fw-bold mb-5">Popular Destinantion</h2>
        
                <div class="row justify-content-center text-center g-4">
        
                    <!-- Item -->
                  @foreach($countries as $country)
            <div class="col-6 col-md-3 col-lg-2">
                <a href="{{ route('packages.country', $country->id) }}" > 

                    <div class="destination-box">

                        <div class="icon-circle">
                            <img src="{{ asset($country->image) }}"
                                alt="{{ $country->name }}">
                        </div>

                        <p>{{ $country->name }}</p>
                
                    </div>
                </a>
            
            </div>
@endforeach

        

                </div>
            </div>
        </section>


        <section class="flight-destinations py-4">
            <div class="container">

                <h2 class="fw-bold mb-4 text-center">Theme Tour Packges</h2>

                <div class="swiper destinationSwiper">
                    <div class="swiper-wrapper">

                       @foreach($themes as $theme)
    <div class="swiper-slide">
        <a class="destination-card" href="{{ route('packages.theme', $theme->id) }}">


            <div class="dest-img"
                 style="background-image: url('{{ asset($theme->image) }}');">
            </div>

            <div class="dest-content">
                <p class="mb-0 small">{{ $theme->name }}</p>


            </div>

        </a>
    </div>
@endforeach




                    </div>

                </div>


                <div class="text-center mt-3">
                    <a href="#" class="see-all">See all the locations ↗</a>
                </div>

            </div>
        </section>



        <section class="tpl-services container py-5">
            <h2 class="mb-4 fw-bold text-center">TPL's Other Services</h2>

            <div class="row g-3  align-items-self-end">

                <!-- Item -->
                <div class="col-6 gallery_1">
                    <div class="row">
                        <div class="col-12 col-sm-6 col-md-6 mb-3">
                            <a href="adventure.html">
                            <div class="service-card">
                                <img src="assets/img/package/img6.png" alt="/">
                                <div class="content">
                                    <h5>Adventure</h5>
                                    <a href="#">Plan my Trip <i class="fa-solid fa-arrow-right"></i></a>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-12 col-sm-6 col-md-6 mb-3">
                            <a href="mice.html">
                            <div class="service-card">
                                <img src="assets/img/package/img2.png" alt="/">
                                <div class="content">
                                    <h5>MICE</h5>
                                    <a href="#">Plan my Trip <i class="fa-solid fa-arrow-right"></i></a>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-12 col-sm-6 col-md-6">
                            <a href="adventure.html">
                            <div class="service-card">
                                <img src="assets/img/package/img7.png" alt="/">
                                <div class="content">
                                    <h5>Adventure</h5>
                                    <a href="#">Plan my Trip <i class="fa-solid fa-arrow-right"></i></a>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-12 col-sm-6 col-md-6">
                            <a href="mice.html">
                            <div class="service-card">
                                <img src="assets/img/package/img1.png" alt="/">
                                <div class="content">
                                    <h5>Gift Voucher</h5>
                                    <a href="#">Plan my Trip <i class="fa-solid fa-arrow-right"></i></a>
                                </div>
                            </div>
                            </a>
                        </div>
                    </div>
                </div>


                <div class="col-12 col-sm-6 col-md-6">
                    <a href="cruise.html">
                    <div class="service-card">
                        <img src="assets/img/package/cruise1.png" alt="/">
                        <div class="content">
                            <h5>Cruise</h5>
                            <a href="#">Plan my Trip <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                    </a>
                </div>

                <div class="col-12 col-sm-6 col-md-6">
                    <a href="cruise.html">
                    <div class="service-card">
                    <img src="assets/img/package/cruise2.png" alt="/">
                        <div class="content">
                            <h5>Cruise</h5>
                            <a href="#">Plan my Trip <i class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                    </a>
                </div>
                <div class="col-6 gallery_1">
                    <div class="row">
                        <div class="col-12 col-sm-6 col-md-6 mb-3">
                            <a href="adventure.html">
                            <div class="service-card">
                                <img src="assets/img/package/img4.png" alt="/">
                                <div class="content">
                                    <h5>Trains</h5>
                                    <a href="#">Plan my Trip <i class="fa-solid fa-arrow-right"></i></a>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-12 col-sm-6 col-md-6 mb-3">
                            <a href="mice.html">
                            <div class="service-card">
                                <img src="assets/img/package/img5.png" alt="/">
                                <div class="content">
                                    <h5>Monuments</h5>
                                    <a href="#">Plan my Trip <i class="fa-solid fa-arrow-right"></i></a>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-12 col-sm-6 col-md-6">
                            <a href="adventure.html">
                            <div class="service-card">
                                <img src="assets/img/package/img3.png" alt="/">
                                <div class="content">
                                    <h5>Adventure</h5>
                                    <a href="#">Plan my Trip <i class="fa-solid fa-arrow-right"></i></a>
                                </div>
                            </div>
                            </a>
                        </div>
                        <div class="col-12 col-sm-6 col-md-6">
                            <a href="mice.html">
                            <div class="service-card">
                                <img src="assets/img/package/img9.png" alt="">
                                <div class="content">
                                    <h5>MICE</h5>
                                    <a href="#">Plan my Trip <i class="fa-solid fa-arrow-right"></i></a>
                                </div>
                            </div>
                            </a>
                        </div>
                    </div>
                </div>


            </div>
        </section>

        <section class="about-us-section py-5">
            <div class="container">
                <div class="row align-items-center g-4">
        
                    <!-- Left Image -->
                    <div class="col-lg-6">
                        <div class="about-img-wrapper">
                            <img src="assets/img/about/img.png" class="img-fluid rounded-4 shadow" alt="Travel Image">
                            <div class="experience-badge">
                                <h3>10+ Years</h3>
                                <p>Experience in Travel</p>
                            </div>
                        </div>
                    </div>
        
                    <!-- Right Content -->
                    <div class="col-lg-6">
                        <h6 class="text-primary fw-bold">About Us</h6>
                        <h2 class="fw-bold mb-3">We Make Your Travel Experience Enjoyable</h2>
                        <p class="text-muted mb-3">
                            We are dedicated to offering the best travel experience across the world. From flights,
                            hotels to exotic destinations – we manage everything for you. Our goal is to make your
                            journey smooth, comfortable and memorable.
                        </p>
        
                        <ul class="list-unstyled about-list mb-4">
                            <li><i class="fa-solid fa-check-circle me-2 text-primary"></i> Best Flight & Hotel Deals</li>
                            <li><i class="fa-solid fa-check-circle me-2 text-primary"></i> 24/7 Customer Support</li>
                            <li><i class="fa-solid fa-check-circle me-2 text-primary"></i> 1000+ Happy Travelers</li>
                        </ul>
        
                        <a href="#contact" class="btn header-btn text-white">contact</a>
        
                    </div>
        
                </div>
            </div>
        </section>

        <section class="why-tpl container py-5">
            <div class="row align-items-center justify-content-between">

                <!-- Left -->
                <div class="col-lg-5">
                    <h2 class="fw-bold mb-4">Why TPL?</h2>

                    <div class="accordion" id="tplAccordion">

                <div class="accordion-item mb-3 shadow-sm rounded">
                    <h2 class="accordion-header" id="heading1">
                        <button class="accordion-button collapsed d-flex align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapse1" aria-expanded="false" aria-controls="collapse1">
                            <i class="fa-solid fa-building me-3 text-danger"></i>
                            Search Flights and Hotels with Exclusive Deals
                        </button>
                    </h2>
                    <div id="collapse1" class="accordion-collapse collapse" aria-labelledby="heading1" data-bs-parent="#tplAccordion">
                        <div class="accordion-body">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        </div>
                    </div>
                </div>

                <div class="accordion-item mb-3 shadow-sm rounded">
                    <h2 class="accordion-header" id="heading2">
                        <button class="accordion-button collapsed d-flex align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapse2" aria-expanded="false" aria-controls="collapse2">
                            <i class="fa-solid fa-ticket me-3 text-danger"></i>
                            Enjoy Secure Flight Bookings with Protection
                        </button>
                    </h2>
                    <div id="collapse2" class="accordion-collapse collapse" aria-labelledby="heading2" data-bs-parent="#tplAccordion">
                        <div class="accordion-body">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        </div>
                    </div>
                </div>

                <div class="accordion-item mb-3 shadow-sm rounded">
                    <h2 class="accordion-header" id="heading3">
                        <button class="accordion-button collapsed d-flex align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapse3" aria-expanded="false" aria-controls="collapse3">
                            <i class="fa-solid fa-umbrella-beach me-3 text-danger"></i>
                            Holiday Options for Every Budget and Interest
                        </button>
                    </h2>
                    <div id="collapse3" class="accordion-collapse collapse" aria-labelledby="heading3" data-bs-parent="#tplAccordion">
                        <div class="accordion-body">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        </div>
                    </div>
                </div>

                <div class="accordion-item mb-3 shadow-sm rounded">
                    <h2 class="accordion-header" id="heading4">
                        <button class="accordion-button collapsed d-flex align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapse4" aria-expanded="false" aria-controls="collapse4">
                            <i class="fa-solid fa-pencil me-3 text-danger"></i>
                            Customize Your Trip with Best Combinations
                        </button>
                    </h2>
                    <div id="collapse4" class="accordion-collapse collapse" aria-labelledby="heading4" data-bs-parent="#tplAccordion">
                        <div class="accordion-body">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        </div>
                    </div>
                </div>

                <div class="accordion-item mb-3 shadow-sm rounded">
                    <h2 class="accordion-header" id="heading5">
                        <button class="accordion-button collapsed d-flex align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapse5" aria-expanded="false" aria-controls="collapse5">
                            <i class="fa-solid fa-ticket-simple me-3 text-danger"></i>
                            Skip the Ticket Queue for Monument Visits
                        </button>
                    </h2>
                    <div id="collapse5" class="accordion-collapse collapse" aria-labelledby="heading5" data-bs-parent="#tplAccordion">
                        <div class="accordion-body">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        </div>
                    </div>
                </div>

                <div class="accordion-item mb-3 shadow-sm rounded">
                    <h2 class="accordion-header" id="heading6">
                        <button class="accordion-button collapsed d-flex align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapse6" aria-expanded="false" aria-controls="collapse6">
                            <i class="fa-solid fa-tag me-3 text-danger"></i>
                            Get New Deals Every Season for Flights and Hotels
                        </button>
                    </h2>
                    <div id="collapse6" class="accordion-collapse collapse" aria-labelledby="heading6" data-bs-parent="#tplAccordion">
                        <div class="accordion-body">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        </div>
                    </div>
                </div>

                <div class="accordion-item mb-3 shadow-sm rounded">
                    <h2 class="accordion-header" id="heading7">
                        <button class="accordion-button collapsed d-flex align-items-center" type="button" data-bs-toggle="collapse" data-bs-target="#collapse7" aria-expanded="false" aria-controls="collapse7">
                            <i class="fa-solid fa-comments me-3 text-danger"></i>
                            Customer Support Backed by Millions of Satisfied Travelers
                        </button>
                    </h2>
                    <div id="collapse7" class="accordion-collapse collapse" aria-labelledby="heading7" data-bs-parent="#tplAccordion">
                        <div class="accordion-body">
                            Lorem ipsum dolor sit amet, consectetur adipiscing elit.
                        </div>
                    </div>
                </div>

            </div>
                </div>

                <!-- Right Mobile mock -->
                <div class="col-lg-6 text-center mt-5 mt-lg-0">
                    <div class="phone-frame">
                        <img src="assets/img/gallery/pic2.png" class="img-fluid">
                    </div>
                </div>
            </div>
        </section>

        <section class="testimonial-section py-5">
            <div class="container">
        
                <div class="text-center mb-4">
                    <h6 class="text-primary fw-bold">Testimonials</h6>
                    <h2 class="fw-bold">What Our Travelers Say</h2>
                    <p class="text-muted">Real experiences shared by our happy customers</p>
                </div>
        
                <div class="swiper testimonial-slider">
                    <div class="swiper-wrapper">
        
                        <!-- Slide 1 -->
                        <div class="swiper-slide">
                            <div class="testimonial-card shadow">
                                <p class="review-text">"Amazing experience! Booked our Europe trip and everything was perfectly
                                    arranged. Highly recommended!"</p>
                                <div class="d-flex align-items-center mt-4">
                                    <img src="https://randomuser.me/api/portraits/men/32.jpg" class="user-img" alt="">
                                    <div class="ms-3">
                                        <h6 class="mb-0 fw-bold">Rahul Sharma</h6>
                                        <small class="text-muted">Traveler</small>
                                    </div>
                                </div>
                            </div>
                        </div>
        
                        <!-- Slide 2 -->
                        <div class="swiper-slide">
                            <div class="testimonial-card shadow">
                                <p class="review-text">"Their support team is the best. Hotel, flight & trip plan sab kuch top
                                    class! Loved it."</p>
                                <div class="d-flex align-items-center mt-4">
                                    <img src="https://randomuser.me/api/portraits/women/44.jpg" class="user-img" alt="">
                                    <div class="ms-3">
                                        <h6 class="mb-0 fw-bold">Priya Verma</h6>
                                        <small class="text-muted">Tourist</small>
                                    </div>
                                </div>
                            </div>
                        </div>
        
                        <!-- Slide 3 -->
                        <div class="swiper-slide">
                            <div class="testimonial-card shadow">
                                <p class="review-text">"Budget friendly & premium facilities. Thank you for making our honeymoon
                                    trip memorable!"</p>
                                <div class="d-flex align-items-center mt-4">
                                    <img src="https://randomuser.me/api/portraits/men/67.jpg" class="user-img" alt="">
                                    <div class="ms-3">
                                        <h6 class="mb-0 fw-bold">Aman Gupta</h6>
                                        <small class="text-muted">Couple Trip</small>
                                    </div>
                                </div>
                            </div>
                        </div>
        
        
        
                        <!-- Slide 1 -->
                        <div class="swiper-slide">
                            <div class="testimonial-card shadow">
                                <p class="review-text">"Amazing experience! Booked our Europe trip and everything was perfectly
                                    arranged. Highly recommended!"</p>
                                <div class="d-flex align-items-center mt-4">
                                    <img src="https://randomuser.me/api/portraits/men/32.jpg" class="user-img" alt="">
                                    <div class="ms-3">
                                        <h6 class="mb-0 fw-bold">Rahul Sharma</h6>
                                        <small class="text-muted">Traveler</small>
                                    </div>
                                </div>
                            </div>
                        </div>
        
                        <!-- Slide 2 -->
                        <div class="swiper-slide">
                            <div class="testimonial-card shadow">
                                <p class="review-text">"Their support team is the best. Hotel, flight & trip plan sab kuch top
                                    class! Loved it."</p>
                                <div class="d-flex align-items-center mt-4">
                                    <img src="https://randomuser.me/api/portraits/women/44.jpg" class="user-img" alt="">
                                    <div class="ms-3">
                                        <h6 class="mb-0 fw-bold">Priya Verma</h6>
                                        <small class="text-muted">Tourist</small>
                                    </div>
                                </div>
                            </div>
                        </div>
        
                        <!-- Slide 3 -->
                        <div class="swiper-slide">
                            <div class="testimonial-card shadow">
                                <p class="review-text">"Budget friendly & premium facilities. Thank you for making our honeymoon
                                    trip memorable!"</p>
                                <div class="d-flex align-items-center mt-4">
                                    <img src="https://randomuser.me/api/portraits/men/67.jpg" class="user-img" alt="">
                                    <div class="ms-3">
                                        <h6 class="mb-0 fw-bold">Aman Gupta</h6>
                                        <small class="text-muted">Couple Trip</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
        
        
        
                </div>
        
            </div>
        </section>



        <section class="flight-routes py-4">
            <div class="container">

                <!-- Popular Flight Routes -->
                <h5 class="fw-bold mb-3">Popular Packages</h5>
                <div class="row mb-4">

                    <div class="col-md-3 col-6 route-col">
                        <p>Delhi to Mumbai Package</p>
                        <p>Delhi to Hyderabad Package</p>
                        <p>Delhi to Srinagar Package</p>
                        <p>Mumbai to Udaipur Package</p>
                    </div>

                    <div class="col-md-3 col-6 route-col">
                        <p>Delhi to Chennai Package</p>
                        <p>Bangalore to Hyderabad Package</p>
                        <p>Mumbai to Nagpur Package</p>
                        <p>Bangalore to Kochi Package</p>
                    </div>

                    <div class="col-md-3 col-6 route-col">
                        <p>Delhi to Goa Package</p>
                        <p>Mumbai to Kolkata Package</p>
                        <p>Delhi to Varanasi Package</p>
                        <p>Bangalore to Ahmedabad Package</p>
                    </div>

                    <div class="col-md-3 col-6 route-col">
                        <p>Delhi to Bangalore Package</p>
                        <p>Delhi to Pune Package</p>
                        <p>Delhi to Kolkata Package</p>
                        <p>Mumbai to Surat Package</p>
                    </div>

                    <div class="col-md-3 col-6 route-col">
                        <p>Mumbai to Chennai Package</p>
                        <p>Delhi to Jaipur Package</p>
                        <p>Chennai to Bangalore Package</p>
                    </div>

                </div>

                <!-- Popular Domestic Flight Routes -->
                <h5 class="fw-bold mb-3">Popular Domestic Package Routes</h5>
                <div class="row mb-4">

                    <div class="col-md-3 col-6 route-col">
                        <p>Shillong to Guwahati Package</p>
                        <p>Delhi to Srinagar Package</p>
                        <p>Bangalore to Hyderabad Package</p>
                        <p>Kolkata to Varanasi Package</p>
                    </div>

                    <div class="col-md-3 col-6 route-col">
                        <p>Kolkata to Silchar Package</p>
                        <p>Bangalore to Kochi Package</p>
                        <p>Bangalore to Pune Package</p>
                        <p>Delhi to Mumbai Package</p>
                    </div>

                    <div class="col-md-3 col-6 route-col">
                        <p>Delhi to Jodhpur Package</p>
                        <p>Mumbai to Udaipur Package</p>
                        <p>Dimapur to Guwahati Package</p>
                        <p>Delhi to Leh Package</p>
                    </div>

                    <div class="col-md-3 col-6 route-col">
                        <p>Vadodara to Delhi Package</p>
                        <p>Bangalore to Mangalore Package</p>
                        <p>Nagpur to Pune Package</p>
                        <p>Visakhapatnam to Chennai Package</p>
                    </div>

                    <div class="col-md-3 col-6 route-col">
                        <p>Bagdogra to Kolkata Package</p>
                        <p>Varanasi to Delhi Package</p>
                        <p>Chennai to Madurai Package</p>
                        <p>Delhi to Hyderabad Package</p>
                    </div>

                </div>

                <!-- Popular International Flight Routes -->
                <h5 class="fw-bold mb-3">Popular International Packages</h5>
                <div class="row">

                    <div class="col-md-3 col-6 route-col">
                        <p>Delhi to Zurich Package</p>
                        <p>Mumbai to Bali Package</p>
                        <p>Delhi to Bali Package</p>
                    </div>

                    <div class="col-md-3 col-6 route-col">
                        <p>Mumbai to Toronto Package</p>
                        <p>Delhi to Moscow Package</p>
                        <p>Mumbai to London Package</p>
                    </div>

                    <div class="col-md-3 col-6 route-col">
                        <p>Chennai to Dubai Package</p>
                        <p>Delhi to Colombo Package</p>
                        <p>Amritsar to Dubai Package</p>
                    </div>

                    <div class="col-md-3 col-6 route-col">
                        <p>Bangalore to Male Package</p>
                        <p>Delhi to Mauritius Package</p>
                        <p>Delhi to Vancouver Package</p>
                    </div>

                    <div class="col-md-3 col-6 route-col">
                        <p>Delhi to Phuket Package</p>
                        <p>Dubai to Ahmedabad Package</p>
                        <p>Bangalore to Bali Package</p>
                    </div>

                    <div class="col-md-3 col-6 route-col">
                        <p>Delhi to Kuwait Package</p>
                        <p>Delhi to London Package</p>
                        <p>Delhi to Melbourne Package</p>
                    </div>

                </div>

            </div>
        </section>

    </main>





<footer class="tpl-footer pt-5 pb-4 company-links">
<div class="container">

    <h5 class="fw-bold mb-3">Company Useful Links</h5>

    <!-- Tabs -->
    <ul class="nav nav-tabs company-tabs" id="companyTab" role="tablist">

        <li class="nav-item">
            <button class="nav-link active" data-bs-toggle="tab" data-bs-target="#info">
                Company Information 
                <svg class="arrow" width="10" viewBox="0 0 10 6"><path d="M1 1l4 4 4-4" stroke="black" fill="none"/></svg>
            </button>
        </li>

        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#investor">
                Investor Relations 
                <svg class="arrow" width="10" viewBox="0 0 10 6"><path d="M1 1l4 4 4-4" stroke="black" fill="none"/></svg>
            </button>
        </li>

        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#partner">
                Partner With tpl
                <svg class="arrow" width="10" viewBox="0 0 10 6"><path d="M1 1l4 4 4-4" stroke="black" fill="none"/></svg>
            </button>
        </li>

        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#business">
                tpl for Business
                <svg class="arrow" width="10" viewBox="0 0 10 6"><path d="M1 1l4 4 4-4" stroke="black" fill="none"/></svg>
            </button>
        </li>

        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#care">
                Customer Care
                <svg class="arrow" width="10" viewBox="0 0 10 6"><path d="M1 1l4 4 4-4" stroke="black" fill="none"/></svg>
            </button>
        </li>

        <li class="nav-item">
            <button class="nav-link" data-bs-toggle="tab" data-bs-target="#product">
                Product Offerings
                <svg class="arrow" width="10" viewBox="0 0 10 6"><path d="M1 1l4 4 4-4" stroke="black" fill="none"/></svg>
            </button>
        </li>

        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#career">Careers</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#notice">Cautionary Notice</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#more">More</button></li>

    </ul>

    <!-- Tab Content -->
    <div class="tab-content pt-3">

        <div class="tab-pane fade show active" id="info">
            <p>
                tpl Online, Inc is the parent company of tpl Online Limited (formerly known as tpl Online Private Limited), 
                which is based in Gurugram, India...
            </p>

            <div class="row  quick-links m-b30">
                <div class="col-6 col-md-3">More About Us</div>
                <div class="col-6 col-md-3">Leadership Team</div>
                <div class="col-6 col-md-3">Our Products</div>
                <div class="col-6 col-md-3">Awards Own</div>
                <div class="col-6 col-md-3">Customer Testimonials</div>
                <div class="col-6 col-md-3">Press Releases</div>
            </div>
        </div>

        <div class="tab-pane fade" id="investor"><p>Investor Relations data...</p></div>
        <div class="tab-pane fade" id="partner"><p>Partner With tpl info...</p></div>
        <div class="tab-pane fade" id="business"><p>Business Solutions...</p></div>
        <div class="tab-pane fade" id="care"><p>Customer Support Help...</p></div>
        <div class="tab-pane fade" id="product"><p>Our Products...</p></div>
        <div class="tab-pane fade" id="career"><p>Jobs & Careers...</p></div>
        <div class="tab-pane fade" id="notice"><p>Legal, privacy & notices...</p></div>
        <div class="tab-pane fade" id="more"><p>More options...</p></div>

    </div>

    <!-- Official Websites -->
    <h6 class="fw-bold mb-3">Our Official Websites :</h6>
    <div class="row g-4 footer-box">

        <!-- tpl -->
        <div class="col-6 col-md-3">
            <svg class="svg-logo" viewBox="0 0 100 30">
                <text x="5" y="22" font-size="18" fill="#E63946" font-weight="600">tpl</text>
            </svg>
            <p>www.tpl.com</p>
        </div>

        <!-- Adventure Nation -->
        <div class="col-6 col-md-3 ">
            <svg class="svg-logo" viewBox="0 0 160 30">
                <text x="0" y="22" font-size="14" fill="#2A9D8F">Adventure Nation</text>
            </svg>
            <p>www.adventurenation.com</p>
        </div>

        <!-- TravelGuru -->
        <div class="col-6 col-md-3">
            <svg class="svg-logo" viewBox="0 0 140 30">
                <text x="0" y="22" font-size="18" fill="#457B9D">TravelGuru</text>
            </svg>
            <p>www.travelguru.com</p>
        </div>

        <!-- Exotic Routes -->
        <div class="col-6 col-md-3">
            <svg class="svg-logo" viewBox="0 0 150 30">
                <text x="0" y="22" font-size="16" fill="#6A4C93">Exotic Routes</text>
            </svg>
            <p>www.tplexoticroutes.com</p>
        </div>

        <!-- Agents -->
        <div class="col-6 col-md-3 ">
            <svg class="svg-logo" viewBox="0 0 80 30">
                <text x="0" y="22" font-size="18" fill="#1D3557">TSI tpl</text>
            </svg>
            <p>www.tpl.com/agents</p>
        </div>
    </div>

    <!-- Social Media -->
    <h6 class="fw-bold mt-5 mb-3">Our Social Media Handles :</h6>
    <div class="row g-4 footer-box">

        <div class="col-6 col-md-2">
            <!-- FB icon -->
            <svg class="social-svg" viewBox="0 0 24 24">
                <path d="M13 3h4v4h-4v4h-4v-4h-2v-4h2v-2c0-1.3 1-2 2-2h2v4z" fill="#1877F2"/>
            </svg>
            <p>facebook.com/tpl</p>
        </div>

        <div class="col-6 col-md-2">
            <!-- LinkedIn icon -->
            <svg class="social-svg" viewBox="0 0 24 24">
                <rect width="6" height="14" x="2" y="8" fill="#0A66C2"/>
                <circle cx="5" cy="5" r="2.5" fill="#0A66C2"/>
                <rect width="6" height="14" x="10" y="8" fill="#0A66C2"/>
                <rect width="6" height="8" x="16" y="14" fill="#0A66C2"/>
            </svg>
            <p>linkedin.com/tpl</p>
        </div>

        <div class="col-6 col-md-2">
            <!-- YouTube icon -->
            <svg class="social-svg" viewBox="0 0 24 24">
                <rect x="3" y="6" width="18" height="12" rx="3" fill="#FF0000"/>
                <polygon points="10,9 16,12 10,15" fill="white"/>
            </svg>
            <p>youtube.com/tpl</p>
        </div>

        <div class="col-6 col-md-2">
            <!-- Instagram icon -->
            <svg class="social-svg" viewBox="0 0 24 24">
                <rect x="3" y="3" width="18" height="18" rx="5" stroke="#E1306C" fill="none" stroke-width="2"/>
                <circle cx="12" cy="12" r="4" stroke="#E1306C" fill="none" stroke-width="2"/>
                <circle cx="17" cy="7" r="1.3" fill="#E1306C"/>
            </svg>
            <p>instagram.com/tpl</p>
        </div>

        <div class="col-6 col-md-2">
            <!-- X (Twitter) -->
            <svg class="social-svg" viewBox="0 0 24 24">
                <path d="M4 4l16 16m0-16L4 20" stroke="black" stroke-width="2"/>
            </svg>
            <p>twitter.com/tplOfficial</p>
        </div>
    </div>

    <!-- Security & Payments -->
    <h6 class="fw-bold mt-4 mb-3">Security & Payments</h6>
    <div class="d-flex flex-wrap gap-3 payment-icons">

        <!-- Example minimal SVG -->
        <!-- <svg class="pay-svg" viewBox="0 0 80 20"><text x="5" y="15" font-size="14">VISA</text></svg>
        <svg class="pay-svg" viewBox="0 0 80 20"><text x="5" y="15" font-size="14">RUPAY</text></svg>
        <svg class="pay-svg" viewBox="0 0 80 20"><text x="5" y="15" font-size="14">AMEX</text></svg>
        <svg class="pay-svg" viewBox="0 0 80 20"><text x="5" y="15" font-size="14">MASTER</text></svg>



            <div class="payment-card  p-4">
                <h4 class="mb-3">Complete Your Payment</h4>
                <p class="amount">₹ 999</p>

                <button class="btn pay-btn w-100 mt-3">
                    Pay Now
                </button>
            </div> -->

            <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
            
            <div class="payment-section">
                <div class="container">
                    <div class="row justify-content-center align-items-center text-center">
                        <div class="col-auto">
                            <img src="assets/img/pay/img1.jpg" alt="BHIM" class="payment-icon">
                        </div>
                        <div class="col-auto">
                            <img src="assets/img/pay/img2.jpg" alt="Mastercard" class="payment-icon">
                        </div>
                        <div class="col-auto">
                            <img src="assets/img/pay/img3.jpg" alt="Amazon Pay" class="payment-icon">
                        </div>
                        <div class="col-auto">
                            <img src="assets/img/pay/img4.jpg"  alt="UPI" class="payment-icon">
                        </div>
                        <div class="col-auto">
                            <img src="assets/img/pay/img5.jpg" alt="Visa" class="payment-icon">
                        </div>
                        
                    </div>
                </div>
            </div>

    </div>

    <p class="text-center mt-4 small">© 2025 tpl Online Limited. All rights reserved.</p>

</div>
</footer>

   

<!-- Scroll Up -->
<div id="back-top" >
    <a title="Go to Top" href="#"> <i class="fas fa-level-up-alt"></i></a>
</div>

<!-- JS here -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO"
    crossorigin="anonymous"></script>
<script src="./assets/js/vendor/modernizr-3.5.0.min.js"></script>
<!-- Jquery, Popper, Bootstrap -->
<script src="./assets/js/vendor/jquery-1.12.4.min.js"></script>
<script src="./assets/js/bootstrap.min.js"></script>

<!-- Jquery Plugins, main Jquery -->	
<script src="./assets/js/plugins.js"></script>
<script src="./assets/js/main.js"></script>
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script>
var swiper = new Swiper(".offerSwiper", {
  slidesPerView:3,
  spaceBetween:20,
  loop:true,
  speed:2000,
autoplay: {
    delay: 2000,
  },
  navigation:{ nextEl:".swiper-button-next", prevEl:".swiper-button-prev"},
  breakpoints:{
    0:{slidesPerView:1},
    576:{slidesPerView:2},
    992:{slidesPerView:3},
  }
});


var swiper = new Swiper(".destinationSwiper", {
    slidesPerView: 2,
    spaceBetween: 15,
    loop:true,
      speed:2000,
autoplay: {
    delay: 2000,
  },
    breakpoints: {
        576: { slidesPerView: 3 },
        768: { slidesPerView: 4 },
        992: { slidesPerView: 5 },
        1200:{ slidesPerView: 4 }
    },
    navigation: {
        nextEl: ".swiper-button-next",
        prevEl: ".swiper-button-prev",
    },
    pagination: { el: ".swiper-pagination", clickable: true },
});

    var swiper = new Swiper(".continentalSwiper", {
        slidesPerView: 2,
        spaceBetween: 15,
        loop: true,
        speed: 2000,
      
        breakpoints: {
            576: { slidesPerView: 3 },
            768: { slidesPerView: 4 },
            992: { slidesPerView: 5 },
            1200: { slidesPerView: 6 }
        },
        navigation: {
            nextEl: ".swiper-button-next",
            prevEl: ".swiper-button-prev",
        },
        pagination: { el: ".swiper-pagination", clickable: true },
    });

var swiper = new Swiper(".testimonial-slider", {
    slidesPerView: 1,
    spaceBetween: 20,
    loop: true,
    autoplay: {
      delay: 3000,
      disableOnInteraction: false,
    },
    pagination: { el: ".swiper-pagination", clickable: true },
    navigation: { nextEl: ".swiper-button-next", prevEl: ".swiper-button-prev" },
    breakpoints: {
      768: { slidesPerView: 2 },
      992: { slidesPerView: 3 }
    }
});
</script>


</body>
</html>