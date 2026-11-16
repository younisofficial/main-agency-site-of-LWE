@extends('site.layout')
@php use App\Support\Site; $updated = '13 November 2026'; @endphp

@section('content')
@include('site.partials.page-hero', [
    'eyebrow' => 'Legal',
    'h1' => 'Privacy policy',
    'lead' => 'What personal information GrowmioTech collects through this website, why, and what you can ask us to do with it. Written in plain English.',
    'buttons' => false,
])

<section class="section !pt-12">
    <div class="wrap">
        <div class="article mx-auto max-w-3xl">
            <p class="text-muted">Last updated: {{ $updated }}</p>

            <h2>Who we are</h2>
            <p>This website, {{ config('agency.domain') }}, is run by {{ config('agency.name') }}, a web development studio based in {{ config('agency.city') }}, Pakistan. In this policy, “we”, “us” and “our” mean {{ config('agency.name') }}. If you have any question about your information, email <a href="mailto:{{ Site::email() }}">{{ Site::email() }}</a>.</p>

            <h2>The short version</h2>
            <ul>
                <li>We only collect what you choose to send us, plus basic technical data every website receives.</li>
                <li>We use it to reply to you, arrange calls and run this website. We do not sell it.</li>
                <li>You can ask to see, correct or delete your information at any time.</li>
            </ul>

            <h2>What we collect</h2>
            <h3>Information you give us</h3>
            <ul>
                <li><strong>Contact form:</strong> your name, email, and anything else you choose to add, such as your company, country, phone or WhatsApp number, budget and project details.</li>
                <li><strong>Call booking:</strong> your name, email, the time you picked, your time zone, and any optional details you add, such as company, country, phone and project notes.</li>
                <li><strong>Email and WhatsApp:</strong> whatever you send us when you contact us directly.</li>
            </ul>
            <h3>Information collected automatically</h3>
            <ul>
                <li><strong>Server logs:</strong> like most websites, our hosting records technical details such as IP address, browser type and the pages requested. We use these to keep the site secure and working.</li>
                <li><strong>Cookies:</strong> the site uses a small number of essential cookies, for example to protect forms against misuse and to remember a form submission. They are needed for the site to work.</li>
                <li><strong>Analytics:</strong> if Google Analytics is switched on, it uses cookies to tell us in general terms how visitors use the site, for example which pages are read and which buttons are clicked. We use this to improve the site, not to identify you.</li>
            </ul>

            <h2>How we use it</h2>
            <ul>
                <li>To reply to your enquiry and talk about your project</li>
                <li>To arrange, confirm and, if needed, rearrange a call you booked</li>
                <li>To send you a quote, proposal or the follow-up you asked for</li>
                <li>To keep this website secure and understand how it is used</li>
                <li>To meet legal, tax or accounting obligations if we work together</li>
            </ul>
            <p>We do not send marketing emails unless you have asked for them, and we never sell or rent your personal information.</p>

            <h2>Who we share it with</h2>
            <p>We share information only with service providers that help us run the website and our business, and only as far as they need it:</p>
            <ul>
                <li><strong>Web hosting:</strong> our hosting provider stores the website and the messages and bookings sent through it.</li>
                <li><strong>Email:</strong> our email provider delivers and stores the emails we send and receive.</li>
                <li><strong>Google Analytics</strong>, if it is switched on.</li>
            </ul>
            <p>We may also disclose information if the law requires it. If we work with you on a project, we will agree in writing how any data in that project is handled. We are happy to sign your NDA or data processing terms.</p>

            <h2>Where your information is stored</h2>
            <p>We are based in Pakistan, and our providers may store information in other countries. Wherever it is stored, we take reasonable steps to keep it protected in line with this policy.</p>

            <h2>How long we keep it</h2>
            <p>We keep enquiries and booking details for as long as we need them to deal with your request and any work that follows, and for up to two years after our last contact. If we work together, we keep project and billing records for as long as accounting and legal rules require. After that we delete them.</p>

            <h2>Your rights</h2>
            <p>Depending on where you live, privacy laws such as Australia’s Privacy Act 1988 and the UAE’s Personal Data Protection Law give you rights over your information. In any case, you can ask us to:</p>
            <ul>
                <li>tell you what personal information we hold about you and give you a copy</li>
                <li>correct information that is wrong or out of date</li>
                <li>delete your information, unless we have to keep it by law</li>
                <li>stop contacting you</li>
            </ul>
            <p>Email <a href="mailto:{{ Site::email() }}">{{ Site::email() }}</a> and we will reply within 30 days. If you are unhappy with how we handled your request, you can complain to the privacy regulator in your country.</p>

            <h2>Security</h2>
            <p>The website uses HTTPS. Our admin area is password-protected, and the contact and booking forms are protected against spam and misuse. No website is perfectly secure, but we take care to protect what you send us.</p>

            <h2>Children</h2>
            <p>This website is for businesses and is not aimed at children. We do not knowingly collect information from anyone under 18.</p>

            <h2>Links to other websites</h2>
            <p>Our case studies link to live websites we have built. Those sites have their own privacy policies, and we are not responsible for them.</p>

            <h2>Changes to this policy</h2>
            <p>If we change this policy, we will update it on this page and change the date at the top.</p>

            <h2>Contact</h2>
            <p>{{ config('agency.name') }}, {{ config('agency.city') }}, Punjab, Pakistan. Email: <a href="mailto:{{ Site::email() }}">{{ Site::email() }}</a>. WhatsApp: <a href="{{ Site::whatsappUrl() }}" target="_blank" rel="noopener">{{ config('agency.phone_international') }}</a>.</p>
        </div>
    </div>
</section>
@endsection
