@php
    $title = 'API & Systems Integration';
    $description = 'Connect your platforms, services and business systems for reliable data flow and more efficient operations.';
    $capabilities = [
        [
            'title' => 'API Development',
            'description' => 'Secure and reliable APIs that allow applications, platforms and services to communicate effectively.',
            'icon' => 'assets/img/home-2/service-icon-1.svg',
            'delay' => '.2s',
        ],
        [
            'title' => 'Third-Party Integrations',
            'description' => 'Connect external tools, platforms and providers to extend your systems and improve business workflows.',
            'icon' => 'assets/img/home-2/service-icon-2.svg',
            'delay' => '.3s',
        ],
        [
            'title' => 'Payment Integration',
            'description' => 'Integrate payment services to support smoother, safer and more convenient digital transactions.',
            'icon' => 'assets/img/home-2/service-icon-3.svg',
            'delay' => '.4s',
        ],
        [
            'title' => 'Data Synchronization',
            'description' => 'Keep information consistent across systems through dependable data exchange and synchronization.',
            'icon' => 'assets/img/home-2/service-icon-4.svg',
            'delay' => '.5s',
        ],
        [
            'title' => 'Legacy System Integration',
            'description' => 'Connect existing systems with modern platforms while preserving important business processes and data.',
            'icon' => 'assets/img/home-2/service-icon-5.svg',
            'delay' => '.6s',
        ],
        [
            'title' => 'Integration Monitoring & Support',
            'description' => 'Monitor system connections, identify issues and maintain reliable integrations as your business evolves.',
            'icon' => 'assets/img/home-2/service-icon-6.svg',
            'delay' => '.7s',
        ],
    ];
    $industries = [
        [
            'title' => 'Financial Services',
            'description' => 'Connect banking, payment, accounting, reporting and customer systems for more efficient financial operations.',
            'icon' => 'fa-solid fa-building-columns',
            'delay' => '.2s',
        ],
        [
            'title' => 'Education & E-Learning',
            'description' => 'Integrate student, learning, payment, communication and administration platforms.',
            'icon' => 'fa-solid fa-graduation-cap',
            'delay' => '.3s',
        ],
        [
            'title' => 'Healthcare & Wellness',
            'description' => 'Connect scheduling, records, communication and operational systems to improve coordination.',
            'icon' => 'fa-solid fa-heart-pulse',
            'delay' => '.4s',
        ],
        [
            'title' => 'Retail & E-Commerce',
            'description' => 'Link storefronts, inventory, payment, fulfillment and customer management systems.',
            'icon' => 'fa-solid fa-cart-shopping',
            'delay' => '.5s',
        ],
        [
            'title' => 'Real Estate & Property',
            'description' => 'Synchronize property listings, client records, payment systems and reporting tools.',
            'icon' => 'fa-solid fa-house',
            'delay' => '.6s',
        ],
        [
            'title' => 'Professional Services',
            'description' => 'Connect project, client, finance, document and communication platforms across the organization.',
            'icon' => 'fa-solid fa-briefcase',
            'delay' => '.7s',
        ],
    ];
    $faqs = [
        ['question' => 'What is API and systems integration?', 'answer' => 'API and systems integration connects the platforms, applications and services your organization uses so information can move reliably between them and teams can work with better data.'],
        ['question' => 'Can Clicks integrate existing platforms?', 'answer' => 'Yes. We work with existing business systems and can plan practical integrations that improve data flow, reduce manual handoffs and support more efficient operations.'],
        ['question' => 'Can integrations include payments or external services?', 'answer' => 'Where appropriate, integrations can connect payment services, customer platforms, inventory systems, reporting tools and other approved external services according to the project requirements.'],
    ];
@endphp

<x-app-layout
    title="API & Systems Integration | Clicks Technology Limited"
    :description="$description"
    keywords="API integration Nigeria, systems integration, payment integration, data synchronization, legacy system integration, Clicks Technology Limited"
>
    <x-service-detail-page
        :title="$title"
        :description="$description"
        hero-title="Connect Every Part <br> of Your Business."
        hero-description="We integrate your platforms, services and business systems so information flows reliably, operations run smoothly and teams can work with better data."
        section-eyebrow="API &amp; SYSTEMS INTEGRATION"
        section-title="Make Your Systems <br> Work Better Together."
        section-description="We connect the tools your organization depends on, creating reliable data flow and more efficient processes across your digital environment."
        :capabilities="$capabilities"
        :industries="$industries"
        :faqs="$faqs"
        cta-eyebrow="READY TO CONNECT YOUR SYSTEMS?"
        cta-title="Let’s Build a More Connected Business."
        cta-description="Talk to Clicks Technology Limited about integrating the systems that power your organization."
    />
</x-app-layout>
