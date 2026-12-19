@props([
    'title' => 'Clicks Technology Limited | Software Development & Digital Solutions',
    'description' => 'Clicks Technology Limited builds secure, scalable and intelligent digital solutions through software development, integration and technology consulting.',
    'keywords' => 'Clicks Technology Limited, software development, web and mobile development, API integration, AI automation, technology consulting',
    'canonical' => null,
    'ogImage' => null,
    'robots' => 'index, follow',
    'homepage' => false,
])

<!DOCTYPE html>
<html lang="en">
    <x-head
        :title="$title"
        :description="$description"
        :keywords="$keywords"
        :canonical="$canonical"
        :og-image="$ogImage"
        :robots="$robots"
        :homepage="$homepage"
    />

<body>
    <div class="page-wrapper">
        <!-- Preloader Start -->
        <div id="preloader">
            <div class="hexus-loader-inner">
                <div class="hexus-loader">
                    <span class="hexus-loader-item"></span>
                    <span class="hexus-loader-item"></span>
                    <span class="hexus-loader-item"></span>
                    <span class="hexus-loader-item"></span>
                    <span class="hexus-loader-item"></span>
                    <span class="hexus-loader-item"></span>
                    <span class="hexus-loader-item"></span>
                    <span class="hexus-loader-item"></span>
                </div>
            </div>
        </div>

        <!-- Back-To-Top Start -->
        <button id="back-top" class="back-to-top">
            <i class="fa-regular fa-arrow-up"></i>
        </button>

        <!-- GT MouseCursor Start -->
        <div class="mouseCursor cursor-outer"></div>
        <div class="mouseCursor cursor-inner"></div>

        <x-header :homepage="$homepage" />

        <div id="smooth-wrapper">
            <div id="smooth-content">
                {{ $hero ?? '' }}

                {{ $slot }}

                <x-footer />
            </div>
        </div>
    </div>

    <!--<< All JS Plugins >>-->
    <script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
    <!--<< Bootstrap Js >>-->
    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <!--<< Gsap Min Js >>-->
    <script src="{{ asset('assets/js/gsap.min.js') }}"></script>
    <!--<< ScrollTrigger Min Js >>-->
    <script src="{{ asset('assets/js/ScrollTrigger.min.js') }}"></script>
    <!--<< ScrollSmoother Min Js >>-->
    <script src="{{ asset('assets/js/ScrollSmoother.min.js') }}"></script>
    <!--<< ScrollToPlugin Min Js >>-->
    <script src="{{ asset('assets/js/ScrollToPlugin.min.js') }}"></script>
    <!--<< SplitText Min Js >>-->
    <script src="{{ asset('assets/js/SplitText.min.js') }}"></script>
    <!--<< TextPlugin Min Js >>-->
    <script src="{{ asset('assets/js/TextPlugin.js') }}"></script>
    <!--<< Chroma Min Js >>-->
    <script src="{{ asset('assets/js/chroma.min.js') }}"></script>
    <!--<< Three Js >>-->
    <script src="{{ asset('assets/js/three.js') }}"></script>
    <!--<< Ripple Js >>-->
    <script src="{{ asset('assets/js/ripple-2.js') }}"></script>
    <!--<< Webgl Min Js >>-->
    <script src="{{ asset('assets/js/webgl.js') }}"></script>
    <!--<< nice-selec Js >>-->
    <script src="{{ asset('assets/js/jquery.nice-select.min.js') }}"></script>
    <!--<< Waypoints Js >>-->
    <script src="{{ asset('assets/js/jquery.waypoints.js') }}"></script>
    <!--<< Counterup Js >>-->
    <script src="{{ asset('assets/js/jquery.counterup.min.js') }}"></script>
    <!--<< Swiper Slider Js >>-->
    <script src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>
    <!--<< Magnific Popup Js >>-->
    <script src="{{ asset('assets/js/jquery.magnific-popup.min.js') }}"></script>
    <!--<< Wow Animation Js >>-->
    <script src="{{ asset('assets/js/wow.min.js') }}"></script>
    <!--<< Main.js >>-->
    <script src="{{ asset('assets/js/main.js') }}"></script>
    <script type="module" src="{{ asset('assets/js/distortion-img.js') }}"></script>
</body>
</html>
