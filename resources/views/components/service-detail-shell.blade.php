@props([
    'title',
    'description',
])

<main id="main-content">
    <div class="breadcrumb-wrapper bg-cover" style="background-image: url('{{ asset('assets/img/inner-page/breadcrumb.png') }}');">
        <div class="container">
            <div class="page-heading">
                <div class="breadcrumb-sub-title">
                    <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".3s">
                        <li>
                            <a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Home</a>
                        </li>
                        <li><i class="fa-solid fa-chevron-right"></i></li>
                        <li><a href="{{ route('services') }}">Services</a></li>
                        <li><i class="fa-solid fa-chevron-right"></i></li>
                        <li>{{ $title }}</li>
                    </ul>
                    <h1 class="wow fadeInUp" data-wow-delay=".5s">{{ $title }}</h1>
                    <p class="wow fadeInUp" data-wow-delay=".7s">{{ $description }}</p>
                </div>
            </div>
        </div>
    </div>

    <section class="service-details-section section-padding fix">
        <div class="container">
            <div class="service-details-wrapper">
                <div class="service-details-post">
                    <div class="section-title style-2 text-center">
                        <div class="tz-sub-tilte tz-sub-anim tx-subTitle">
                            <span class="sub-title">Clicks Technology Limited</span>
                        </div>
                        <h2 class="tx-title sec_title tz-itm-title tz-itm-anim">Detailed service content coming soon.</h2>
                        <p>{{ $description }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
