@php
    $projects = [
        [
            'id' => 'rccg-goals-parish', 'number' => '01.', 'title' => 'RCCG GOALS Parish',
            'category' => 'Church & Community Platform',
            'description' => 'A modern church and community platform connecting worshippers with services, sermons, events, livestreams and church resources.',
            'image' => 'assets/img/home-2/works/rccg-goals-parish.png', 'alt' => 'RCCG GOALS Parish website showcase',
            'status' => 'Live', 'url' => 'https://rccggoalsparish.com/',
        ],
        [
            'id' => 'kunle-omotimirin-law-office', 'number' => '02.', 'title' => 'Kunle Omotimirin & Company',
            'category' => 'Legal Services Website',
            'description' => 'A professional law firm website presenting legal practice areas, consultation pathways, firm information and client resources.',
            'image' => 'assets/img/home-2/works/kunle-omotimirin-law-office.webp', 'alt' => 'Kunle Omotimirin and Company website showcase',
            'status' => 'Live', 'url' => 'https://kunleomotimirinlawoffice.com/',
        ],
        [
            'id' => 'futec-engineering', 'number' => '03.', 'title' => 'FUTEC Engineering',
            'category' => 'Engineering & Renewable Energy',
            'description' => 'A renewable energy and engineering platform covering future energy development, technological innovation, carbon management and research.',
            'image' => 'assets/img/home-2/works/futec-engineering.jpeg', 'alt' => 'FUTEC Engineering website showcase',
            'status' => 'Live', 'url' => 'https://futeceng.co.uk/',
        ],
        [
            'id' => 'clicks-smart-school', 'number' => '04.', 'title' => 'Clicks Smart School',
            'category' => 'Education Technology',
            'description' => 'An education technology platform being developed to support modern learning, school operations and better communication between institutions, students and families.',
            'image' => 'assets/img/home-2/works/clicks-smart-school.png', 'alt' => 'Clicks Smart School dashboard showcase',
            'status' => 'In Development', 'url' => null,
        ],
        [
            'id' => 'brillo-wamart', 'number' => '05.', 'title' => 'Brillo Wamart',
            'category' => 'AI-Powered WhatsApp Commerce',
            'description' => 'An AI-powered WhatsApp commerce platform for storefronts, product discovery, secure payments, order tracking, service booking and price negotiation.',
            'image' => 'assets/img/home-2/works/brillo-wamart.png', 'alt' => 'Brillo Wamart WhatsApp commerce platform',
            'status' => 'In Development', 'url' => null,
        ],
    ];
@endphp

<x-app-layout
    title="Our Works | Clicks Technology Limited"
    description="Explore selected websites, digital platforms and technology products built by Clicks Technology Limited for real-world impact."
    keywords="Clicks Technology Limited portfolio, Nigerian software projects, digital products, web development portfolio, AI commerce platform"
>
    <main id="main-content" class="clicks-works-page">
        <div class="breadcrumb-wrapper bg-cover" style="background-image: url('{{ asset('assets/img/inner-page/breadcrumb.png') }}');">
            <div class="container">
                <div class="page-heading">
                    <div class="breadcrumb-sub-title">
                        <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".3s">
                            <li><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Home</a></li>
                            <li><i class="fa-solid fa-chevron-right"></i></li>
                            <li>Our Works</li>
                        </ul>
                        <h1 class="wow fadeInUp" data-wow-delay=".5s">Technology Built for <br> Real-World Impact.</h1>
                        <p class="wow fadeInUp" data-wow-delay=".7s">Explore selected websites, digital platforms and technology products designed to solve practical problems, improve experiences and help organizations grow.</p>
                    </div>
                </div>
            </div>
        </div>

        <section class="project-section-6 fix section-padding">
            <div class="left-shape"><img src="{{ asset('assets/img/inner-page/blur-2.png') }}" alt=""></div>
            <div class="right-shape"><img src="{{ asset('assets/img/inner-page/blur-1.png') }}" alt=""></div>
            <div class="container">
                <div class="section-title style-2 text-center clicks-works-intro">
                    <div class="tz-sub-tilte tz-sub-anim tx-subTitle"><span class="sub-title">SELECTED WORK</span></div>
                    <h2 class="tx-title sec_title tz-itm-title tz-itm-anim">Digital Experiences Built <br> for Real-World Impact.</h2>
                    <p>From institutional websites and professional platforms to intelligent commerce solutions, our work combines thoughtful design, reliable engineering and practical business value.</p>
                </div>

                <div class="project-nav">
                    <ul class="nav" role="tablist">
                        <li class="nav-item wow fadeInUp" data-wow-delay=".2s" role="presentation"><a href="#all-work" data-bs-toggle="tab" class="nav-link style-1 active" role="tab" aria-selected="true">All Work</a></li>
                        <li class="nav-item wow fadeInUp" data-wow-delay=".3s" role="presentation"><a href="#live-work" data-bs-toggle="tab" class="nav-link" role="tab" aria-selected="false">Live Projects</a></li>
                        <li class="nav-item wow fadeInUp" data-wow-delay=".4s" role="presentation"><a href="#development-work" data-bs-toggle="tab" class="nav-link" role="tab" aria-selected="false">In Development</a></li>
                    </ul>
                </div>

                <div class="tab-content">
                    @foreach ([['id' => 'all-work', 'items' => $projects], ['id' => 'live-work', 'items' => array_filter($projects, fn (array $project): bool => $project['status'] === 'Live')], ['id' => 'development-work', 'items' => array_filter($projects, fn (array $project): bool => $project['status'] === 'In Development')]] as $tabIndex => $tab)
                        <div id="{{ $tab['id'] }}" class="tab-pane fade {{ $tabIndex === 0 ? 'active show' : '' }}" role="tabpanel">
                            <div class="row">
                                @foreach ($tab['items'] as $project)
                                    <div class="col-xl-6 col-lg-6 col-md-6 clicks-project-column" id="{{ $project['id'] }}">
                                        @if ($project['url'])
                                            <a href="{{ $project['url'] }}" class="clicks-project-card-link" target="_blank" rel="noopener noreferrer" aria-label="View {{ $project['title'] }} project">
                                        @endif
                                        <article class="project-box-items-2 wow fadeInUp" data-wow-delay=".{{ $loop->iteration + 2 }}s">
                                            <div class="thumb">
                                                <img src="{{ asset($project['image']) }}" alt="{{ $project['alt'] }}" loading="lazy" width="615" height="417">
                                                <img src="{{ asset($project['image']) }}" alt="">
                                                @if ($project['url'])
                                                    <span class="arrow-icon" aria-hidden="true"><i class="fa-solid fa-arrow-up-right"></i></span>
                                                @else
                                                    <span class="project-status-icon" aria-label="{{ $project['title'] }} is in development"><i class="fa-solid fa-hourglass-half"></i></span>
                                                @endif
                                            </div>
                                            <div class="content-items">
                                                <div class="content">
                                                    <div>
                                                        <span class="project-number">{{ $project['number'] }}</span>
                                                        <h3 class="title"><span>{{ $project['title'] }}</span></h3>
                                                        <p class="project-description">{{ $project['description'] }}</p>
                                                    </div>
                                                    <div class="tag-items">
                                                        <span>{{ $project['category'] }}</span>
                                                        <span class="project-status {{ $project['status'] === 'Live' ? 'is-live' : 'is-development' }}">{{ $project['status'] }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </article>
                                        @if ($project['url'])
                                            </a>
                                        @endif
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>

        <section class="works-capabilities-section section-padding" aria-labelledby="works-capabilities-title">
            <div class="container">
                <div class="section-title style-2 text-center">
                    <div class="tz-sub-tilte tz-sub-anim tx-subTitle"><span class="sub-title">OUR CAPABILITIES</span></div>
                    <h2 class="tx-title sec_title tz-itm-title tz-itm-anim" id="works-capabilities-title">Digital Products Designed <br> Around Your Goals.</h2>
                </div>
                <div class="works-capabilities-grid">
                    <article class="works-capability-card wow fadeInUp" data-wow-delay=".2s"><i class="fa-solid fa-globe"></i><h3>Business Websites</h3><p>Professional websites that communicate value and build trust.</p></article>
                    <article class="works-capability-card wow fadeInUp" data-wow-delay=".3s"><i class="fa-solid fa-building-columns"></i><h3>Institutional Platforms</h3><p>Digital platforms for schools, churches, organizations and public-facing institutions.</p></article>
                    <article class="works-capability-card wow fadeInUp" data-wow-delay=".4s"><i class="fa-solid fa-cart-shopping"></i><h3>Commerce Solutions</h3><p>Ecommerce and conversational commerce experiences that simplify buying and selling.</p></article>
                    <article class="works-capability-card wow fadeInUp" data-wow-delay=".5s"><i class="fa-solid fa-mobile-screen-button"></i><h3>Web &amp; Mobile Applications</h3><p>Connected digital products that help users complete tasks more easily.</p></article>
                    <article class="works-capability-card wow fadeInUp" data-wow-delay=".6s"><i class="fa-solid fa-robot"></i><h3>Automation Systems</h3><p>Technology that reduces repetitive work and improves operational efficiency.</p></article>
                    <article class="works-capability-card wow fadeInUp" data-wow-delay=".7s"><i class="fa-solid fa-code"></i><h3>Custom Business Software</h3><p>Secure systems designed around specific workflows and organizational needs.</p></article>
                </div>
            </div>
        </section>

        <section class="works-process-section section-padding" aria-labelledby="works-process-title">
            <div class="container">
                <div class="section-title style-2 text-center">
                    <div class="tz-sub-tilte tz-sub-anim tx-subTitle"><span class="sub-title">HOW WE BUILD</span></div>
                    <h2 class="tx-title sec_title tz-itm-title tz-itm-anim" id="works-process-title">From Challenge to <br> Working Solution.</h2>
                </div>
                <div class="works-process-grid">
                    <article class="works-process-step wow fadeInUp" data-wow-delay=".2s"><span>01</span><h3>Understand</h3><p>Learn about the business, audience, goals and challenges.</p></article>
                    <article class="works-process-step wow fadeInUp" data-wow-delay=".3s"><span>02</span><h3>Plan</h3><p>Define the scope, structure, technology and user experience.</p></article>
                    <article class="works-process-step wow fadeInUp" data-wow-delay=".4s"><span>03</span><h3>Design</h3><p>Create clear, intuitive and purposeful digital experiences.</p></article>
                    <article class="works-process-step wow fadeInUp" data-wow-delay=".5s"><span>04</span><h3>Build</h3><p>Develop secure, scalable and reliable solutions.</p></article>
                    <article class="works-process-step wow fadeInUp" data-wow-delay=".6s"><span>05</span><h3>Improve</h3><p>Support, refine and evolve the product as needs change.</p></article>
                </div>
            </div>
        </section>

        <section class="about-final-cta-section section-padding" aria-labelledby="works-final-cta-title">
            <div class="container">
                <div class="about-final-cta wow fadeInUp">
                    <div class="about-final-cta-content">
                        <span class="about-final-cta-eyebrow">HAVE A PROJECT IN MIND?</span>
                        <h2 id="works-final-cta-title">Let’s Build What’s Next.</h2>
                        <p>Whether you have a clear product idea or are still defining the right solution, Clicks Technology Limited can help turn your vision into a reliable digital experience.</p>
                        <div class="works-final-cta-actions">
                            <a class="theme-btn-main style-2" href="{{ route('contact') }}"><span class="theme-btn-arrow-left"><i class="fa-solid fa-arrow-up-right"></i></span><span class="theme-btn">Start a Conversation</span><span class="theme-btn-arrow-right"><i class="fa-solid fa-arrow-up-right"></i></span></a>
                            <a class="works-secondary-cta" href="{{ route('services') }}">Explore Our Services <i class="fa-solid fa-arrow-up-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    </main>
</x-app-layout>
