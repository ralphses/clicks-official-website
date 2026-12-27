<x-app-layout
    title="Our Services | Clicks Technology Limited"
    description="Explore Clicks Technology Limited services, including software development, web and mobile development, API integration, AI automation and technology consulting."
    keywords="Clicks Technology Limited services, software development services, web and mobile development, API integration, AI automation, technology consulting"
>
    <main id="main-content">
        <!-- Breadcrumb Section Start -->
        <div class="breadcrumb-wrapper bg-cover" style="background-image: url('{{ asset('assets/img/inner-page/breadcrumb.png') }}');">
            <div class="container">
                <div class="page-heading">
                    <div class="breadcrumb-sub-title">
                        <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".3s">
                            <li>
                                <a href="{{ route('home') }}">
                                    <i class="fa-solid fa-house"></i> Home
                                </a>
                            </li>
                            <li>
                                <i class="fa-solid fa-chevron-right"></i>
                            </li>
                            <li>
                                Services
                            </li>
                        </ul>
                        <h1 class="wow fadeInUp" data-wow-delay=".5s">Technology That Moves <br> Business Forward.</h1>
                        <p class="wow fadeInUp" data-wow-delay=".7s">
                            We design secure, scalable and intelligent digital solutions that help businesses
                            simplify operations, unlock growth and create lasting impact.
                        </p>
                    </div>
                </div>
            </div>
        </div>
        <!-- Service Section Start -->
        <section class="service-section-2 fix section-padding">
            <div class="container">
                <div class="section-title-area">
                    <div class="section-title style-2">
                        <div class="tz-sub-tilte tz-sub-anim tx-subTitle">
                            <span class="sub-title">WHAT WE DO</span>
                        </div>
                        <h2 class="tx-title sec_title tz-itm-title tz-itm-anim">
                            Technology That Moves <br> Business Forward.
                        </h2>
                    </div>
                </div>
                <div class="row">
                    <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                        <div class="service-card-items-two">
                            <div class="content">
                                <h3 class="title"><a href="{{ route('service.software-development') }}">Custom Software Development</a></h3>
                                <p>Secure, scalable software solutions designed around your business goals, workflows and growth plans.</p>
                            </div>
                            <div class="icon-items">
                                <div class="icon"><img src="{{ asset('assets/img/home-2/service-icon-1.svg') }}" alt="Custom software development icon" loading="lazy"></div>
                                <a href="{{ route('service.software-development') }}" class="service-btn">Learn more <i class="fa-solid fa-arrow-up-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".5s">
                        <div class="service-card-items-two active">
                            <div class="content">
                                <h3 class="title"><a href="{{ route('service.web-mobile-development') }}">Web &amp; Mobile App Development</a></h3>
                                <p>Responsive websites and modern mobile applications that create seamless digital experiences across every device.</p>
                            </div>
                            <div class="icon-items">
                                <div class="icon"><img src="{{ asset('assets/img/home-2/service-icon-2.svg') }}" alt="Web and mobile app development icon" loading="lazy"></div>
                                <a href="{{ route('service.web-mobile-development') }}" class="service-btn">Learn more <i class="fa-solid fa-arrow-up-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".7s">
                        <div class="service-card-items-two">
                            <div class="content">
                                <h3 class="title"><a href="{{ route('service.api-system-integration') }}">API &amp; Systems Integration</a></h3>
                                <p>Connect your platforms, services and business systems for reliable data flow and more efficient operations.</p>
                            </div>
                            <div class="icon-items">
                                <div class="icon"><img src="{{ asset('assets/img/home-2/service-icon-3.svg') }}" alt="API and systems integration icon" loading="lazy"></div>
                                <a href="{{ route('service.api-system-integration') }}" class="service-btn">Learn more <i class="fa-solid fa-arrow-up-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
                        <div class="service-card-items-two">
                            <div class="content">
                                <h3 class="title"><a href="{{ route('service.ai-automation') }}">AI &amp; Business Automation</a></h3>
                                <p>Use intelligent automation to simplify repetitive work, improve decisions and increase productivity.</p>
                            </div>
                            <div class="icon-items">
                                <div class="icon"><img src="{{ asset('assets/img/home-2/service-icon-4.svg') }}" alt="AI and business automation icon" loading="lazy"></div>
                                <a href="{{ route('service.ai-automation') }}" class="service-btn">Learn more <i class="fa-solid fa-arrow-up-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".5s">
                        <div class="service-card-items-two">
                            <div class="content">
                                <h3 class="title"><a href="{{ route('service.cloud-devops-infrastructure') }}">Cloud, DevOps &amp; Infrastructure</a></h3>
                                <p>Build reliable, scalable technology infrastructure with cloud solutions, deployment workflows and performance in mind.</p>
                            </div>
                            <div class="icon-items">
                                <div class="icon"><img src="{{ asset('assets/img/home-2/service-icon-5.svg') }}" alt="Cloud, DevOps and infrastructure icon" loading="lazy"></div>
                                <a href="{{ route('service.cloud-devops-infrastructure') }}" class="service-btn">Learn more <i class="fa-solid fa-arrow-up-right"></i></a>
                            </div>
                        </div>
                    </div>
                    <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".7s">
                        <div class="service-card-items-two">
                            <div class="content">
                                <h3 class="title"><a href="{{ route('service.technology-consulting') }}">Technology Consulting &amp; Digital Transformation</a></h3>
                                <p>Get practical technology guidance to modernize operations, improve efficiency and support long-term growth.</p>
                            </div>
                            <div class="icon-items">
                                <div class="icon"><img src="{{ asset('assets/img/home-2/service-icon-6.svg') }}" alt="Technology consulting and digital transformation icon" loading="lazy"></div>
                                <a href="{{ route('service.technology-consulting') }}" class="service-btn">Learn more <i class="fa-solid fa-arrow-up-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Industries Section Start -->
        <section class="industries-section section-padding" aria-labelledby="industries-title">
            <div class="container">
                <div class="section-title style-2 text-center">
                    <div class="tz-sub-tilte tz-sub-anim tx-subTitle">
                        <span class="sub-title">WHO WE HELP</span>
                    </div>
                    <h2 class="tx-title sec_title tz-itm-title tz-itm-anim" id="industries-title">
                        Technology Built for the Way You Work.
                    </h2>
                    <p class="industries-intro">
                        We build practical digital solutions for organizations seeking to improve operations,
                        serve their customers better and grow with confidence.
                    </p>
                </div>
                <div class="industries-grid">
                    <article class="industry-card wow fadeInUp" data-wow-delay=".2s">
                        <div class="industry-icon" aria-hidden="true"><i class="fa-solid fa-building-columns"></i></div>
                        <h3>Financial Services</h3>
                        <p>Secure platforms, workflow automation and integrations that support efficient financial operations.</p>
                    </article>
                    <article class="industry-card wow fadeInUp" data-wow-delay=".3s">
                        <div class="industry-icon" aria-hidden="true"><i class="fa-solid fa-graduation-cap"></i></div>
                        <h3>Education &amp; E-Learning</h3>
                        <p>Digital tools that improve learning, administration, communication and access to educational services.</p>
                    </article>
                    <article class="industry-card wow fadeInUp" data-wow-delay=".4s">
                        <div class="industry-icon" aria-hidden="true"><i class="fa-solid fa-heart-pulse"></i></div>
                        <h3>Healthcare &amp; Wellness</h3>
                        <p>Technology solutions that simplify processes, improve coordination and support better service delivery.</p>
                    </article>
                    <article class="industry-card wow fadeInUp" data-wow-delay=".5s">
                        <div class="industry-icon" aria-hidden="true"><i class="fa-solid fa-cart-shopping"></i></div>
                        <h3>Retail &amp; E-Commerce</h3>
                        <p>Digital storefronts, payment integrations and systems that create smoother customer experiences.</p>
                    </article>
                    <article class="industry-card wow fadeInUp" data-wow-delay=".6s">
                        <div class="industry-icon" aria-hidden="true"><i class="fa-solid fa-house"></i></div>
                        <h3>Real Estate &amp; Property</h3>
                        <p>Platforms that streamline listings, client management, property operations and reporting.</p>
                    </article>
                    <article class="industry-card wow fadeInUp" data-wow-delay=".7s">
                        <div class="industry-icon" aria-hidden="true"><i class="fa-solid fa-briefcase"></i></div>
                        <h3>Professional Services</h3>
                        <p>Custom systems that help firms manage clients, projects, documents and business workflows.</p>
                    </article>
                </div>
            </div>
        </section>

        <!-- Final CTA Section Start -->
        <section class="about-final-cta-section section-padding" aria-labelledby="services-final-cta-title">
            <div class="container">
                <div class="about-final-cta wow fadeInUp">
                    <div class="about-final-cta-content">
                        <span class="about-final-cta-eyebrow">READY TO BUILD WHAT’S NEXT?</span>
                        <h2 id="services-final-cta-title">Let’s Turn Your Vision Into Value.</h2>
                        <p>Partner with Clicks Technology Limited to create secure, scalable and intelligent digital solutions for your business.</p>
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
</x-app-layout>
