@php
    $title = 'AI & Business Automation';
    $description = 'Use intelligent automation to simplify repetitive work, improve decisions and increase productivity.';
    $capabilities = [
        [
            'title' => 'Workflow Automation',
            'description' => 'Automate routine processes, approvals and handoffs so work moves faster with less manual effort.',
            'icon' => 'assets/img/home-2/service-icon-1.svg',
            'delay' => '.2s',
        ],
        [
            'title' => 'AI-Powered Assistants',
            'description' => 'Intelligent assistants that help teams find information, respond to requests and complete everyday tasks.',
            'icon' => 'assets/img/home-2/service-icon-2.svg',
            'delay' => '.3s',
        ],
        [
            'title' => 'Document & Data Processing',
            'description' => 'Extract, organize and process information from documents and business data more efficiently.',
            'icon' => 'assets/img/home-2/service-icon-3.svg',
            'delay' => '.4s',
        ],
        [
            'title' => 'Business Process Intelligence',
            'description' => 'Use data and intelligent insights to identify bottlenecks, improve decisions and optimize operations.',
            'icon' => 'assets/img/home-2/service-icon-4.svg',
            'delay' => '.5s',
        ],
        [
            'title' => 'Customer Service Automation',
            'description' => 'Support customer interactions with automated responses, routing and self-service experiences.',
            'icon' => 'assets/img/home-2/service-icon-5.svg',
            'delay' => '.6s',
        ],
        [
            'title' => 'Custom AI Solutions',
            'description' => 'Purpose-built AI tools designed around your organization’s workflows, data and business objectives.',
            'icon' => 'assets/img/home-2/service-icon-6.svg',
            'delay' => '.7s',
        ],
    ];
    $industries = [
        [
            'title' => 'Financial Operations',
            'description' => 'Automate reporting, approvals, document handling and routine financial workflows.',
            'icon' => 'fa-solid fa-building-columns',
            'delay' => '.2s',
        ],
        [
            'title' => 'Education Administration',
            'description' => 'Simplify enrollment, communication, records and administrative processes.',
            'icon' => 'fa-solid fa-graduation-cap',
            'delay' => '.3s',
        ],
        [
            'title' => 'Healthcare Coordination',
            'description' => 'Improve scheduling, requests, communication and operational follow-up.',
            'icon' => 'fa-solid fa-heart-pulse',
            'delay' => '.4s',
        ],
        [
            'title' => 'Retail & E-Commerce',
            'description' => 'Automate customer support, order updates, inventory workflows and business reporting.',
            'icon' => 'fa-solid fa-cart-shopping',
            'delay' => '.5s',
        ],
        [
            'title' => 'Property Operations',
            'description' => 'Streamline inquiries, listings, tenant communication and property management tasks.',
            'icon' => 'fa-solid fa-house',
            'delay' => '.6s',
        ],
        [
            'title' => 'Professional Services',
            'description' => 'Automate client intake, project updates, document workflows and internal operations.',
            'icon' => 'fa-solid fa-briefcase',
            'delay' => '.7s',
        ],
    ];
    $faqs = [
        ['question' => 'What can AI and business automation help with?', 'answer' => 'Automation can simplify repetitive workflows, approvals, document handling, customer requests, reporting and other operational processes that consume time or create avoidable manual work.'],
        ['question' => 'Does AI automation replace our team?', 'answer' => 'The right automation should support people by reducing repetitive work, improving access to information and helping teams focus on decisions and activities that create greater value.'],
        ['question' => 'Can automation work with our existing systems?', 'answer' => 'Yes. Automation can often be connected to existing applications and workflows through APIs, integrations and carefully designed process improvements.'],
    ];
@endphp

<x-app-layout
    title="AI & Business Automation | Clicks Technology Limited"
    :description="$description"
    keywords="AI automation Nigeria, business process automation, AI solutions, workflow automation, intelligent automation, Clicks Technology Limited"
>
    <x-service-detail-page
        :title="$title"
        :description="$description"
        hero-title="Work Smarter. <br> Automate What Matters."
        hero-description="We use intelligent automation to simplify repetitive work, improve decision-making and help organizations operate with greater speed and efficiency."
        section-eyebrow="AI &amp; BUSINESS AUTOMATION"
        section-title="Turn Repetitive Work Into <br> Business Progress."
        section-description="We design practical automation solutions that help teams save time, reduce errors and focus on the work that creates the greatest value."
        :capabilities="$capabilities"
        :industries="$industries"
        :faqs="$faqs"
        cta-eyebrow="READY TO AUTOMATE WHAT MATTERS?"
        cta-title="Let’s Make Your Business Work Smarter."
        cta-description="Talk to Clicks Technology Limited about practical AI and automation solutions designed around your business goals."
    />
</x-app-layout>
