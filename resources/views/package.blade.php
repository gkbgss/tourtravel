<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>tplinternational</title>
    <meta name="description" content="">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="manifest" href="site.webmanifest">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('assets/img/favicon.ico') }}">

    <!-- CSS here -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-4Q6Gf2aSP4eDXB8Miphtr37CMZZQ5oXLH2yaXMJ2w8e2ZtHTl7GptT4jmndRuHDT" crossorigin="anonymous">
    <!-- Swiper CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">

</head>
<style>
    .text-green {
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

    .bg_image {
        background-image: url('/image/ayurvadic.jpg');
        background-repeat: no-repeat;
        background-size: cover;
        height: 400px;
    }

    #navigation {
        display: flex;
        gap: 2px;
        /* adjust space between items */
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
                    <img width="130" class="img-fluid" src= "{{ asset('assets/img/logo/logo.png') }}" alt="">
                </div>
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
                                <a href="index.html"><img width="130" class="img-fluid"
                                        src="assets/img/logo/logo.png" alt=""></a>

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
                                    <a href="javascript:void(0)" class="btn header-btn text-white"
                                        style="font-weight: 600; font-size:18px">Login / Signup</a>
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




     @php
    // Default banner image
    $defaultBanner = 'assets/img/back4.jpg';

    // Resolve continent safely
    $continentData = null;

    if (isset($continent)) {
        if ($continent instanceof \Illuminate\Support\Collection) {
            $continentData = $continent->first();
        } else {
            $continentData = $continent;
        }
    }

    $bannerImage = !empty($continentData?->back_image)
        ? asset($continentData->back_image)
        : asset($defaultBanner);

    $continentName = $continentData?->name ?? 'Tour';
@endphp



<div class="main_banner" style="background-image: url('{{ $bannerImage }}');">
    <div class="asia-tour-banner">
        <div class="container">
            <div class="banner-content text-center">

                <h1>{{ $continentName }} Tour Packages</h1>

                <p>
                    Best Deals on {{ $continentName }} Tours | Custom & Fixed Packages
                </p>

                <div class="banner-buttons d-flex flex-column flex-sm-row gap-3 justify-content-center">

                    <a href="tel:+919999999999" class="btn call-btn">
                        <i class="fa-solid fa-phone"></i> Call Now
                    </a>

                    <a href="https://wa.me/919999999999"
                       target="_blank"
                       class="btn whatsapp-btn">
                        <i class="fa-brands fa-whatsapp"></i> WhatsApp Enquiry
                    </a>

                </div>

            </div>
        </div>
    </div>
</div>


        <section class="destination-tabs">
            <div class="container-fluid">

                <!-- TABS -->
                {{-- <ul class="nav nav-pills destination-nav mb-3" role="tablist">

                    <li class="nav-item">
                        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#tab-thailand"
                            type="button">
                            Thailand
                        </button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-bali">Bali</button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-dubai">Dubai</button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="pill"
                            data-bs-target="#tab-singapore">Singapore</button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-malaysia">Malaysia</button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-vietnam">Vietnam</button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-srilanka">Sri
                            Lanka</button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="pill"
                            data-bs-target="#tab-maldives">Maldives</button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-nepal">Nepal</button>
                    </li>

                    <li class="nav-item">
                        <button class="nav-link" data-bs-toggle="pill" data-bs-target="#tab-bhutan">Bhutan</button>
                    </li>

                </ul> --}}
                <ul class="nav nav-pills destination-nav mb-3" role="tablist">
                   <li class="nav-item">
                        <button class="nav-link active" type="button" data-country-id="all">
                            All
                        </button>
                    </li>

                      @if(isset($filterType) && $filterType === 'state')
                             @foreach ($listings->pluck('state')->unique() as $state)
                                <li class="nav-item">
                                    <button
                                        class="nav-link"
                                        type="button"
                                        data-state="{{ $state }}">
                                        {{ $state }}
                                    </button>
                                </li>
                            @endforeach
                      @else
                             @foreach ($places as $index => $place)
                                <li class="nav-item">
                                    <button
                                        class="nav-link "
                                        type="button"
                                        data-country-id="{{ $place->id }}">
                                        {{ $place->name }}
                                    </button>
                                </li>
                            @endforeach
                            @foreach($subThemes as $index => $subTheme)
                                <li class="nav-item">
                                    <button
                                        class="nav-link "
                                        data-subtheme="{{ $subTheme->id }}">
                                        {{ $subTheme->name }}
                                    </button>
                                </li>
                            @endforeach
                      @endif

                   
                   


                </ul>
                <ul class="nav nav-pills state-nav mb-4 d-none" id="stateTabs">
                    {{-- states will be injected by JS --}}
                </ul>
                

                <!-- TAB CONTENT -->
                <div class="tab-content destination-content">

                    <div class="tab-pane fade show active" id="tab-thailand">
                        <div class="featured-asia">
                            <div class="container-fluid">
                                <div class="row gx-4">

                                    <!-- LEFT FILTER -->
                                    <aside class="col-xl-3 col-lg-4">
                                        <div class="filter-panel">
                                            <div class="filter-group">
                                                <label>Country</label>
                                                <select class="form-select">
                                                    <option>Thailand</option>
                                                </select>
                                            </div>

                                            <div class="filter-group">
                                                <label>Budget Range</label>
                                                <div class="d-flex g-5 align-items-center">
                                                    <div class="slidecontainer">
                                                        <input type="range" min="1" max="100"
                                                            value="50">
                                                    </div>
                                                    <small>₹100,000+</small>
                                                </div>
                                            </div>


                                            <label>duration</label>
                                            <ul class="nav nav-tabs duration" id="myTab" role="tablist">

                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active" id="home-tab"
                                                        data-bs-toggle="tab" data-bs-target="#home" type="button"
                                                        role="tab">
                                                        3 - 5 Days
                                                    </button>
                                                </li>

                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab"
                                                        data-bs-target="#profile" type="button" role="tab">
                                                        9 days
                                                    </button>
                                                </li>


                                            </ul>



                                            <div class="tab-content border border-top-0 " id="myTabContent">
                                                <div class="tab-pane fade show active" id="home"
                                                    role="tabpanel">
                                                    <div class="filter-group">
                                                        <label>Theme</label>
                                                        <div class="form-check"><input type="checkbox"> Honeymoon
                                                        </div>
                                                        <div class="form-check"><input type="checkbox"> Family</div>
                                                        <div class="form-check"><input type="checkbox"> Adventure
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="tab-pane fade" id="profile" role="tabpanel">
                                                    <div class="filter-group">
                                                        <label>Theme</label>
                                                        <div class="form-check"><input type="checkbox"> Honeymoon
                                                        </div>
                                                        <div class="form-check"><input type="checkbox"> Family</div>
                                                        <div class="form-check"><input type="checkbox"> Adventure
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="filter-group flight">
                                                <input type="checkbox" checked> Include Flights
                                            </div>
                                        </div>
                                    </aside>

                                    <!-- RIGHT CONTENT -->
                                    <div class="col-xl-9 col-lg-8">
                                        <div class="top-head d-flex  align-items-center">
                                            <h4>Featured {{ $continentName }} Packages</h4>
                                            <span class="tag">Top Selling</span>
                                        </div>

                                       <div class="row g-4" id="listingWrapper">
                                            @forelse($listings as $item)
                                                <div class="col-md-4 listing-item"
                                                    data-country-id="{{ $item->country_id }}"
                                                    data-subtheme-id="{{ $item->sub_theme_id }}"
                                                    data-state="{{$item->state}}">

                                                    <div class="pkg-card">

                                                        @if ($item->discount)
                                                            <span class="badge blue">
                                                                {{ round($item->discount) }}% OFF
                                                            </span>
                                                        @endif

                                                        <img src="{{ asset($item->main_image) }}" alt="{{ $item->name }}">

                                                        <div class="body">
                                                            <h6>{{ $item->name }}</h6>

                                                            <p>
                                                                {{ optional($item->country)->name }}
                                                                · {{ optional($item->theme)->name }}
                                                            </p>

                                                            <div class="price">
                                                                Starting from
                                                                <strong>₹{{ number_format($item->price) }}</strong>
                                                            </div>

                                                            <a href="#" class="btn green">View Details</a>

                                                            @if ($item->compare_price)
                                                                <div class="note">
                                                                    Including ₹{{ number_format($item->compare_price) }}
                                                                </div>
                                                            @endif
                                                        </div>

                                                    </div>
                                                </div>
                                            @empty
                                                <div class="col-12 text-center">
                                                    <p>No packages found.</p>
                                                </div>
                                            @endforelse

                                        </div>




                                    </div>
                                </div>
                                <!-- BOTTOM GRID -->
                                <div class="row g-3 mt-4 mb-5">
                                   <div class="col-md-3">
                                        <a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url('{{ asset('assets/img/holiday-package/img2.jpg') }}')">
                                                Thailand Beaches
                                            </div>
                                        </a>
                                    </div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url('{{ asset('assets/img/holiday-package/img2.jpg') }}')">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url('{{ asset('assets/img/holiday-package/img3.jpg') }}')">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url('{{ asset('assets/img/holiday-package/img4.jpg') }}')">
                                                Thailand Beaches</div>
                                        </a></div>
                                </div>

                                <div class="top-head d-flex  align-items-center">
                                    <h4>Featured Asia Packages</h4>
                                    <span class="tag">Top Selling</span>
                                </div>
                                <div class="row g-3 mt-4">
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url('{{ asset('assets/img/holiday-package/img5.jpg') }}')">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url('{{ asset('assets/img/holiday-package/img6.jpg') }}')">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url('{{ asset('assets/img/holiday-package/img7.jpg') }}')">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url('{{ asset('assets/img/holiday-package/img8.jpg') }}')">
                                                Thailand Beaches</div>
                                        </a></div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="tab-bali">
                        <div class="featured-asia">
                            <div class="container-fluid">
                                <div class="row gx-4">

                                    <!-- LEFT FILTER -->
                                    <aside class="col-xl-3 col-lg-4">
                                        <div class="filter-panel">
                                            <div class="filter-group">
                                                <label>Country</label>
                                                <select class="form-select">
                                                    <option>Thailand</option>
                                                </select>
                                            </div>

                                            <div class="filter-group">
                                                <label>Budget Range</label>
                                                <div class="d-flex g-5 align-items-center">
                                                    <div class="slidecontainer">
                                                        <input type="range" min="1" max="100"
                                                            value="50">
                                                    </div>
                                                    <small>₹100,000+</small>
                                                </div>
                                            </div>


                                            <label>duration</label>
                                            <ul class="nav nav-tabs duration" id="myTab" role="tablist">

                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active" id="home-tab"
                                                        data-bs-toggle="tab" data-bs-target="#home" type="button"
                                                        role="tab">
                                                        3 - 5 Days
                                                    </button>
                                                </li>

                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab"
                                                        data-bs-target="#profile" type="button" role="tab">
                                                        9 days
                                                    </button>
                                                </li>


                                            </ul>



                                            <div class="tab-content border border-top-0 " id="myTabContent">
                                                <div class="tab-pane fade show active" id="home"
                                                    role="tabpanel">
                                                    <div class="filter-group">
                                                        <label>Theme</label>
                                                        <div class="form-check"><input type="checkbox"> Honeymoon
                                                        </div>
                                                        <div class="form-check"><input type="checkbox"> Family</div>
                                                        <div class="form-check"><input type="checkbox"> Adventure
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="tab-pane fade" id="profile" role="tabpanel">
                                                    <div class="filter-group">
                                                        <label>Theme</label>
                                                        <div class="form-check"><input type="checkbox"> Honeymoon
                                                        </div>
                                                        <div class="form-check"><input type="checkbox"> Family</div>
                                                        <div class="form-check"><input type="checkbox"> Adventure
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>




                                            <div class="filter-group flight">
                                                <input type="checkbox" checked> Include Flights
                                            </div>
                                        </div>
                                    </aside>

                                    <!-- RIGHT CONTENT -->
                                    <div class="col-xl-9 col-lg-8">
                                        <div class="top-head d-flex  align-items-center">
                                            <h4>Featured Asia Packages</h4>
                                            <span class="tag">Top Selling</span>
                                        </div>

                                        <div class="row g-4">
                                            <!-- CARD -->
                                            <div class="col-md-4">
                                                <div class="pkg-card">
                                                    <span class="badge blue">BESTSELLER</span>
                                                    <img src="assets/img/holiday-package/img2.jpg" alt="thailand">
                                                    <div class="body">
                                                        <h6>6N Thailand Delight</h6>
                                                        <p>Phi Phi · Safari · Cruise</p>
                                                        <div class="price">Starting from <strong>₹52,499</strong>
                                                        </div>
                                                        <button class="btn green">View Details</button>
                                                        <div class="note">Including ₹10,999 | ₹1,00,990+</div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="pkg-card">
                                                    <span class="badge sky">Honeymoon</span>
                                                    <img src="assets/img/holiday-package/img3.jpg" alt="thailand">
                                                    <div class="body">
                                                        <h6>5N Bali Honeymoon</h6>
                                                        <p>Ubud · Kuta · Cruise</p>
                                                        <div class="price">Starting from <strong>₹47,999</strong>
                                                        </div>
                                                        <button class="btn green">View Details</button>
                                                        <div class="note">Including ₹9,999 | ₹77,999</div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="pkg-card">
                                                    <img src="assets/img/holiday-package/img4.jpg" alt="thailand">
                                                    <div class="body">
                                                        <h6>7N Dubai Adventure</h6>
                                                        <p>City Tour · Safari · Cruise</p>
                                                        <div class="price">Starting from <strong>₹84,499</strong>
                                                        </div>
                                                        <button class="btn blue">View Package</button>
                                                        <div class="note">Including ₹18,999</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                                <!-- BOTTOM GRID -->
                                <div class="row g-3 mt-4 mb-5">
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(./assets/img/holiday-package/img1.jpg)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(./assets/img/holiday-package/img2.jpg)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(./assets/img/holiday-package/img3.jpg)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(./assets/img/holiday-package/img4.jpg)">
                                                Thailand Beaches</div>
                                        </a></div>
                                </div>

                                <div class="top-head d-flex  align-items-center">
                                    <h4>Featured Asia Packages</h4>
                                    <span class="tag">Top Selling</span>
                                </div>
                                <div class="row g-3 mt-4">
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(./assets/img/holiday-package/img5.jpg)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(./assets/img/holiday-package/img6.jpg)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(./assets/img/holiday-package/img7.jpg)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(./assets/img/holiday-package/img8.jpg)">
                                                Thailand Beaches</div>
                                        </a></div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="tab-dubai">
                        <div class="featured-asia">
                            <div class="container-fluid">
                                <div class="row gx-4">

                                    <!-- LEFT FILTER -->
                                    <aside class="col-xl-3 col-lg-4">
                                        <div class="filter-panel">
                                            <div class="filter-group">
                                                <label>Country</label>
                                                <select class="form-select">
                                                    <option>Thailand</option>
                                                </select>
                                            </div>

                                            <div class="filter-group">
                                                <label>Budget Range</label>
                                                <div class="d-flex g-5 align-items-center">
                                                    <div class="slidecontainer">
                                                        <input type="range" min="1" max="100"
                                                            value="50">
                                                    </div>
                                                    <small>₹100,000+</small>
                                                </div>
                                            </div>


                                            <label>duration</label>
                                            <ul class="nav nav-tabs duration" id="myTab" role="tablist">

                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active" id="home-tab"
                                                        data-bs-toggle="tab" data-bs-target="#home" type="button"
                                                        role="tab">
                                                        3 - 5 Days
                                                    </button>
                                                </li>

                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab"
                                                        data-bs-target="#profile" type="button" role="tab">
                                                        9 days
                                                    </button>
                                                </li>


                                            </ul>



                                            <div class="tab-content border border-top-0 " id="myTabContent">
                                                <div class="tab-pane fade show active" id="home"
                                                    role="tabpanel">
                                                    <div class="filter-group">
                                                        <label>Theme</label>
                                                        <div class="form-check"><input type="checkbox"> Honeymoon
                                                        </div>
                                                        <div class="form-check"><input type="checkbox"> Family</div>
                                                        <div class="form-check"><input type="checkbox"> Adventure
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="tab-pane fade" id="profile" role="tabpanel">
                                                    <div class="filter-group">
                                                        <label>Theme</label>
                                                        <div class="form-check"><input type="checkbox"> Honeymoon
                                                        </div>
                                                        <div class="form-check"><input type="checkbox"> Family</div>
                                                        <div class="form-check"><input type="checkbox"> Adventure
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>




                                            <div class="filter-group flight">
                                                <input type="checkbox" checked> Include Flights
                                            </div>
                                        </div>
                                    </aside>

                                    <!-- RIGHT CONTENT -->
                                    <div class="col-xl-9 col-lg-8">
                                        <div class="top-head d-flex  align-items-center">
                                            <h4>Featured Asia Packages</h4>
                                            <span class="tag">Top Selling</span>
                                        </div>

                                        <div class="row g-4">
                                            <!-- CARD -->
                                            <div class="col-md-4">
                                                <div class="pkg-card">
                                                    <span class="badge blue">BESTSELLER</span>
                                                    <img src="assets/img/holiday-package/img5.jpg" alt="thailand">
                                                    <div class="body">
                                                        <h6>6N Thailand Delight</h6>
                                                        <p>Phi Phi · Safari · Cruise</p>
                                                        <div class="price">Starting from <strong>₹52,499</strong>
                                                        </div>
                                                        <button class="btn green">View Details</button>
                                                        <div class="note">Including ₹10,999 | ₹1,00,990+</div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="pkg-card">
                                                    <span class="badge sky">Honeymoon</span>
                                                    <img src="assets/img/holiday-package/img6.jpg" alt="thailand">
                                                    <div class="body">
                                                        <h6>5N Bali Honeymoon</h6>
                                                        <p>Ubud · Kuta · Cruise</p>
                                                        <div class="price">Starting from <strong>₹47,999</strong>
                                                        </div>
                                                        <button class="btn green">View Details</button>
                                                        <div class="note">Including ₹9,999 | ₹77,999</div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="pkg-card">
                                                    <img src="assets/img/holiday-package/img7.jpg" alt="thailand">
                                                    <div class="body">
                                                        <h6>7N Dubai Adventure</h6>
                                                        <p>City Tour · Safari · Cruise</p>
                                                        <div class="price">Starting from <strong>₹84,499</strong>
                                                        </div>
                                                        <button class="btn blue">View Package</button>
                                                        <div class="note">Including ₹18,999</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                                <!-- BOTTOM GRID -->
                                <div class="row g-3 mt-4 mb-5">
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(./assets/img/holiday-package/img1.jpg)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(./assets/img/holiday-package/img2.jpg)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(./assets/img/holiday-package/img3.jpg)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(./assets/img/holiday-package/img4.jpg)">
                                                Thailand Beaches</div>
                                        </a></div>
                                </div>

                                <div class="top-head d-flex  align-items-center">
                                    <h4>Featured Asia Packages</h4>
                                    <span class="tag">Top Selling</span>
                                </div>
                                <div class="row g-3 mt-4">
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(./assets/img/holiday-package/img5.jpg)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(./assets/img/holiday-package/img6.jpg)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(./assets/img/holiday-package/img7.jpg)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(./assets/img/holiday-package/img8.jpg)">
                                                Thailand Beaches</div>
                                        </a></div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="tab-singapore">
                        <div class="featured-asia">
                            <div class="container-fluid">
                                <div class="row gx-4">

                                    <!-- LEFT FILTER -->
                                    <aside class="col-xl-3 col-lg-4">
                                        <div class="filter-panel">
                                            <div class="filter-group">
                                                <label>Country</label>
                                                <select class="form-select">
                                                    <option>Thailand</option>
                                                </select>
                                            </div>

                                            <div class="filter-group">
                                                <label>Budget Range</label>
                                                <div class="d-flex g-5 align-items-center">
                                                    <div class="slidecontainer">
                                                        <input type="range" min="1" max="100"
                                                            value="50">
                                                    </div>
                                                    <small>₹100,000+</small>
                                                </div>
                                            </div>


                                            <label>duration</label>
                                            <ul class="nav nav-tabs duration" id="myTab" role="tablist">

                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active" id="home-tab"
                                                        data-bs-toggle="tab" data-bs-target="#home" type="button"
                                                        role="tab">
                                                        3 - 5 Days
                                                    </button>
                                                </li>

                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab"
                                                        data-bs-target="#profile" type="button" role="tab">
                                                        9 days
                                                    </button>
                                                </li>


                                            </ul>



                                            <div class="tab-content border border-top-0 " id="myTabContent">
                                                <div class="tab-pane fade show active" id="home"
                                                    role="tabpanel">
                                                    <div class="filter-group">
                                                        <label>Theme</label>
                                                        <div class="form-check"><input type="checkbox"> Honeymoon
                                                        </div>
                                                        <div class="form-check"><input type="checkbox"> Family</div>
                                                        <div class="form-check"><input type="checkbox"> Adventure
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="tab-pane fade" id="profile" role="tabpanel">
                                                    <div class="filter-group">
                                                        <label>Theme</label>
                                                        <div class="form-check"><input type="checkbox"> Honeymoon
                                                        </div>
                                                        <div class="form-check"><input type="checkbox"> Family</div>
                                                        <div class="form-check"><input type="checkbox"> Adventure
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>




                                            <div class="filter-group flight">
                                                <input type="checkbox" checked> Include Flights
                                            </div>
                                        </div>
                                    </aside>

                                    <!-- RIGHT CONTENT -->
                                    <div class="col-xl-9 col-lg-8">
                                        <div class="top-head d-flex  align-items-center">
                                            <h4>Featured Asia Packages</h4>
                                            <span class="tag">Top Selling</span>
                                        </div>

                                        <div class="row g-4">
                                            <!-- CARD -->
                                            <div class="col-md-4">
                                                <div class="pkg-card">
                                                    <span class="badge blue">BESTSELLER</span>
                                                    <img
                                                        src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e">
                                                    <div class="body">
                                                        <h6>6N Thailand Delight</h6>
                                                        <p>Phi Phi · Safari · Cruise</p>
                                                        <div class="price">Starting from <strong>₹52,499</strong>
                                                        </div>
                                                        <button class="btn green">View Details</button>
                                                        <div class="note">Including ₹10,999 | ₹1,00,990+</div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="pkg-card">
                                                    <span class="badge sky">Honeymoon</span>
                                                    <img
                                                        src="https://images.unsplash.com/photo-1501785888041-af3ef285b470">
                                                    <div class="body">
                                                        <h6>5N Bali Honeymoon</h6>
                                                        <p>Ubud · Kuta · Cruise</p>
                                                        <div class="price">Starting from <strong>₹47,999</strong>
                                                        </div>
                                                        <button class="btn green">View Details</button>
                                                        <div class="note">Including ₹9,999 | ₹77,999</div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="pkg-card">
                                                    <img
                                                        src="https://images.unsplash.com/photo-1512453979798-5ea266f8880c">
                                                    <div class="body">
                                                        <h6>7N Dubai Adventure</h6>
                                                        <p>City Tour · Safari · Cruise</p>
                                                        <div class="price">Starting from <strong>₹84,499</strong>
                                                        </div>
                                                        <button class="btn blue">View Package</button>
                                                        <div class="note">Including ₹18,999</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                                <!-- BOTTOM GRID -->
                                <div class="row g-3 mt-4 mb-5">
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                </div>

                                <div class="top-head d-flex  align-items-center">
                                    <h4>Featured Asia Packages</h4>
                                    <span class="tag">Top Selling</span>
                                </div>
                                <div class="row g-3 mt-4">
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="tab-malaysia">
                        <div class="featured-asia">
                            <div class="container-fluid">
                                <div class="row gx-4">

                                    <!-- LEFT FILTER -->
                                    <aside class="col-xl-3 col-lg-4">
                                        <div class="filter-panel">
                                            <div class="filter-group">
                                                <label>Country</label>
                                                <select class="form-select">
                                                    <option>Thailand</option>
                                                </select>
                                            </div>

                                            <div class="filter-group">
                                                <label>Budget Range</label>
                                                <div class="d-flex g-5 align-items-center">
                                                    <div class="slidecontainer">
                                                        <input type="range" min="1" max="100"
                                                            value="50">
                                                    </div>
                                                    <small>₹100,000+</small>
                                                </div>
                                            </div>


                                            <label>duration</label>
                                            <ul class="nav nav-tabs duration" id="myTab" role="tablist">

                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active" id="home-tab"
                                                        data-bs-toggle="tab" data-bs-target="#home" type="button"
                                                        role="tab">
                                                        3 - 5 Days
                                                    </button>
                                                </li>

                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab"
                                                        data-bs-target="#profile" type="button" role="tab">
                                                        9 days
                                                    </button>
                                                </li>


                                            </ul>



                                            <div class="tab-content border border-top-0 " id="myTabContent">
                                                <div class="tab-pane fade show active" id="home"
                                                    role="tabpanel">
                                                    <div class="filter-group">
                                                        <label>Theme</label>
                                                        <div class="form-check"><input type="checkbox"> Honeymoon
                                                        </div>
                                                        <div class="form-check"><input type="checkbox"> Family</div>
                                                        <div class="form-check"><input type="checkbox"> Adventure
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="tab-pane fade" id="profile" role="tabpanel">
                                                    <div class="filter-group">
                                                        <label>Theme</label>
                                                        <div class="form-check"><input type="checkbox"> Honeymoon
                                                        </div>
                                                        <div class="form-check"><input type="checkbox"> Family</div>
                                                        <div class="form-check"><input type="checkbox"> Adventure
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>




                                            <div class="filter-group flight">
                                                <input type="checkbox" checked> Include Flights
                                            </div>
                                        </div>
                                    </aside>

                                    <!-- RIGHT CONTENT -->
                                    <div class="col-xl-9 col-lg-8">
                                        <div class="top-head d-flex  align-items-center">
                                            <h4>Featured Asia Packages</h4>
                                            <span class="tag">Top Selling</span>
                                        </div>

                                        <div class="row g-4">
                                            <!-- CARD -->
                                            <div class="col-md-4">
                                                <div class="pkg-card">
                                                    <span class="badge blue">BESTSELLER</span>
                                                    <img
                                                        src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e">
                                                    <div class="body">
                                                        <h6>6N Thailand Delight</h6>
                                                        <p>Phi Phi · Safari · Cruise</p>
                                                        <div class="price">Starting from <strong>₹52,499</strong>
                                                        </div>
                                                        <button class="btn green">View Details</button>
                                                        <div class="note">Including ₹10,999 | ₹1,00,990+</div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="pkg-card">
                                                    <span class="badge sky">Honeymoon</span>
                                                    <img
                                                        src="https://images.unsplash.com/photo-1501785888041-af3ef285b470">
                                                    <div class="body">
                                                        <h6>5N Bali Honeymoon</h6>
                                                        <p>Ubud · Kuta · Cruise</p>
                                                        <div class="price">Starting from <strong>₹47,999</strong>
                                                        </div>
                                                        <button class="btn green">View Details</button>
                                                        <div class="note">Including ₹9,999 | ₹77,999</div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="pkg-card">
                                                    <img
                                                        src="https://images.unsplash.com/photo-1512453979798-5ea266f8880c">
                                                    <div class="body">
                                                        <h6>7N Dubai Adventure</h6>
                                                        <p>City Tour · Safari · Cruise</p>
                                                        <div class="price">Starting from <strong>₹84,499</strong>
                                                        </div>
                                                        <button class="btn blue">View Package</button>
                                                        <div class="note">Including ₹18,999</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                                <!-- BOTTOM GRID -->
                                <div class="row g-3 mt-4 mb-5">
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                </div>

                                <div class="top-head d-flex  align-items-center">
                                    <h4>Featured Asia Packages</h4>
                                    <span class="tag">Top Selling</span>
                                </div>
                                <div class="row g-3 mt-4">
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="tab-vietnam">
                        <div class="featured-asia">
                            <div class="container-fluid">
                                <div class="row gx-4">

                                    <!-- LEFT FILTER -->
                                    <aside class="col-xl-3 col-lg-4">
                                        <div class="filter-panel">
                                            <div class="filter-group">
                                                <label>Country</label>
                                                <select class="form-select">
                                                    <option>Thailand</option>
                                                </select>
                                            </div>

                                            <div class="filter-group">
                                                <label>Budget Range</label>
                                                <div class="d-flex g-5 align-items-center">
                                                    <div class="slidecontainer">
                                                        <input type="range" min="1" max="100"
                                                            value="50">
                                                    </div>
                                                    <small>₹100,000+</small>
                                                </div>
                                            </div>


                                            <label>duration</label>
                                            <ul class="nav nav-tabs duration" id="myTab" role="tablist">

                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active" id="home-tab"
                                                        data-bs-toggle="tab" data-bs-target="#home" type="button"
                                                        role="tab">
                                                        3 - 5 Days
                                                    </button>
                                                </li>

                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab"
                                                        data-bs-target="#profile" type="button" role="tab">
                                                        9 days
                                                    </button>
                                                </li>


                                            </ul>



                                            <div class="tab-content border border-top-0 " id="myTabContent">
                                                <div class="tab-pane fade show active" id="home"
                                                    role="tabpanel">
                                                    <div class="filter-group">
                                                        <label>Theme</label>
                                                        <div class="form-check"><input type="checkbox"> Honeymoon
                                                        </div>
                                                        <div class="form-check"><input type="checkbox"> Family</div>
                                                        <div class="form-check"><input type="checkbox"> Adventure
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="tab-pane fade" id="profile" role="tabpanel">
                                                    <div class="filter-group">
                                                        <label>Theme</label>
                                                        <div class="form-check"><input type="checkbox"> Honeymoon
                                                        </div>
                                                        <div class="form-check"><input type="checkbox"> Family</div>
                                                        <div class="form-check"><input type="checkbox"> Adventure
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>




                                            <div class="filter-group flight">
                                                <input type="checkbox" checked> Include Flights
                                            </div>
                                        </div>
                                    </aside>

                                    <!-- RIGHT CONTENT -->
                                    <div class="col-xl-9 col-lg-8">
                                        <div class="top-head d-flex  align-items-center">
                                            <h4>Featured Asia Packages</h4>
                                            <span class="tag">Top Selling</span>
                                        </div>

                                        <div class="row g-4">
                                            <!-- CARD -->
                                            <div class="col-md-4">
                                                <div class="pkg-card">
                                                    <span class="badge blue">BESTSELLER</span>
                                                    <img
                                                        src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e">
                                                    <div class="body">
                                                        <h6>6N Thailand Delight</h6>
                                                        <p>Phi Phi · Safari · Cruise</p>
                                                        <div class="price">Starting from <strong>₹52,499</strong>
                                                        </div>
                                                        <button class="btn green">View Details</button>
                                                        <div class="note">Including ₹10,999 | ₹1,00,990+</div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="pkg-card">
                                                    <span class="badge sky">Honeymoon</span>
                                                    <img
                                                        src="https://images.unsplash.com/photo-1501785888041-af3ef285b470">
                                                    <div class="body">
                                                        <h6>5N Bali Honeymoon</h6>
                                                        <p>Ubud · Kuta · Cruise</p>
                                                        <div class="price">Starting from <strong>₹47,999</strong>
                                                        </div>
                                                        <button class="btn green">View Details</button>
                                                        <div class="note">Including ₹9,999 | ₹77,999</div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="pkg-card">
                                                    <img
                                                        src="https://images.unsplash.com/photo-1512453979798-5ea266f8880c">
                                                    <div class="body">
                                                        <h6>7N Dubai Adventure</h6>
                                                        <p>City Tour · Safari · Cruise</p>
                                                        <div class="price">Starting from <strong>₹84,499</strong>
                                                        </div>
                                                        <button class="btn blue">View Package</button>
                                                        <div class="note">Including ₹18,999</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                                <!-- BOTTOM GRID -->
                                <div class="row g-3 mt-4 mb-5">
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                </div>

                                <div class="top-head d-flex  align-items-center">
                                    <h4>Featured Asia Packages</h4>
                                    <span class="tag">Top Selling</span>
                                </div>
                                <div class="row g-3 mt-4">
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="tab-srilanka">
                        <div class="featured-asia">
                            <div class="container-fluid">
                                <div class="row gx-4">

                                    <!-- LEFT FILTER -->
                                    <aside class="col-xl-3 col-lg-4">
                                        <div class="filter-panel">
                                            <div class="filter-group">
                                                <label>Country</label>
                                                <select class="form-select">
                                                    <option>Thailand</option>
                                                </select>
                                            </div>

                                            <div class="filter-group">
                                                <label>Budget Range</label>
                                                <div class="d-flex g-5 align-items-center">
                                                    <div class="slidecontainer">
                                                        <input type="range" min="1" max="100"
                                                            value="50">
                                                    </div>
                                                    <small>₹100,000+</small>
                                                </div>
                                            </div>


                                            <label>duration</label>
                                            <ul class="nav nav-tabs duration" id="myTab" role="tablist">

                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active" id="home-tab"
                                                        data-bs-toggle="tab" data-bs-target="#home" type="button"
                                                        role="tab">
                                                        3 - 5 Days
                                                    </button>
                                                </li>

                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab"
                                                        data-bs-target="#profile" type="button" role="tab">
                                                        9 days
                                                    </button>
                                                </li>


                                            </ul>



                                            <div class="tab-content border border-top-0 " id="myTabContent">
                                                <div class="tab-pane fade show active" id="home"
                                                    role="tabpanel">
                                                    <div class="filter-group">
                                                        <label>Theme</label>
                                                        <div class="form-check"><input type="checkbox"> Honeymoon
                                                        </div>
                                                        <div class="form-check"><input type="checkbox"> Family</div>
                                                        <div class="form-check"><input type="checkbox"> Adventure
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="tab-pane fade" id="profile" role="tabpanel">
                                                    <div class="filter-group">
                                                        <label>Theme</label>
                                                        <div class="form-check"><input type="checkbox"> Honeymoon
                                                        </div>
                                                        <div class="form-check"><input type="checkbox"> Family</div>
                                                        <div class="form-check"><input type="checkbox"> Adventure
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>




                                            <div class="filter-group flight">
                                                <input type="checkbox" checked> Include Flights
                                            </div>
                                        </div>
                                    </aside>

                                    <!-- RIGHT CONTENT -->
                                    <div class="col-xl-9 col-lg-8">
                                        <div class="top-head d-flex  align-items-center">
                                            <h4>Featured Asia Packages</h4>
                                            <span class="tag">Top Selling</span>
                                        </div>

                                        <div class="row g-4">
                                            <!-- CARD -->
                                            <div class="col-md-4">
                                                <div class="pkg-card">
                                                    <span class="badge blue">BESTSELLER</span>
                                                    <img
                                                        src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e">
                                                    <div class="body">
                                                        <h6>6N Thailand Delight</h6>
                                                        <p>Phi Phi · Safari · Cruise</p>
                                                        <div class="price">Starting from <strong>₹52,499</strong>
                                                        </div>
                                                        <button class="btn green">View Details</button>
                                                        <div class="note">Including ₹10,999 | ₹1,00,990+</div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="pkg-card">
                                                    <span class="badge sky">Honeymoon</span>
                                                    <img
                                                        src="https://images.unsplash.com/photo-1501785888041-af3ef285b470">
                                                    <div class="body">
                                                        <h6>5N Bali Honeymoon</h6>
                                                        <p>Ubud · Kuta · Cruise</p>
                                                        <div class="price">Starting from <strong>₹47,999</strong>
                                                        </div>
                                                        <button class="btn green">View Details</button>
                                                        <div class="note">Including ₹9,999 | ₹77,999</div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="pkg-card">
                                                    <img
                                                        src="https://images.unsplash.com/photo-1512453979798-5ea266f8880c">
                                                    <div class="body">
                                                        <h6>7N Dubai Adventure</h6>
                                                        <p>City Tour · Safari · Cruise</p>
                                                        <div class="price">Starting from <strong>₹84,499</strong>
                                                        </div>
                                                        <button class="btn blue">View Package</button>
                                                        <div class="note">Including ₹18,999</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                                <!-- BOTTOM GRID -->
                                <div class="row g-3 mt-4 mb-5">
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                </div>

                                <div class="top-head d-flex  align-items-center">
                                    <h4>Featured Asia Packages</h4>
                                    <span class="tag">Top Selling</span>
                                </div>
                                <div class="row g-3 mt-4">
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="tab-maldives">
                        <div class="featured-asia">
                            <div class="container-fluid">
                                <div class="row gx-4">

                                    <!-- LEFT FILTER -->
                                    <aside class="col-xl-3 col-lg-4">
                                        <div class="filter-panel">
                                            <div class="filter-group">
                                                <label>Country</label>
                                                <select class="form-select">
                                                    <option>Thailand</option>
                                                </select>
                                            </div>

                                            <div class="filter-group">
                                                <label>Budget Range</label>
                                                <div class="d-flex g-5 align-items-center">
                                                    <div class="slidecontainer">
                                                        <input type="range" min="1" max="100"
                                                            value="50">
                                                    </div>
                                                    <small>₹100,000+</small>
                                                </div>
                                            </div>


                                            <label>duration</label>
                                            <ul class="nav nav-tabs duration" id="myTab" role="tablist">

                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active" id="home-tab"
                                                        data-bs-toggle="tab" data-bs-target="#home" type="button"
                                                        role="tab">
                                                        3 - 5 Days
                                                    </button>
                                                </li>

                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab"
                                                        data-bs-target="#profile" type="button" role="tab">
                                                        9 days
                                                    </button>
                                                </li>


                                            </ul>



                                            <div class="tab-content border border-top-0 " id="myTabContent">
                                                <div class="tab-pane fade show active" id="home"
                                                    role="tabpanel">
                                                    <div class="filter-group">
                                                        <label>Theme</label>
                                                        <div class="form-check"><input type="checkbox"> Honeymoon
                                                        </div>
                                                        <div class="form-check"><input type="checkbox"> Family</div>
                                                        <div class="form-check"><input type="checkbox"> Adventure
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="tab-pane fade" id="profile" role="tabpanel">
                                                    <div class="filter-group">
                                                        <label>Theme</label>
                                                        <div class="form-check"><input type="checkbox"> Honeymoon
                                                        </div>
                                                        <div class="form-check"><input type="checkbox"> Family</div>
                                                        <div class="form-check"><input type="checkbox"> Adventure
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>




                                            <div class="filter-group flight">
                                                <input type="checkbox" checked> Include Flights
                                            </div>
                                        </div>
                                    </aside>

                                    <!-- RIGHT CONTENT -->
                                    <div class="col-xl-9 col-lg-8">
                                        <div class="top-head d-flex  align-items-center">
                                            <h4>Featured Asia Packages</h4>
                                            <span class="tag">Top Selling</span>
                                        </div>

                                        <div class="row g-4">
                                            <!-- CARD -->
                                            <div class="col-md-4">
                                                <div class="pkg-card">
                                                    <span class="badge blue">BESTSELLER</span>
                                                    <img
                                                        src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e">
                                                    <div class="body">
                                                        <h6>6N Thailand Delight</h6>
                                                        <p>Phi Phi · Safari · Cruise</p>
                                                        <div class="price">Starting from <strong>₹52,499</strong>
                                                        </div>
                                                        <button class="btn green">View Details</button>
                                                        <div class="note">Including ₹10,999 | ₹1,00,990+</div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="pkg-card">
                                                    <span class="badge sky">Honeymoon</span>
                                                    <img
                                                        src="https://images.unsplash.com/photo-1501785888041-af3ef285b470">
                                                    <div class="body">
                                                        <h6>5N Bali Honeymoon</h6>
                                                        <p>Ubud · Kuta · Cruise</p>
                                                        <div class="price">Starting from <strong>₹47,999</strong>
                                                        </div>
                                                        <button class="btn green">View Details</button>
                                                        <div class="note">Including ₹9,999 | ₹77,999</div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="pkg-card">
                                                    <img
                                                        src="https://images.unsplash.com/photo-1512453979798-5ea266f8880c">
                                                    <div class="body">
                                                        <h6>7N Dubai Adventure</h6>
                                                        <p>City Tour · Safari · Cruise</p>
                                                        <div class="price">Starting from <strong>₹84,499</strong>
                                                        </div>
                                                        <button class="btn blue">View Package</button>
                                                        <div class="note">Including ₹18,999</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                                <!-- BOTTOM GRID -->
                                <div class="row g-3 mt-4 mb-5">
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                </div>

                                <div class="top-head d-flex  align-items-center">
                                    <h4>Featured Asia Packages</h4>
                                    <span class="tag">Top Selling</span>
                                </div>
                                <div class="row g-3 mt-4">
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="tab-nepal">
                        <div class="featured-asia">
                            <div class="container-fluid">
                                <div class="row gx-4">

                                    <!-- LEFT FILTER -->
                                    <aside class="col-xl-3 col-lg-4">
                                        <div class="filter-panel">
                                            <div class="filter-group">
                                                <label>Country</label>
                                                <select class="form-select">
                                                    <option>Thailand</option>
                                                </select>
                                            </div>

                                            <div class="filter-group">
                                                <label>Budget Range</label>
                                                <div class="d-flex g-5 align-items-center">
                                                    <div class="slidecontainer">
                                                        <input type="range" min="1" max="100"
                                                            value="50">
                                                    </div>
                                                    <small>₹100,000+</small>
                                                </div>
                                            </div>


                                            <label>duration</label>
                                            <ul class="nav nav-tabs duration" id="myTab" role="tablist">

                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active" id="home-tab"
                                                        data-bs-toggle="tab" data-bs-target="#home" type="button"
                                                        role="tab">
                                                        3 - 5 Days
                                                    </button>
                                                </li>

                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab"
                                                        data-bs-target="#profile" type="button" role="tab">
                                                        9 days
                                                    </button>
                                                </li>


                                            </ul>



                                            <div class="tab-content border border-top-0 " id="myTabContent">
                                                <div class="tab-pane fade show active" id="home"
                                                    role="tabpanel">
                                                    <div class="filter-group">
                                                        <label>Theme</label>
                                                        <div class="form-check"><input type="checkbox"> Honeymoon
                                                        </div>
                                                        <div class="form-check"><input type="checkbox"> Family</div>
                                                        <div class="form-check"><input type="checkbox"> Adventure
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="tab-pane fade" id="profile" role="tabpanel">
                                                    <div class="filter-group">
                                                        <label>Theme</label>
                                                        <div class="form-check"><input type="checkbox"> Honeymoon
                                                        </div>
                                                        <div class="form-check"><input type="checkbox"> Family</div>
                                                        <div class="form-check"><input type="checkbox"> Adventure
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>




                                            <div class="filter-group flight">
                                                <input type="checkbox" checked> Include Flights
                                            </div>
                                        </div>
                                    </aside>

                                    <!-- RIGHT CONTENT -->
                                    <div class="col-xl-9 col-lg-8">
                                        <div class="top-head d-flex  align-items-center">
                                            <h4>Featured Asia Packages</h4>
                                            <span class="tag">Top Selling</span>
                                        </div>

                                        <div class="row g-4">
                                            <!-- CARD -->
                                            <div class="col-md-4">
                                                <div class="pkg-card">
                                                    <span class="badge blue">BESTSELLER</span>
                                                    <img
                                                        src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e">
                                                    <div class="body">
                                                        <h6>6N Thailand Delight</h6>
                                                        <p>Phi Phi · Safari · Cruise</p>
                                                        <div class="price">Starting from <strong>₹52,499</strong>
                                                        </div>
                                                        <button class="btn green">View Details</button>
                                                        <div class="note">Including ₹10,999 | ₹1,00,990+</div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="pkg-card">
                                                    <span class="badge sky">Honeymoon</span>
                                                    <img
                                                        src="https://images.unsplash.com/photo-1501785888041-af3ef285b470">
                                                    <div class="body">
                                                        <h6>5N Bali Honeymoon</h6>
                                                        <p>Ubud · Kuta · Cruise</p>
                                                        <div class="price">Starting from <strong>₹47,999</strong>
                                                        </div>
                                                        <button class="btn green">View Details</button>
                                                        <div class="note">Including ₹9,999 | ₹77,999</div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="pkg-card">
                                                    <img
                                                        src="https://images.unsplash.com/photo-1512453979798-5ea266f8880c">
                                                    <div class="body">
                                                        <h6>7N Dubai Adventure</h6>
                                                        <p>City Tour · Safari · Cruise</p>
                                                        <div class="price">Starting from <strong>₹84,499</strong>
                                                        </div>
                                                        <button class="btn blue">View Package</button>
                                                        <div class="note">Including ₹18,999</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                                <!-- BOTTOM GRID -->
                                <div class="row g-3 mt-4 mb-5">
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                </div>

                                <div class="top-head d-flex  align-items-center">
                                    <h4>Featured Asia Packages</h4>
                                    <span class="tag">Top Selling</span>
                                </div>
                                <div class="row g-3 mt-4">
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>

                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="tab-pane fade" id="tab-bhutan">
                        <div class="featured-asia">
                            <div class="container-fluid">
                                <div class="row gx-4">

                                    <!-- LEFT FILTER -->
                                    <aside class="col-xl-3 col-lg-4">
                                        <div class="filter-panel">
                                            <div class="filter-group">
                                                <label>Country</label>
                                                <select class="form-select">
                                                    <option>Thailand</option>
                                                </select>
                                            </div>

                                            <div class="filter-group">
                                                <label>Budget Range</label>
                                                <div class="d-flex g-5 align-items-center">
                                                    <div class="slidecontainer">
                                                        <input type="range" min="1" max="100"
                                                            value="50">
                                                    </div>
                                                    <small>₹100,000+</small>
                                                </div>
                                            </div>


                                            <label>duration</label>
                                            <ul class="nav nav-tabs duration" id="myTab" role="tablist">

                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link active" id="home-tab"
                                                        data-bs-toggle="tab" data-bs-target="#home" type="button"
                                                        role="tab">
                                                        3 - 5 Days
                                                    </button>
                                                </li>

                                                <li class="nav-item" role="presentation">
                                                    <button class="nav-link" id="profile-tab" data-bs-toggle="tab"
                                                        data-bs-target="#profile" type="button" role="tab">
                                                        9 days
                                                    </button>
                                                </li>


                                            </ul>



                                            <div class="tab-content border border-top-0 " id="myTabContent">
                                                <div class="tab-pane fade show active" id="home"
                                                    role="tabpanel">
                                                    <div class="filter-group">
                                                        <label>Theme</label>
                                                        <div class="form-check"><input type="checkbox"> Honeymoon
                                                        </div>
                                                        <div class="form-check"><input type="checkbox"> Family</div>
                                                        <div class="form-check"><input type="checkbox"> Adventure
                                                        </div>
                                                    </div>
                                                </div>

                                                <div class="tab-pane fade" id="profile" role="tabpanel">
                                                    <div class="filter-group">
                                                        <label>Theme</label>
                                                        <div class="form-check"><input type="checkbox"> Honeymoon
                                                        </div>
                                                        <div class="form-check"><input type="checkbox"> Family</div>
                                                        <div class="form-check"><input type="checkbox"> Adventure
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>




                                            <div class="filter-group flight">
                                                <input type="checkbox" checked> Include Flights
                                            </div>
                                        </div>
                                    </aside>

                                    <!-- RIGHT CONTENT -->
                                    <div class="col-xl-9 col-lg-8">
                                        <div class="top-head d-flex  align-items-center">
                                            <h4>Featured Asia Packages</h4>
                                            <span class="tag">Top Selling</span>
                                        </div>

                                        <div class="row g-4">
                                            <!-- CARD -->
                                            <div class="col-md-4">
                                                <div class="pkg-card">
                                                    <span class="badge blue">BESTSELLER</span>
                                                    <img
                                                        src="https://images.unsplash.com/photo-1507525428034-b723cf961d3e">
                                                    <div class="body">
                                                        <h6>6N Thailand Delight</h6>
                                                        <p>Phi Phi · Safari · Cruise</p>
                                                        <div class="price">Starting from <strong>₹52,499</strong>
                                                        </div>
                                                        <button class="btn green">View Details</button>
                                                        <div class="note">Including ₹10,999 | ₹1,00,990+</div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="pkg-card">
                                                    <span class="badge sky">Honeymoon</span>
                                                    <img
                                                        src="https://images.unsplash.com/photo-1501785888041-af3ef285b470">
                                                    <div class="body">
                                                        <h6>5N Bali Honeymoon</h6>
                                                        <p>Ubud · Kuta · Cruise</p>
                                                        <div class="price">Starting from <strong>₹47,999</strong>
                                                        </div>
                                                        <button class="btn green">View Details</button>
                                                        <div class="note">Including ₹9,999 | ₹77,999</div>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="col-md-4">
                                                <div class="pkg-card">
                                                    <img
                                                        src="https://images.unsplash.com/photo-1512453979798-5ea266f8880c">
                                                    <div class="body">
                                                        <h6>7N Dubai Adventure</h6>
                                                        <p>City Tour · Safari · Cruise</p>
                                                        <div class="price">Starting from <strong>₹84,499</strong>
                                                        </div>
                                                        <button class="btn blue">View Package</button>
                                                        <div class="note">Including ₹18,999</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>


                                    </div>
                                </div>
                                <!-- BOTTOM GRID -->
                                <div class="row g-3 mt-4 mb-5">
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                </div>

                                <div class="top-head d-flex  align-items-center">
                                    <h4>Featured Asia Packages</h4>
                                    <span class="tag">Top Selling</span>
                                </div>
                                <div class="row g-3 mt-4">
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>
                                    <div class="col-md-3"><a href="javascript:void(0)">
                                            <div class="mini thailand"
                                                style="background-image: url(https://images.unsplash.com/photo-1507525428034-b723cf961d3e)">
                                                Thailand Beaches</div>
                                        </a></div>

                                </div>
                            </div>
                        </div>
                    </div>

                </div>

            </div>
        </section>







        <section class="custom-asia-package">
            <div class="container">
                <div class="custom-box">
                    <div class="row align-items-center g-4">

                        <!-- LEFT CONTENT -->
                        <div class="col-lg-6">
                            <h3>Custom Asia Tour Package</h3>
                            <h5>Get Your Custom Asia Package</h5>

                            <p>
                                We customize your trip with exclusive itineraries, hand-picked hotels
                                and seamless travel experiences tailored just for you.
                            </p>

                            <ul class="features">
                                <li><i class="fa-solid fa-plane"></i> Flights</li>
                                <li><i class="fa-solid fa-hotel"></i> Hotels</li>
                                <li><i class="fa-solid fa-car"></i> Transfers</li>
                            </ul>
                        </div>

                        <!-- RIGHT FORM -->
                        <div class="col-lg-6">
                            <div class="quote-form">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label>Name</label>
                                        <input type="text" class="form-control" placeholder="Name">
                                    </div>

                                    <div class="col-md-6">
                                        <label>Mobile</label>
                                        <input type="text" class="form-control" placeholder="Mobile">
                                    </div>

                                    <div class="col-md-6">
                                        <label>Preferred Country</label>
                                        <select class="form-select">
                                            <option>Select...</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label>Travel Month</label>
                                        <select class="form-select">
                                            <option>Select...</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label>Budget Range</label>
                                        <select class="form-select">
                                            <option>Select...</option>
                                        </select>
                                    </div>

                                    <div class="col-md-6 d-flex align-items-end">
                                        <button class="btn get-quote-btn w-100">
                                            GET FREE QUOTE <i class="fa-solid fa-arrow-right"></i>
                                        </button>
                                    </div>
                                </div>

                                <div class="form-note">
                                    <i class="fa-solid fa-check"></i> Add for enquiry now
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </section>

        <section class="faq-header">
            <div class="container-fluid">
                <div class="row align-items-center">

                    <!-- LEFT -->
                    <div class="col-lg-6">
                        <h2>FAQ - Asia Tour Packages</h2>
                        <p>Asia Tour Packages from India</p>
                    </div>

                    <!-- RIGHT -->
                    <div class="col-lg-6 text-lg-end">
                        <div class="faq-links">
                            <span>
                                Popular Asia Destinations from
                                <a href="#">Delhi <i class="fa-solid fa-angle-down"></i></a>
                            </span>
                            <span class="divider">|</span>
                            <span>
                                Popular Asia Destinations from
                                <a href="#">Mumbai <i class="fa-solid fa-angle-down"></i></a>
                            </span>
                        </div>
                    </div>

                </div>
            </div>
        </section>




    </main>




    <!-- Scroll Up -->
    <div id="back-top">
        <a title="Go to Top" href="#"> <i class="fas fa-level-up-alt"></i></a>
    </div>

    <!-- JS here -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.6/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-j1CDi7MgGQ12Z7Qab0qlWQ/Qqz24Gc6BM0thvEMVjHnfYGF0rmFCozFSxQBxwHKO" crossorigin="anonymous">
    </script>
    <script src="{{ asset('./assets/js/vendor/modernizr-3.5.0.min.js') }}"></script>
    <!-- Jquery, Popper, Bootstrap -->
    <script src="{{ asset('./assets/js/vendor/jquery-1.12.4.min.js') }}"></script>
    <script src="{{ asset('./assets/js/bootstrap.min.js') }}"></script>

    <!-- jQuery Plugins, Main JS -->
    <script src="{{ asset('./assets/js/plugins.js') }}"></script>
    <script src="{{ asset('./assets/js/main.js') }}"></script>

    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script>
        var swiper = new Swiper(".offerSwiper", {
            slidesPerView: 3,
            spaceBetween: 20,
            loop: true,
            speed: 2000,
            autoplay: {
                delay: 2000,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev"
            },
            breakpoints: {
                0: {
                    slidesPerView: 1
                },
                576: {
                    slidesPerView: 2
                },
                992: {
                    slidesPerView: 3
                },
            }
        });


        var swiper = new Swiper(".destinationSwiper", {
            slidesPerView: 2,
            spaceBetween: 15,
            loop: true,
            speed: 2000,
            autoplay: {
                delay: 2000,
            },
            breakpoints: {
                576: {
                    slidesPerView: 3
                },
                768: {
                    slidesPerView: 4
                },
                992: {
                    slidesPerView: 5
                },
                1200: {
                    slidesPerView: 4
                }
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true
            },
        });

        var swiper = new Swiper(".continentalSwiper", {
            slidesPerView: 2,
            spaceBetween: 15,
            loop: true,
            speed: 2000,

            breakpoints: {
                576: {
                    slidesPerView: 3
                },
                768: {
                    slidesPerView: 4
                },
                992: {
                    slidesPerView: 5
                },
                1200: {
                    slidesPerView: 6
                }
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true
            },
        });

        var swiper = new Swiper(".testimonial-slider", {
            slidesPerView: 1,
            spaceBetween: 20,
            loop: true,
            autoplay: {
                delay: 3000,
                disableOnInteraction: false,
            },
            pagination: {
                el: ".swiper-pagination",
                clickable: true
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev"
            },
            breakpoints: {
                768: {
                    slidesPerView: 2
                },
                992: {
                    slidesPerView: 3
                }
            }
        });
    </script>

<script>
    document.querySelectorAll('.destination-nav button').forEach(button => {
        button.addEventListener('click', function () {

            // UI active state
            document.querySelectorAll('.destination-nav .nav-link')
                .forEach(btn => btn.classList.remove('active'));
            this.classList.add('active');

            const countryId  = this.dataset.countryId || null;
            const subThemeId = this.dataset.subtheme || null;
            const state      = this.dataset.state || null;

            document.querySelectorAll('.listing-item').forEach(card => {

                const cardCountry  = card.dataset.countryId;
                const cardSubTheme = card.dataset.subthemeId;
                const cardState    = card.dataset.state;
                let show = true;

                // ✅ ALL
                if (countryId === 'all') {
                    show = true;
                }

                // ✅ PLACE FILTER
                if (countryId && countryId !== 'all') {
                    show = cardCountry === countryId;
                }

                // ✅ SUB THEME FILTER
                if (subThemeId) {
                    show = cardSubTheme === subThemeId;
                }
                 // ✅ STATE (🔥 NEW)
                if (state) {
                    show = cardState === state;
                }

                card.style.display = show ? '' : 'none';
            });
        });
    });
</script>












</body>

</html>
