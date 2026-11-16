@extends('site.layout')

@section('content')
@include('site.partials.page-hero', [
    'eyebrow' => 'For businesses in the UAE',
    'h1' => 'Custom web apps, CRMs and Laravel development <span class="accent">for UAE businesses</span>',
    'lead' => 'We are based in Pakistan, one hour ahead of Dubai, so our working days line up almost exactly with yours. Custom systems, WhatsApp CRMs and Laravel work, without Dubai agency overheads.',
])

<section class="section">
    <div class="wrap grid gap-14 lg:grid-cols-[1.6fr_1fr]">
        <div class="space-y-5 text-lg">
            <h2>Why UAE businesses work with a remote team like ours</h2>
            <p>Many small and mid-sized companies in Dubai, Abu Dhabi and Sharjah run on WhatsApp, spreadsheets and a CRM that was set up years ago by someone who has since left. It works until it doesn’t: leads are missed, managers can’t see who replied to whom, and reports take a day to put together.</p>
            <p>A local agency can fix that, but often at a price that only makes sense for large companies. Freelance marketplaces are cheaper, but you can spend weeks finding someone reliable. We sit in between: a small, accountable studio you can talk to during your normal office hours, with real systems in production to show for it.</p>
            <p>To be clear about what we are: <strong>we don’t have an office in the UAE</strong>. We work remotely, on video calls, WhatsApp and email, and we show you working software every week so you never have to take our word for progress.</p>
        </div>
        <aside class="card h-max bg-cream">
            <h2 class="!text-xl">Working with us from the UAE</h2>
            <ul class="check-list mt-5 space-y-3">
                <li>Pakistan is 1 hour ahead of Dubai: same working day</li>
                <li>Quotes in USD or AED, whichever suits your accounts</li>
                <li>WhatsApp, email or Teams, whatever you already use</li>
                <li>NDA on request, and you own all the code</li>
                <li>A free 15-minute call before anything else</li>
            </ul>
        </aside>
    </div>
</section>

<section class="section bg-cream">
    <div class="wrap">
        <p class="eyebrow">What UAE clients ask us for</p>
        <h2>Popular projects for UAE teams</h2>
        <div class="mt-10 grid gap-6 md:grid-cols-2">
            <article class="card">
                <h3>WhatsApp CRM for sales and support</h3>
                <p class="mt-2 text-muted">One inbox for several WhatsApp numbers, chats assigned to people, broadcasts with seen tracking and a list of leads waiting for a reply. We built exactly this kind of system in <a href="/work/waflow-hub">WaFlow Hub</a>.</p>
                <a href="/services/crm-whatsapp-automation" class="link-arrow mt-4">CRM &amp; WhatsApp automation</a>
            </article>
            <article class="card">
                <h3>Custom CRM instead of a per-seat subscription</h3>
                <p class="mt-2 text-muted">A CRM shaped around how you actually sell, with the reports your manager asks for. Read our guide: <a href="/blog/custom-crm-vs-off-the-shelf-uae">custom CRM vs off-the-shelf for UAE businesses</a>.</p>
                <a href="/services/custom-web-app-development" class="link-arrow mt-4">Custom web apps</a>
            </article>
            <article class="card">
                <h3>Portals and internal tools</h3>
                <p class="mt-2 text-muted">Client portals, booking systems, staff dashboards and admin panels that replace a pile of spreadsheets.</p>
                <a href="/services/laravel-development" class="link-arrow mt-4">Laravel development</a>
            </article>
            <article class="card">
                <h3>AI features with a human in the loop</h3>
                <p class="mt-2 text-muted">Drafted replies, summaries and smart routing inside your existing tools, approved by your team before anything is sent.</p>
                <a href="/services/ai-integration" class="link-arrow mt-4">AI integrations</a>
            </article>
        </div>
        @include('site.partials.cta-buttons', ['class' => 'mt-10', 'where' => 'uae', 'whatsappText' => 'Hi GrowmioTech, I’m in the UAE and would like to discuss a project.'])
    </div>
</section>

<section class="section">
    <div class="wrap">
        <p class="eyebrow">Proof</p>
        <h2>Work we can show you</h2>
        <div class="mt-10 grid gap-6 md:grid-cols-3">
            @foreach ($work as $case)@include('site.partials.case-card', ['case' => $case])@endforeach
        </div>
    </div>
</section>

<section class="section bg-cream">
    <div class="wrap">
        <p class="eyebrow">Pricing</p>
        <h2>Fixed price, hourly or a monthly developer</h2>
        <div class="mt-10">@include('site.partials.engagements')</div>
        <p class="mt-8"><a href="/pricing" class="link-arrow">How pricing works</a></p>
    </div>
</section>

@include('site.partials.faq', ['faqs' => config('content.uae_faqs'), 'heading' => 'Questions from UAE businesses'])

@include('site.partials.cta-band', ['where' => 'uae-band'])
@endsection
