@extends('site.layout')

@section('content')
@include('site.partials.page-hero', [
    'eyebrow' => 'Blog',
    'h1' => 'Notes on Laravel, custom CRMs <span class="accent">and hiring developers</span>',
    'lead' => 'Practical articles for business owners and agencies, written by the people who build the software.',
    'buttons' => false,
])

<section class="section">
    <div class="wrap grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @foreach ($posts as $post)
            @include('site.partials.post-card', ['post' => $post])
        @endforeach
    </div>
</section>

@include('site.partials.cta-band', ['where' => 'blog-band'])
@endsection
