@php
    $title = 'Cloud, DevOps & Infrastructure';
    $description = 'Build reliable, scalable technology infrastructure with cloud solutions, deployment workflows and performance in mind.';
    $capabilities = [
        [
            'title' => 'Cloud Strategy & Migration',
            'description' => 'Plan and move workloads to the right cloud environment with clear goals, practical steps and minimal disruption.',
            'icon' => 'assets/img/home-2/service-icon-1.svg',
            'delay' => '.2s',
        ],
        [
            'title' => 'Cloud Infrastructure Design',
            'description' => 'Design secure and scalable infrastructure that supports applications, users, data and business operations.',
            'icon' => 'assets/img/home-2/service-icon-2.svg',
            'delay' => '.3s',
        ],
        [
            'title' => 'CI/CD & Deployment Automation',
            'description' => 'Improve software delivery with repeatable build, testing and deployment workflows.',
            'icon' => 'assets/img/home-2/service-icon-3.svg',
            'delay' => '.4s',
        ],
        [
            'title' => 'Monitoring & Performance',
            'description' => 'Monitor infrastructure and applications to identify issues, improve reliability and support better performance.',
            'icon' => 'assets/img/home-2/service-icon-4.svg',
            'delay' => '.5s',
        ],
        [
            'title' => 'Security & Reliability',
            'description' => 'Strengthen technology environments through practical security controls, resilience planning and operational best practices.',
            'icon' => 'assets/img/home-2/service-icon-5.svg',
            'delay' => '.6s',
        ],
        [
            'title' => 'Infrastructure Support & Optimization',
            'description' => 'Keep systems healthy, efficient and aligned with changing business and technical requirements.',
            'icon' => 'assets/img/home-2/service-icon-6.svg',
            'delay' => '.7s',
        ],
    ];
    $industries = [
        [
            'title' => 'Financial Services',
            'description' => 'Secure and reliable infrastructure for financial platforms, transaction systems and reporting environments.',
            'icon' => 'fa-solid fa-building-columns',
            'delay' => '.2s',
        ],
        [
            'title' => 'Education & E-Learning',
            'description' => 'Scalable technology environments for learning platforms, student systems and digital administration.',
            'icon' => 'fa-solid fa-graduation-cap',
            'delay' => '.3s',
        ],
        [
            'title' => 'Healthcare & Wellness',
            'description' => 'Reliable infrastructure that supports digital services, coordination systems and operational applications.',
            'icon' => 'fa-solid fa-heart-pulse',
            'delay' => '.4s',
        ],
        [
            'title' => 'Retail & E-Commerce',
            'description' => 'High-performing environments for online stores, payment systems, inventory and customer platforms.',
            'icon' => 'fa-solid fa-cart-shopping',
            'delay' => '.5s',
        ],
        [
            'title' => 'Property & Real Estate',
            'description' => 'Stable infrastructure for property platforms, listings, client management and reporting tools.',
            'icon' => 'fa-solid fa-house',
            'delay' => '.6s',
        ],
        [
            'title' => 'Growing Businesses',
            'description' => 'Flexible cloud environments that help organizations scale their products, teams and operations responsibly.',
            'icon' => 'fa-solid fa-briefcase',
            'delay' => '.7s',
        ],
    ];
    $faqs = [
        ['question' => 'What do cloud and infrastructure services include?', 'answer' => 'They can include cloud strategy, infrastructure design, migration planning, deployment workflows, monitoring, performance improvement, reliability and operational support.'],
        ['question' => 'Can Clicks help improve our deployment process?', 'answer' => 'Yes. We can help organizations establish clearer build, testing and deployment workflows that support more repeatable software delivery and easier operational management.'],
        ['question' => 'Is cloud infrastructure suitable for growing businesses?', 'answer' => 'Cloud environments can provide flexible capacity and operational options for growing organizations when they are designed with appropriate security, performance, cost and reliability considerations.'],
    ];
@endphp

<x-app-layout
    title="Cloud, DevOps & Infrastructure | Clicks Technology Limited"
    :description="$description"
    keywords="cloud infrastructure Nigeria, DevOps services, cloud migration, CI CD automation, infrastructure support, Clicks Technology Limited"
>
    <x-service-detail-page
        :title="$title"
        :description="$description"
        hero-title="Infrastructure Built <br> to Scale With You."
        hero-description="We design reliable cloud and infrastructure solutions that support performance, security, smooth deployments and long-term business growth."
        section-eyebrow="CLOUD, DEVOPS &amp; INFRASTRUCTURE"
        section-title="Build a Stronger <br> Foundation for Growth."
        section-description="We help organizations build, deploy and manage technology environments that are reliable, scalable and ready for what comes next."
        :capabilities="$capabilities"
        :industries="$industries"
        :faqs="$faqs"
        cta-eyebrow="READY TO BUILD ON A STRONGER FOUNDATION?"
        cta-title="Let’s Prepare Your Technology for What’s Next."
        cta-description="Talk to Clicks Technology Limited about cloud, DevOps and infrastructure solutions built around your performance and growth goals."
    />
</x-app-layout>
