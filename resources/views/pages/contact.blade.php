<x-app-layout
    title="Contact Us | Clicks Technology Limited"
    description="Contact Clicks Technology Limited about software development, digital transformation, systems integration and technology consulting services."
    keywords="contact Clicks Technology Limited, hello@clickstechnology.com, software development consultation Nigeria, digital transformation contact"
>
    <main id="main-content" class="clicks-contact-page">
        <!-- Breadcrumb Section Start -->
        <div class="breadcrumb-wrapper bg-cover" style="background-image: url('{{ asset('assets/img/inner-page/breadcrumb.png') }}');">
            <div class="container">
                <div class="page-heading">
                    <div class="breadcrumb-sub-title">
                        <ul class="breadcrumb-items wow fadeInUp" data-wow-delay=".3s">
                            <li><a href="{{ route('home') }}"><i class="fa-solid fa-house"></i> Home</a></li>
                            <li><i class="fa-solid fa-chevron-right"></i></li>
                            <li>Contact Us</li>
                        </ul>
                        <h1 class="wow fadeInUp" data-wow-delay=".5s">Let’s Build Something <br> That Matters.</h1>
                        <p class="wow fadeInUp" data-wow-delay=".7s">Have a business challenge, product idea or digital transformation goal? Talk to Clicks Technology Limited about building a secure, scalable and practical technology solution.</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Contact Introduction and Form Section Start -->
        <section class="clicks-contact-intro-section section-padding">
            <div class="container">
                <div class="clicks-contact-grid">
                    <div class="clicks-contact-intro wow fadeInUp" data-wow-delay=".2s">
                        <div class="section-title style-2">
                            <div class="tz-sub-tilte tz-sub-anim tx-subTitle"><span class="sub-title">START A CONVERSATION</span></div>
                            <h2 class="tx-title sec_title tz-itm-title tz-itm-anim">Tell Us What You’re Building.</h2>
                        </div>
                        <p>Whether you need a new website, custom software, business automation or an integrated digital platform, share your goals with us and we’ll help you identify the right next step.</p>
                        <p>We work with businesses, institutions and organizations that want to use technology to improve operations, serve people better and create sustainable growth.</p>
                        <div class="clicks-contact-details">
                            <div class="clicks-contact-detail"><span class="clicks-contact-icon"><i class="fa-regular fa-envelope"></i></span><div><span>Email</span><a href="mailto:hello@clickstechnology.com">hello@clickstechnology.com</a></div></div>
                            <div class="clicks-contact-detail"><span class="clicks-contact-icon"><i class="fa-regular fa-phone"></i></span><div><span>Phone</span><a href="tel:+2347035002025">+234 703 500 2025</a></div></div>
                            <div class="clicks-contact-detail"><span class="clicks-contact-icon"><i class="fa-brands fa-whatsapp"></i></span><div><span>WhatsApp</span><a href="https://wa.me/2347035002025" target="_blank" rel="noopener noreferrer">Chat with us on WhatsApp</a></div></div>
                            <div class="clicks-contact-detail"><span class="clicks-contact-icon"><i class="fa-solid fa-location-dot"></i></span><div><span>Location</span><strong>Ajah, Lagos State, Nigeria</strong></div></div>
                        </div>
                    </div>

                    <div class="clicks-contact-form-card wow fadeInUp" data-wow-delay=".4s" id="contact-form">
                        <h3>How Can We Help?</h3>
                        @if (request()->query('submitted'))
                            <div class="clicks-legal-callouts" role="status"><div><h3>Enquiry received</h3><p>Thank you. Your message has been sent to Clicks Technology Limited. We will respond using the contact details you provided.</p></div></div>
                        @endif
                        @if ($errors->any())
                            <div class="clicks-legal-callouts" role="alert"><div><h3>Please review your enquiry</h3><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div></div>
                        @endif
                        <form action="{{ route('contact.submit') }}" method="post" class="clicks-contact-form" aria-label="Contact enquiry form">
                            @csrf
                            <input type="text" name="website" class="d-none" tabindex="-1" autocomplete="off" aria-hidden="true">
                            <div class="clicks-form-grid">
                                <div class="clicks-form-field"><label for="full-name">Full Name</label><input id="full-name" name="full_name" type="text" value="{{ old('full_name') }}" placeholder="Your full name" autocomplete="name" required></div>
                                <div class="clicks-form-field"><label for="organization">Business or Organization</label><input id="organization" name="organization" type="text" value="{{ old('organization') }}" placeholder="Your organization" autocomplete="organization"></div>
                                <div class="clicks-form-field"><label for="official-email">Official Email Address</label><input id="official-email" name="email" type="email" value="{{ old('email') }}" placeholder="you@company.com" autocomplete="email" required></div>
                                <div class="clicks-form-field"><label for="phone-number">Phone Number</label><input id="phone-number" name="phone" type="tel" value="{{ old('phone') }}" placeholder="+234 ..." autocomplete="tel"></div>
                                <div class="clicks-form-field clicks-form-field-full"><label for="service-required">Service Required</label><select id="service-required" name="service" required><option value="">Select a service</option><option {{ old('service') === 'Custom Software Development' ? 'selected' : '' }}>Custom Software Development</option><option {{ old('service') === 'Web & Mobile App Development' ? 'selected' : '' }}>Web &amp; Mobile App Development</option><option {{ old('service') === 'API & Systems Integration' ? 'selected' : '' }}>API &amp; Systems Integration</option><option {{ old('service') === 'AI & Business Automation' ? 'selected' : '' }}>AI &amp; Business Automation</option><option {{ old('service') === 'Cloud, DevOps & Infrastructure' ? 'selected' : '' }}>Cloud, DevOps &amp; Infrastructure</option><option {{ old('service') === 'Technology Consulting & Digital Transformation' ? 'selected' : '' }}>Technology Consulting &amp; Digital Transformation</option><option {{ old('service') === 'General Enquiry' ? 'selected' : '' }}>General Enquiry</option></select></div>
                                <div class="clicks-form-field clicks-form-field-full"><label for="project-details">Project Details</label><textarea id="project-details" name="message" rows="5" placeholder="Tell us about your goals, challenge or project idea" required>{{ old('message') }}</textarea></div>
                            </div>
                            <label class="clicks-consent"><input type="checkbox" name="privacy_consent" value="1" required {{ old('privacy_consent') ? 'checked' : '' }}><span>I agree that Clicks Technology Limited may use the information provided to respond to my enquiry. <a href="{{ route('privacy-policy') }}">Privacy Policy</a></span></label>
                            <button class="theme-btn-main style-2" type="submit"><span class="theme-btn-arrow-left"><i class="fa-solid fa-arrow-up-right"></i></span><span class="theme-btn">Send Enquiry</span><span class="theme-btn-arrow-right"><i class="fa-solid fa-arrow-up-right"></i></span></button>
                        </form>
                    </div>
                </div>
            </div>
        </section>

        <!-- Verified Company Information Section Start -->
        <section class="clicks-company-info-section section-padding" aria-labelledby="company-info-title">
            <div class="container">
                <div class="clicks-company-info-card">
                    <div class="section-title style-2">
                        <div class="tz-sub-tilte tz-sub-anim tx-subTitle"><span class="sub-title">COMPANY INFORMATION</span></div>
                        <h2 class="tx-title sec_title tz-itm-title tz-itm-anim" id="company-info-title">CLICKS TECHNOLOGY LIMITED</h2>
                    </div>
                    <div class="clicks-company-info-grid">
                        <div><span>Company Type</span><strong>Private Company Limited by Shares</strong></div>
                        <div><span>RC Number</span><strong>9362544</strong></div>
                        <div><span>Date of Registration</span><strong>February 23, 2026</strong></div>
                        <div class="clicks-company-address"><span>Registered Address</span><strong>31, Duchess Lane, Crown Estate, Off Lekki-Epe Expressway, Ajah, Lagos State, Nigeria</strong></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Registered Office Map Section Start -->
        <section class="clicks-map-section section-padding" aria-labelledby="registered-office-title">
            <div class="container">
                <div class="clicks-map-grid">
                    <div class="clicks-map-copy">
                        <div class="section-title style-2">
                            <div class="tz-sub-tilte tz-sub-anim tx-subTitle"><span class="sub-title">FIND OUR REGISTERED OFFICE</span></div>
                            <h2 class="tx-title sec_title tz-itm-title tz-itm-anim" id="registered-office-title">Visit Clicks Technology Limited.</h2>
                        </div>
                        <p>Our registered office is located in Ajah, Lagos State, Nigeria.</p>
                        <address>31, Duchess Lane, Crown Estate,<br>Off Lekki-Epe Expressway,<br>Ajah, Lagos State, Nigeria</address>
                        <a class="clicks-map-link" href="https://www.google.com/maps/search/?api=1&amp;query=31%2C%20Duchess%20Lane%2C%20Crown%20Estate%2C%20Off%20Lekki-Epe%20Expressway%2C%20Ajah%2C%20Lagos%20State%2C%20Nigeria" target="_blank" rel="noopener noreferrer">Open in Google Maps <i class="fa-solid fa-arrow-up-right"></i></a>
                    </div>
                    <div class="clicks-map-frame"><iframe title="Map showing the registered office of Clicks Technology Limited" src="https://www.google.com/maps?q=31%2C%20Duchess%20Lane%2C%20Crown%20Estate%2C%20Off%20Lekki-Epe%20Expressway%2C%20Ajah%2C%20Lagos%20State%2C%20Nigeria&amp;output=embed" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe></div>
                </div>
            </div>
        </section>

        <!-- What Happens Next Section Start -->
        <section class="clicks-next-steps-section section-padding" aria-labelledby="next-steps-title">
            <div class="container">
                <div class="section-title style-2 text-center"><div class="tz-sub-tilte tz-sub-anim tx-subTitle"><span class="sub-title">WHAT HAPPENS NEXT</span></div><h2 class="tx-title sec_title tz-itm-title tz-itm-anim" id="next-steps-title">A Clear Next Step Starts Here.</h2></div>
                <div class="clicks-next-steps-grid">
                    <article class="clicks-next-step wow fadeInUp" data-wow-delay=".2s"><span>01</span><h3>Share Your Goals</h3><p>Tell us what you want to build, improve or solve.</p></article>
                    <article class="clicks-next-step wow fadeInUp" data-wow-delay=".3s"><span>02</span><h3>Discuss the Direction</h3><p>Explore the requirements and possible technology approach.</p></article>
                    <article class="clicks-next-step wow fadeInUp" data-wow-delay=".4s"><span>03</span><h3>Plan the Way Forward</h3><p>Identify the next practical step for your project.</p></article>
                </div>
            </div>
        </section>

        <!-- FAQ Section Start -->
        <section class="faq-section fix section-padding" aria-labelledby="contact-faq-title">
            <div class="container">
                <div class="section-title-area align-items-center"><div class="section-title mb-0"><div class="tz-sub-tilte tz-sub-anim tx-subTitle"><span class="sub-title">QUESTIONS? WE’RE HERE TO HELP</span></div><h2 class="tx-title sec_title tz-itm-title tz-itm-anim" id="contact-faq-title">Frequently Asked Questions</h2></div><a class="theme-btn-main style-2" href="mailto:hello@clickstechnology.com"><span class="theme-btn-arrow-left"><i class="fa-solid fa-arrow-up-right"></i></span><span class="theme-btn">Email Us</span><span class="theme-btn-arrow-right"><i class="fa-solid fa-arrow-up-right"></i></span></a></div>
                <div class="faq-items-1"><ul class="accordion-box">
                    <li class="accordion block active-block"><div class="acc-btn active"><div class="number">01.</div>What services does Clicks Technology Limited provide?<div class="icon fa-regular fa-plus"></div></div><div class="acc-content current"><div class="content"><div class="text">Clicks provides custom software development, web and mobile applications, systems integration, AI and business automation, cloud infrastructure and technology consulting.</div></div></div></li>
                    <li class="accordion block wow fadeInUp" data-wow-delay=".2s"><div class="acc-btn"><div class="number">02.</div>Who can work with Clicks?<div class="icon fa-regular fa-plus"></div></div><div class="acc-content"><div class="content"><div class="text">Clicks works with businesses, institutions and organizations seeking practical digital solutions.</div></div></div></li>
                    <li class="accordion block wow fadeInUp" data-wow-delay=".4s"><div class="acc-btn"><div class="number">03.</div>How do I start a project?<div class="icon fa-regular fa-plus"></div></div><div class="acc-content"><div class="content"><div class="text">Submit an enquiry with your organization details, project goals and the type of support you need.</div></div></div></li>
                    <li class="accordion block wow fadeInUp" data-wow-delay=".6s"><div class="acc-btn"><div class="number">04.</div>Can Clicks improve an existing website or system?<div class="icon fa-regular fa-plus"></div></div><div class="acc-content"><div class="content"><div class="text">Yes. Existing websites, applications, workflows and integrations can be reviewed for improvement opportunities.</div></div></div></li>
                    <li class="accordion block wow fadeInUp" data-wow-delay=".8s"><div class="acc-btn"><div class="number">05.</div>Where is Clicks Technology Limited registered?<div class="icon fa-regular fa-plus"></div></div><div class="acc-content"><div class="content"><div class="text">Clicks Technology Limited is registered at 31, Duchess Lane, Crown Estate, Off Lekki-Epe Expressway, Ajah, Lagos State, Nigeria.</div></div></div></li>
                </ul></div>
            </div>
        </section>

        <!-- Final CTA Section Start -->
        <section class="about-final-cta-section section-padding" aria-labelledby="contact-final-cta-title"><div class="container"><div class="about-final-cta wow fadeInUp"><div class="about-final-cta-content"><span class="about-final-cta-eyebrow">READY TO MOVE FORWARD?</span><h2 id="contact-final-cta-title">Let’s Turn Your Vision Into Value.</h2><p>Start a conversation with Clicks Technology Limited about your next digital project.</p><a class="theme-btn-main style-2" href="mailto:hello@clickstechnology.com"><span class="theme-btn-arrow-left"><i class="fa-solid fa-arrow-up-right"></i></span><span class="theme-btn">Let’s Talk</span><span class="theme-btn-arrow-right"><i class="fa-solid fa-arrow-up-right"></i></span></a></div></div></div></section>
    </main>
</x-app-layout>
