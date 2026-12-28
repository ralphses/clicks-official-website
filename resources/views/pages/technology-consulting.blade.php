@php
    $title = 'Technology Consulting & Digital Transformation';
    $description = 'Get practical technology guidance to modernize operations, improve efficiency and support long-term growth.';
    $capabilities = [
        [
            'title' => 'Technology Strategy',
            'description' => 'Define a clear technology roadmap aligned with your business priorities, resources and growth plans.',
            'icon' => 'assets/img/home-2/service-icon-1.svg',
            'delay' => '.2s',
        ],
        [
            'title' => 'Digital Transformation Planning',
            'description' => 'Identify practical opportunities to modernize processes, improve efficiency and create better experiences.',
            'icon' => 'assets/img/home-2/service-icon-2.svg',
            'delay' => '.3s',
        ],
        [
            'title' => 'Process & Workflow Assessment',
            'description' => 'Review how work gets done and uncover opportunities for simplification, automation and improvement.',
            'icon' => 'assets/img/home-2/service-icon-3.svg',
            'delay' => '.4s',
        ],
        [
            'title' => 'Systems & Architecture Advisory',
            'description' => 'Evaluate technology environments and recommend scalable systems, architectures and integration approaches.',
            'icon' => 'assets/img/home-2/service-icon-4.svg',
            'delay' => '.5s',
        ],
        [
            'title' => 'Product & Innovation Advisory',
            'description' => 'Shape digital product ideas, validate opportunities and plan solutions that address real user needs.',
            'icon' => 'assets/img/home-2/service-icon-5.svg',
            'delay' => '.6s',
        ],
        [
            'title' => 'Technology Roadmaps & Execution Support',
            'description' => 'Turn strategy into an actionable plan with priorities, milestones and practical implementation guidance.',
            'icon' => 'assets/img/home-2/service-icon-6.svg',
            'delay' => '.7s',
        ],
    ];
    $industries = [
        [
            'title' => 'Financial Services',
            'description' => 'Modernize operations, improve customer journeys and make technology investments with greater clarity.',
            'icon' => 'fa-solid fa-building-columns',
            'delay' => '.2s',
        ],
        [
            'title' => 'Education & E-Learning',
            'description' => 'Plan digital platforms and processes that improve learning, administration and institutional efficiency.',
            'icon' => 'fa-solid fa-graduation-cap',
            'delay' => '.3s',
        ],
        [
            'title' => 'Healthcare & Wellness',
            'description' => 'Identify practical technology opportunities that improve coordination, access and service delivery.',
            'icon' => 'fa-solid fa-heart-pulse',
            'delay' => '.4s',
        ],
        [
            'title' => 'Retail & E-Commerce',
            'description' => 'Strengthen digital commerce, customer experiences, operations and growth capabilities.',
            'icon' => 'fa-solid fa-cart-shopping',
            'delay' => '.5s',
        ],
        [
            'title' => 'Property & Real Estate',
            'description' => 'Improve property systems, client services, reporting and digital workflows.',
            'icon' => 'fa-solid fa-house',
            'delay' => '.6s',
        ],
        [
            'title' => 'Professional Services',
            'description' => 'Modernize internal operations, client delivery, collaboration and knowledge management.',
            'icon' => 'fa-solid fa-briefcase',
            'delay' => '.7s',
        ],
    ];
    $faqs = [
        ['question' => 'What does technology consulting involve?', 'answer' => 'Technology consulting helps organizations understand their challenges, evaluate opportunities and define a practical technology direction aligned with business priorities and available resources.'],
        ['question' => 'When should a business consider digital transformation?', 'answer' => 'Digital transformation can be useful when existing systems, processes or customer experiences make it harder to operate efficiently, serve users well or support future growth.'],
        ['question' => 'Does Clicks provide implementation support after strategy?', 'answer' => 'Where agreed for a project, Clicks can support the transition from strategy into design, development, integration, delivery and continuous improvement.'],
    ];
@endphp

<x-app-layout
    title="Technology Consulting & Digital Transformation | Clicks Technology Limited"
    :description="$description"
    keywords="technology consulting Nigeria, digital transformation, technology strategy, business process improvement, technology advisory, Clicks Technology Limited"
>
    <x-service-detail-page
        :title="$title"
        :description="$description"
        hero-title="Turn Technology Into a <br> Clear Business Advantage."
        hero-description="We help organizations make better technology decisions, modernize their operations and build a practical path toward sustainable digital growth."
        section-eyebrow="TECHNOLOGY CONSULTING &amp; DIGITAL TRANSFORMATION"
        section-title="Clarity for Every <br> Digital Decision."
        section-description="We work with your team to understand challenges, identify opportunities and define the right technology direction for your organization."
        :capabilities="$capabilities"
        :industries="$industries"
        :faqs="$faqs"
        cta-eyebrow="READY TO MOVE FORWARD WITH CLARITY?"
        cta-title="Let’s Design Your Next Digital Move."
        cta-description="Talk to Clicks Technology Limited about a practical technology strategy built around your organization’s goals."
    />
</x-app-layout>
