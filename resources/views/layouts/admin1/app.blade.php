<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Builtrex</title>

    <link rel="icon" href="{{ url('images/header/logo (5).png') }}" type="image/png">
    <!-- <link rel="stylesheet" type="text/css" href="plugins/bootstrap/bootstrap.min.css"> -->

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css">
    <link rel="stylesheet" href="{{url('frontend/css/style.css')}}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
      integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer" />
    <link
        href="https://fonts.googleapis.com/css2?family=Lobster&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap"
        rel="stylesheet">
</head>

<body>
    <div class="page-wrapper">

        @include('layouts.admin1.header')

        <div class="page-content">
            @yield('content')
        </div>
        @include('layouts.admin1.footer')

    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous">
    </script>
    <script src="js/waypoints-min.js"></script>
    <script src="js/counterup.min.js"></script>
    <script>
    var swiper = new Swiper(".mySwiper", {
        speed: 1500,
        parallax: true,
        slidesPerView: 1,
        spaceBetween: 0,
        autoplay: {
            delay: 1500,
        },
        pagination: {
            el: ".swiper-pagination",
        },

    });

var swiper = new Swiper(".testimonial_swiper", {
  loop: true,
  spaceBetween: 30,
  autoplay: {
    delay: 3000, // 3 seconds
    disableOnInteraction: false,
  },
  navigation: {
    nextEl: ".swiper-button-next",
    prevEl: ".swiper-button-prev",
  },
  breakpoints: {
    // Mobile
    0: {
      slidesPerView: 1,
    },
    // Tablet
    768: {
      slidesPerView: 1,
    },
    // Desktop
    1024: {
      slidesPerView: 2, // show 2 testimonials side by side on large screens
    },
  },
});



    </script>
    <script>
    $(document).ready(function() {
        $('.counter').each(function() {
            var $this = $(this),
                countTo = $this.attr('data-count');

            $({
                countNum: $this.text()
            }).animate({
                countNum: countTo
            }, {
                duration: 2000,
                easing: 'swing',
                step: function() {
                    $this.text(Math.floor(this.countNum));
                },
                complete: function() {
                    $this.text(this.countNum);
                }
            });
        });
    });
    </script>
</body>

</html>