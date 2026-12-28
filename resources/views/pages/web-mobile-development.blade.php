@php
    $title = 'Web & Mobile App Development';
    $description = 'Responsive websites and modern mobile applications that create seamless digital experiences across every device.';
    $capabilities = [
        [
            'title' => 'Responsive Website Development',
            'description' => 'Fast, accessible and responsive websites designed to perform across devices and screen sizes.',
            'icon' => 'assets/img/home-2/service-icon-1.svg',
            'delay' => '.2s',
        ],
        [
            'title' => 'Business Web Applications',
            'description' => 'Custom web applications that help teams manage processes, customers, data and daily operations.',
            'icon' => 'assets/img/home-2/service-icon-2.svg',
            'delay' => '.3s',
        ],
        [
            'title' => 'Mobile App Development',
            'description' => 'User-focused mobile applications for Android, iOS and cross-platform environments.',
            'icon' => 'assets/img/home-2/service-icon-3.svg',
            'delay' => '.4s',
        ],
        [
            'title' => 'UI/UX Design',
            'description' => 'Clear, engaging interfaces and thoughtful user journeys that make digital products easier to use.',
            'icon' => 'assets/img/home-2/service-icon-4.svg',
            'delay' => '.5s',
        ],
        [
            'title' => 'E-Commerce Experiences',
            'description' => 'Digital commerce platforms with product discovery, payments, order management and customer workflows.',
            'icon' => 'assets/img/home-2/service-icon-5.svg',
            'delay' => '.6s',
        ],
        [
            'title' => 'Maintenance & Optimization',
            'description' => 'Ongoing improvements that keep websites and applications secure, useful and aligned with changing needs.',
            'icon' => 'assets/img/home-2/service-icon-6.svg',
            'delay' => '.7s',
        ],
    ];
    $industries = [
        [
            'title' => 'Business & Corporate Websites',
            'description' => 'Professional websites that communicate value, build trust and support business growth.',
            'icon' => 'fa-solid fa-building',
            'delay' => '.2s',
        ],
        [
            'title' => 'Education Platforms',
            'description' => 'Websites and applications that support learning, enrollment, communication and administration.',
            'icon' => 'fa-solid fa-graduation-cap',
            'delay' => '.3s',
        ],
        [
            'title' => 'Healthcare Applications',
            'description' => 'Digital experiences that improve access, coordination, scheduling and service communication.',
            'icon' => 'fa-solid fa-heart-pulse',
            'delay' => '.4s',
        ],
        [
            'title' => 'Retail & E-Commerce',
            'description' => 'Online shopping experiences that simplify product discovery, payments and order management.',
            'icon' => 'fa-solid fa-cart-shopping',
            'delay' => '.5s',
        ],
        [
            'title' => 'Community & Institution Platforms',
            'description' => 'Digital platforms that help organizations engage members, share information and coordinate activities.',
            'icon' => 'fa-solid fa-people-group',
            'delay' => '.6s',
        ],
        [
            'title' => 'Customer-Facing Applications',
            'description' => 'Mobile and web products that make it easier for users to access services, submit requests and stay connected.',
            'icon' => 'fa-solid fa-mobile-screen-button',
            'delay' => '.7s',
        ],
    ];
    $faqs = [
        ['question' => 'Does Clicks build both websites and mobile applications?', 'answer' => 'Yes. We build responsive websites, business web applications and mobile applications designed around your users, devices, workflows and business goals.'],
        ['question' => 'Can you improve an existing website or mobile app?', 'answer' => 'Yes. We can review an existing digital product and help improve its structure, usability, performance, responsiveness, features or overall user experience.'],
        ['question' => 'What makes a website or app ready for growth?', 'answer' => 'A growth-ready product combines clear user experience, responsive design, maintainable architecture, secure integrations, reliable performance and a structure that can evolve as requirements change.'],
    ];
@endphp

<x-app-layout
    title="Web & Mobile App Development | Clicks Technology Limited"
    :description="$description"
    keywords="web development Nigeria, mobile app development Nigeria, responsive websites, UI UX design, e-commerce development, Clicks Technology Limited"
>
    <x-service-detail-page
        :title="$title"
        :description="$description"
        hero-title="Digital Experiences Built <br> for Every Screen."
        hero-description="We design and develop responsive websites and modern mobile applications that help organizations connect with users, improve service delivery and grow digitally."
        section-eyebrow="WEB &amp; MOBILE APP DEVELOPMENT"
        section-title="Create Better <br> Digital Experiences."
        section-description="From responsive websites to mobile applications, we build intuitive and reliable products that are easy to use, maintain and scale."
        :capabilities="$capabilities"
        :industries="$industries"
        :faqs="$faqs"
        cta-eyebrow="READY TO BUILD YOUR DIGITAL EXPERIENCE?"
        cta-title="Let’s Create Something People Love to Use."
        cta-description="Talk to Clicks Technology Limited about a responsive website or mobile application built around your users and business goals."
    />
</x-app-layout>
