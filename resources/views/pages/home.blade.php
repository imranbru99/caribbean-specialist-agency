@extends('layouts.app')

@section('title', 'Reefspan Caribbean Travel')
@section('meta_description', 'Miami Caribbean trips with island boards, resort windows, and reef holds on one chart - not a flyer that loses the next all-inclusive rate.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Reefspan<br>Caribbean Travel</h1>
        <p>Miami Caribbean trips with island boards, resort windows, and reef holds on one chart - not a flyer that loses the next all-inclusive rate.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Plan a Caribbean trip</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Browse Caribbean services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Reefspan provides island briefs, resort-match desks, reef stacks, kit routing, transfer logistics, and trip-week support across Caribbean corridors.</p>
        <div class="grid-3">
            @foreach([
                ['island-brief','Island Brief','Islands and season first.','https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=1600&q=80'],
                ['resort-match-desk','Resort Match Desk','Meal notes before tickets.','https://images.unsplash.com/photo-1559827260-dc66d52bef19?auto=format&fit=crop&w=1600&q=80'],
                ['reef-stack','Reef Stack','Days through last reef evening.','https://images.unsplash.com/photo-1505118380757-91f5f5632de0?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$blurb,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad">
                        <h3>{{ $title }}</h3>
                        <p>{{ $blurb }}</p>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Why Miami travelers choose Reefspan</h2>
        <p class="lede">A Caribbean specialist agency that treats island briefs, resort desks, and trip-week logistics as one continuum travelers can actually follow.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Island boards that stick</h3>
                <p>Resort notes and reef holds live with the trip.</p>
            </div>
            <div class="panel">
                <h3>Resort windows that do not drift</h3>
                <p>Flight holds sit beside transfer maps.</p>
            </div>
            <div class="panel">
                <h3>ERP-run Caribbean ops</h3>
                <p>Trips, kits, invoices, and support stay synchronized.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Reefspan ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>51</strong> Caribbean trips in pipeline</div>
                    <div class="metric"><strong>$1.1M</strong> Booking pipeline</div>
                    <div class="metric"><strong>18</strong> Open brief slots</div>
                </div>
                <div class="bars">
                    <span style="height:45%"></span><span style="height:70%"></span><span style="height:55%"></span>
                    <span style="height:85%"></span><span style="height:60%"></span><span style="height:92%"></span>
                    <span style="height:68%"></span>
                </div>
            </div>
            <div>
                <h3 style="font-family:var(--font-display);margin-top:0">Live modules</h3>
                <ul style="line-height:1.9;padding-left:1.1rem;color:rgba(255,255,255,.86)">
                    <li>Customers & jobs</li>
                    <li>Inventory / products</li>
                    <li>Invoices & payments</li>
                    <li>Appointments</li>
                    <li>AI Studio & chatbot logs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>From the journal</h2>
        <p class="lede">Practical notes for customers and crews.</p>
        <div class="grid-3">
            @foreach($posts as $post)
                <a class="panel" href="{{ route('blog.show', $post->slug) }}">
                    <h3>{{ $post->title }}</h3>
                    <p>{{ $post->excerpt }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
