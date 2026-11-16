@extends('admin.layout')
@section('title', 'Meetings')

@section('body')
    @include('admin._bar')

    <main class="wrap">
        <h1>Meetings</h1>
        <p style="margin:0">Calls people booked on your website (growmiotech.com/book-a-call). Times are shown in Pakistan time.</p>

        @if (session('status'))<p class="ok" style="margin-top:14px">{{ session('status') }}</p>@endif

        <nav class="tabs">
            <a href="{{ route('admin.meetings') }}" class="tab {{ $show === 'upcoming' ? 'on' : '' }}">Upcoming ({{ $upcomingCount }})</a>
            <a href="{{ route('admin.meetings', ['show' => 'past']) }}" class="tab {{ $show === 'past' ? 'on' : '' }}">Past &amp; cancelled</a>
        </nav>

        @forelse ($meetings as $m)
            <article class="card {{ $m->status === 'booked' ? 'new' : '' }}">
                <div class="top">
                    <span class="name">{{ $m->name }} @if ($m->status !== 'booked')<span class="badge">{{ strtoupper($m->status) }}</span>@endif</span>
                    <span class="date">{{ $m->startIn(config('booking.timezone')) }} PKT</span>
                </div>
                <dl>
                    <dt>Their time</dt><dd>{{ $m->startIn($m->timezone) }} ({{ $m->timezone }})</dd>
                    <dt>Email</dt><dd><a href="mailto:{{ $m->email }}">{{ $m->email }}</a></dd>
                    @if ($m->company)<dt>Company</dt><dd>{{ $m->company }}</dd>@endif
                    @if ($m->country)<dt>Country</dt><dd>{{ $m->country }}</dd>@endif
                    @if ($m->phone)<dt>Phone</dt><dd><a href="https://wa.me/{{ preg_replace('/\D/', '', $m->phone) }}" target="_blank" rel="noopener">{{ $m->phone }}</a></dd>@endif
                    @if ($m->service)<dt>Interest</dt><dd>{{ $m->service }}</dd>@endif
                    @if ($m->topic)<dt>Project</dt><dd style="white-space:pre-line">{{ $m->topic }}</dd>@endif
                </dl>
                <div class="actions">
                    @if ($m->status === 'booked')
                        <form method="POST" action="{{ route('admin.meetings.status', $m) }}">
                            @csrf <input type="hidden" name="status" value="done">
                            <button type="submit" class="btn btn-primary btn-sm">Mark as done</button>
                        </form>
                        <form method="POST" action="{{ route('admin.meetings.status', $m) }}" onsubmit="return confirm('Cancel this call and email {{ $m->name }} a link to pick a new time?')">
                            @csrf <input type="hidden" name="status" value="cancelled"><input type="hidden" name="notify" value="1">
                            <button type="submit" class="btn btn-danger btn-sm">Cancel &amp; ask to rebook</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.meetings.status', $m) }}">
                            @csrf <input type="hidden" name="status" value="booked">
                            <button type="submit" class="btn btn-ghost btn-sm">Restore</button>
                        </form>
                    @endif
                </div>
            </article>
        @empty
            <p class="empty">{{ $show === 'upcoming' ? 'No upcoming calls yet.' : 'Nothing here yet.' }}</p>
        @endforelse

        <div class="pager">{{ $meetings->links() }}</div>
    </main>
@endsection
