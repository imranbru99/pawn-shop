@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Pledgepoint offers collateral loans, renewals, buyouts, and retail resale across Tampa Bay with documented ticket workflows.</p>
        <div class="grid-3">
            @foreach([
                ['collateral-loan','Collateral Loan','https://images.unsplash.com/photo-1611095790444-1dfa35e37b52?auto=format&fit=crop&w=1600&q=80'],
                ['ticket-renewal','Ticket Renewal','https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=1600&q=80'],
                ['loan-buyout','Loan Buyout','https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=1600&q=80'],
                ['direct-buy','Direct Buy','https://images.unsplash.com/photo-1498049794561-7780e7231661?auto=format&fit=crop&w=1600&q=80'],
                ['retail-sale','Retail Sale','https://images.unsplash.com/photo-1556742049-0cfed4f6a45d?auto=format&fit=crop&w=1600&q=80'],
                ['specialty-appraisal-visit','Specialty Appraisal Visit','https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
