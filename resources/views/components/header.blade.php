        <!-- Header Section Start -->
@props(['homepage' => false])

<header class="header-section header-1 header-2" id="sticky-header">
            <div class="header-main">

                <!-- ===================== DESKTOP NAVBAR ===================== -->
                <nav class="navbar p-0 navbar-expand-xl d-none d-xl-flex">
                    <a class="navbar-brand" href="{{ route('home') }}">
                        <img src="{{ asset('assets/img/logo/clicks-reversed.png') }}" alt="Clicks Technology Limited logo">
                    </a>

                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                        data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span class="navbar-toggler-icon"></span>
                    </button>
                    <div class="collapse navbar-collapse" id="navbarSupportedContent">
                        <ul class="navbar-nav mx-auto mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link active" href="{{ route('home') }}">Home</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('about') }}">About Us</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('services') }}">Services</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('our-works') }}">Our Works</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="{{ route('contact') }}">Contact Us</a>
                            </li>
                        </ul>
                        <div class="menu-right-info">
                            <a class="theme-btn-main style-2" href="{{ route('contact') }}">
                                <span class="theme-btn-arrow-left"> <i class="fa-solid fa-arrow-up-right"></i> </span>
                                <span class="theme-btn">Let’s Talk</span>
                                <span class="theme-btn-arrow-right"> <i class="fa-solid fa-arrow-up-right"></i>
                                </span>
                            </a>
                            <div class="sidebar__toggle offcanvas-btn d-xl-none my-auto">
                                <span></span>
                                <span></span>
                                <span></span>
                            </div>
                        </div>
                    </div>
                </nav>
            </div>
            <div class="mobile-menu-area d-block d-xl-none">
                <div class="container">
                    <div class="mobile-topbar">
                        <div class="d-flex justify-content-between align-items-center">
                            <div class="logo">
                                <a href="{{ route('home') }}">
                                    <img src="{{ asset('assets/img/logo/clicks-primary.png') }}" alt="Clicks Technology Limited logo">
                                </a>
                            </div>
                            <div class="menu-search d-flex align-items-center gap-4">
                                <div class="bars">
                                    <span></span>
                                    <span></span>
                                    <span></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="mobile-menu-overlay"></div>
                <div class="mobile-menu-main">
                    <div class="logo">
                        <a href="{{ route('home') }}">
                            <img src="{{ asset('assets/img/logo/clicks-reversed.png') }}" alt="Clicks Technology Limited logo">
                        </a>
                    </div>
                    <div class="close-mobile-menu">
                        <i class="fas fa-times"></i>
                    </div>
                    <div class="menu-body">
                        <div class="menu-list">
                        <ul class="list-unstyled">
                            <li><a href="{{ route('home') }}">Home</a></li>
                            <li><a href="{{ route('about') }}">About Us</a></li>
                            <li><a href="{{ route('services') }}">Services</a></li>
                            <li><a href="{{ route('our-works') }}">Our Works</a></li>
                            <li><a href="{{ route('contact') }}">Contact Us</a></li>
                        </ul>
                    </div>
                </div>
                    <div class="off-contact-area">
                        <div class="off-contact-info">
                            <span class="info-title">Contact Info</span>
                            <div class="contact-details">
                                <span class="sub-info">Phone</span>
                                <p>
                                    <a href="tel:+18005550123">+1 (800) 555-0123</a>
                                </p>
                            </div>
                            <div class="contact-details">
                                <span class="sub-info">Email</span>
                                <p>
                                    <a href="{{ route('contact') }}">[Official Company Email]</a>
                                </p>
                            </div>
                            <div class="contact-details">
                                <span class="sub-info">Location</span>
                                <p>
                                    374 William S Canning Blvd USA
                                </p>
                            </div>
                        </div>
                        <div class="social-icon-list">
                            <span class="follow-title">
                                Follow us:
                            </span>
                            <div class="social-icon d-flex align-items-center">
                                <a href="#"><i class="fab fa-facebook-f"></i></a>
                                <a href="#"><i class="fab fa-twitter"></i></a>
                                <a href="#"><i class="fab fa-vimeo-v"></i></a>
                                <a href="#"><i class="fab fa-pinterest-p"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </header>

        <!-- Search Start -->
        <div class="search-popup">
            <div class="search-popup__overlay search-toggler"></div>
            <div class="search-popup__content">
                <form role="search" method="get" class="search-popup__form" action="#">
                    <input type="text" id="search" name="search" placeholder="Search Here...">
                    <button type="submit" aria-label="search submit" class="search-btn">
                        <span><i class="fa-regular fa-magnifying-glass"></i></span>
                    </button>
                </form>
            </div>
        </div>

        {{ $slot ?? '' }}
