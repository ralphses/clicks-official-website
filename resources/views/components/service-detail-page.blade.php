@props([
    'title',
    'description',
    'heroTitle',
    'heroDescription',
    'sectionEyebrow',
    'sectionTitle',
    'sectionDescription',
    'capabilities',
    'industries',
    'faqs',
    'ctaEyebrow',
    'ctaTitle',
    'ctaDescription',
])

<main id="main-content">
    <div class="breadcrumb-wrapper bg-cover" style="background-image: url('{{ asset('assets/img/inner-page/breadcrumb.png') }}');">
        <div class="container">
            <div class="page-heading">
                <div class="breadcrumb-sub-title">
                    <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".3s">
                        <li><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Home</a></li>
                        <li><i class="fa-solid fa-chevron-right"></i></li>
                        <li><a href="{{ route('services') }}">Services</a></li>
                        <li><i class="fa-solid fa-chevron-right"></i></li>
                        <li>{{ $title }}</li>
                    </ul>
                    <h1 class="wow fadeInUp" data-wow-delay=".5s">{!! $heroTitle !!}</h1>
                    <p class="wow fadeInUp" data-wow-delay=".7s">{{ $heroDescription }}</p>
                </div>
            </div>
        </div>
    </div>

    <section class="service-section-2 fix section-padding">
        <div class="container">
            <div class="section-title-area">
                <div class="section-title style-2">
                    <div class="tz-sub-tilte tz-sub-anim tx-subTitle"><span class="sub-title">{{ $sectionEyebrow }}</span></div>
                    <h2 class="tx-title sec_title tz-itm-title tz-itm-anim">{!! $sectionTitle !!}</h2>
                    <p class="service-detail-intro">{{ $sectionDescription }}</p>
                </div>
            </div>
            <div class="row">
                @foreach ($capabilities as $capability)
                    <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay="{{ $capability['delay'] }}">
                        <div class="service-card-items-two {{ $loop->first ? 'active' : '' }}">
                            <div class="content">
                                <h3 class="title">{{ $capability['title'] }}</h3>
                                <p>{{ $capability['description'] }}</p>
                            </div>
                            <div class="icon-items">
                                <div class="icon"><img src="{{ asset($capability['icon']) }}" alt="{{ $capability['title'] }}"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="industries-section section-padding" aria-labelledby="service-industries-title">
        <div class="container">
            <div class="section-title style-2 text-center">
                <div class="tz-sub-tilte tz-sub-anim tx-subTitle"><span class="sub-title">WHERE SOFTWARE CREATES VALUE</span></div>
                <h2 class="tx-title sec_title tz-itm-title tz-itm-anim" id="service-industries-title">Solutions Designed for Real Business Challenges.</h2>
                <p class="industries-intro">Whether you are launching a new product or improving an existing operation, we build software around the way your organization works.</p>
            </div>
            <div class="industries-grid">
                @foreach ($industries as $industry)
                    <article class="industry-card wow fadeInUp" data-wow-delay="{{ $industry['delay'] }}">
                        <div class="industry-icon" aria-hidden="true"><i class="{{ $industry['icon'] }}"></i></div>
                        <h3>{{ $industry['title'] }}</h3>
                        <p>{{ $industry['description'] }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    @if ($faqs)
        @php
            $faqEntities = array_map(
                fn (array $faq): array => [
                    '@type' => 'Question',
                    'name' => $faq['question'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text' => $faq['answer'],
                    ],
                ],
                $faqs,
            );
        @endphp

        <section class="faq-section fix section-padding" aria-labelledby="service-faq-title">
            <div class="container">
                <div class="section-title-area text-center">
                    <div class="section-title style-2">
                        <div class="tz-sub-tilte tz-sub-anim tx-subTitle"><span class="sub-title">COMMON QUESTIONS</span></div>
                        <h2 class="tx-title sec_title tz-itm-title tz-itm-anim" id="service-faq-title">Questions About {{ $title }}.</h2>
                        <p>Find practical answers about how Clicks Technology Limited approaches {{ strtolower($title) }} projects.</p>
                    </div>
                </div>
                <div class="faq-items-1">
                    <ul class="accordion-box">
                        @foreach ($faqs as $faq)
                            <li class="accordion block {{ $loop->first ? 'active-block' : 'wow fadeInUp' }}" @if (! $loop->first) data-wow-delay=".{{ $loop->iteration * 2 }}s" @endif>
                                <div class="acc-btn {{ $loop->first ? 'active' : '' }}">
                                    <div class="number">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}.</div>
                                    {{ $faq['question'] }}
                                    <div class="icon fa-regular fa-plus"></div>
                                </div>
                                <div class="acc-content {{ $loop->first ? 'current' : '' }}">
                                    <div class="content"><div class="text">{{ $faq['answer'] }}</div></div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </section>

        <script type="application/ld+json">@json(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => $faqEntities], JSON_UNESCAPED_SLASHES)</script>
    @endif

    <section class="about-final-cta-section section-padding" aria-labelledby="service-final-cta-title">
        <div class="container">
            <div class="about-final-cta wow fadeInUp">
                <div class="about-final-cta-content">
                    <span class="about-final-cta-eyebrow">{{ $ctaEyebrow }}</span>
                    <h2 id="service-final-cta-title">{{ $ctaTitle }}</h2>
                    <p>{{ $ctaDescription }}</p>
                    <a class="theme-btn-main style-2" href="{{ route('contact') }}">
                        <span class="theme-btn-arrow-left"><i class="fa-solid fa-arrow-up-right"></i></span>
                        <span class="theme-btn">Let’s Talk</span>
                        <span class="theme-btn-arrow-right"><i class="fa-solid fa-arrow-up-right"></i></span>
                    </a>
                </div>
            </div>
        </div>
    </section>
</main>
