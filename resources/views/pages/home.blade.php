@extends('layouts.app')

@section('title', 'Pledgepoint Pawn')
@section('meta_description', 'Tampa Bay pawn with transparent loan terms, tagged inventory, and ERP-tracked tickets — so customers know the due date before they leave the counter.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Pledgepoint<br>Pawn</h1>
        <p>Tampa Bay pawn with transparent loan terms, tagged inventory, and ERP-tracked tickets — so customers know the due date before they leave the counter.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Get a loan quote</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View pawn services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pledgepoint offers collateral loans, renewals, buyouts, and retail resale across Tampa Bay with documented ticket workflows.</p>
        <div class="grid-3">
            @foreach([
                ['collateral-loan','Collateral Loan','Clear terms and photo-logged items.','https://images.unsplash.com/photo-1611095790444-1dfa35e37b52?auto=format&fit=crop&w=1600&q=80'],
                ['ticket-renewal','Ticket Renewal','Extend due dates without confusion.','https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=1600&q=80'],
                ['retail-sale','Retail Sale','Shop tested floor inventory.','https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why the Bay chooses Pledgepoint</h2>
        <p class="lede">Counter teams who explain terms, photograph collateral, and keep retail floor stock honest.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Terms in plain language</h3>
                <p>Loan amounts, fees, and due dates printed on every ticket.</p>
            </div>
            <div class="panel">
                <h3>Photo-logged collateral</h3>
                <p>Items are tagged and imaged before they hit the vault or floor.</p>
            </div>
            <div class="panel">
                <h3>Retail with provenance</h3>
                <p>Forfeited inventory moves to retail with clear condition notes.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Pledgepoint ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>64</strong> Open tickets</div>
                    <div class="metric"><strong>$52k</strong> Loan book</div>
                    <div class="metric"><strong>310</strong> Floor SKUs</div>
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
