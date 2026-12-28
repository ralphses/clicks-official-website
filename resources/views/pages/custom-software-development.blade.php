@php
    $title = 'Custom Software Development';
    $description = 'Secure, scalable software solutions designed around your business goals, workflows and growth plans.';
    $capabilities = [
        [
            'title' => 'Business Process Applications',
            'description' => 'Custom systems that simplify workflows, reduce manual work and improve operational efficiency.',
            'icon' => 'assets/img/home-2/service-icon-1.svg',
            'delay' => '.2s',
        ],
        [
            'title' => 'Enterprise Software Solutions',
            'description' => 'Scalable platforms built to support complex business operations, teams and organizational growth.',
            'icon' => 'assets/img/home-2/service-icon-2.svg',
            'delay' => '.3s',
        ],
        [
            'title' => 'Customer Portals',
            'description' => 'Secure digital portals that improve communication, service delivery and customer self-service.',
            'icon' => 'assets/img/home-2/service-icon-3.svg',
            'delay' => '.4s',
        ],
        [
            'title' => 'Workflow Automation',
            'description' => 'Software that automates repetitive tasks, connects teams and keeps important processes moving.',
            'icon' => 'assets/img/home-2/service-icon-4.svg',
            'delay' => '.5s',
        ],
        [
            'title' => 'Data & Reporting Systems',
            'description' => 'Centralized systems that organize business data and provide clearer operational insights.',
            'icon' => 'assets/img/home-2/service-icon-5.svg',
            'delay' => '.6s',
        ],
        [
            'title' => 'Software Modernization',
            'description' => 'Improve outdated systems with modern architecture, better usability and stronger performance.',
            'icon' => 'assets/img/home-2/service-icon-6.svg',
            'delay' => '.7s',
        ],
    ];
    $industries = [
        [
            'title' => 'Financial Operations',
            'description' => 'Internal platforms, approvals, reporting and workflow systems for financial teams.',
            'icon' => 'fa-solid fa-building-columns',
            'delay' => '.2s',
        ],
        [
            'title' => 'Education Management',
            'description' => 'Student, school, learning and administration systems that simplify education delivery.',
            'icon' => 'fa-solid fa-graduation-cap',
            'delay' => '.3s',
        ],
        [
            'title' => 'Healthcare Operations',
            'description' => 'Digital tools that improve coordination, records, scheduling and service workflows.',
            'icon' => 'fa-solid fa-heart-pulse',
            'delay' => '.4s',
        ],
        [
            'title' => 'Retail & Commerce',
            'description' => 'Inventory, order, customer and business management systems for growing commerce operations.',
            'icon' => 'fa-solid fa-cart-shopping',
            'delay' => '.5s',
        ],
        [
            'title' => 'Property Management',
            'description' => 'Platforms for listings, tenants, property operations, reporting and client communication.',
            'icon' => 'fa-solid fa-house',
            'delay' => '.6s',
        ],
        [
            'title' => 'Professional Workflows',
            'description' => 'Custom systems for managing clients, projects, documents, teams and service delivery.',
            'icon' => 'fa-solid fa-briefcase',
            'delay' => '.7s',
        ],
    ];
    $faqs = [
        ['question' => 'What is custom software development?', 'answer' => 'Custom software development creates a digital system around your organization’s specific workflows, users, goals and operational requirements instead of forcing your business into a generic tool.'],
        ['question' => 'Can Clicks modernize an existing business system?', 'answer' => 'Yes. We can review existing software, identify improvement opportunities and plan modernization work that improves usability, performance, maintainability and scalability.'],
        ['question' => 'What types of organizations can use custom software?', 'answer' => 'Clicks can design custom software for businesses, institutions and professional teams that need better workflows, customer portals, reporting, automation or operational coordination.'],
    ];
@endphp

<x-app-layout
    title="Custom Software Development | Clicks Technology Limited"
    :description="$description"
    keywords="custom software development Nigeria, business software solutions, enterprise software, workflow automation, Clicks Technology Limited"
>
    <x-service-detail-page
        :title="$title"
        :description="$description"
        hero-title="Software Built Around <br> Your Business."
        hero-description="We design and develop secure, scalable software solutions that fit your workflows, solve complex challenges and support long-term growth."
        section-eyebrow="CUSTOM SOFTWARE DEVELOPMENT"
        section-title="From Business Needs to <br> Powerful Digital Products."
        section-description="We turn ideas, processes and operational challenges into reliable software that helps your organization work smarter and serve its customers better."
        :capabilities="$capabilities"
        :industries="$industries"
        :faqs="$faqs"
        cta-eyebrow="READY TO BUILD YOUR SYSTEM?"
        cta-title="Let’s Turn Your Business Challenge Into Software."
        cta-description="Talk to Clicks Technology Limited about a secure, scalable software solution designed around your goals."
    />
</x-app-layout>
