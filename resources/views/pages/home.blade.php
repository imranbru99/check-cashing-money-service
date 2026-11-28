@extends('layouts.app')

@section('title', 'Rapidtill Money Center')
@section('meta_description', 'Houston money services with posted fee boards, ID workflows, and ERP-tracked tills — so every check, transfer, and bill pay leaves an auditable trail.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Rapidtill<br>Money Center</h1>
        <p>Houston money services with posted fee boards, ID workflows, and ERP-tracked tills — so every check, transfer, and bill pay leaves an auditable trail.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">See money services</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View fee categories</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Rapidtill cashes payroll and government checks, sends transfers, and runs bill pay across Greater Houston with clear fee disclosure.</p>
        <div class="grid-3">
            @foreach([
                ['check-cashing','Check Cashing','Posted fees and ID workflows.','https://images.unsplash.com/photo-1556740758-90de374c12ad?auto=format&fit=crop&w=1600&q=80'],
                ['money-transfer','Money Transfer','Compliance-checked send intake.','https://images.unsplash.com/photo-1554224155-6726b3ff858f?auto=format&fit=crop&w=1600&q=80'],
                ['bill-pay','Bill Pay','Receipts that reconcile nightly.','https://images.unsplash.com/photo-1563013544-824ae1b704d3?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Greater Houston uses Rapidtill</h2>
        <p class="lede">Teller teams who post fees, verify IDs carefully, and keep till variance boring.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Fees before the stamp</h3>
                <p>Posted boards and receipt lines show what customers pay.</p>
            </div>
            <div class="panel">
                <h3>ID workflow discipline</h3>
                <p>Verification steps live on the transaction job — not memory.</p>
            </div>
            <div class="panel">
                <h3>Till + ERP together</h3>
                <p>Cash drawers, money orders, and bill-pay batches reconcile nightly.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Rapidtill ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>210</strong> Daily txns</div>
                    <div class="metric"><strong>$38k</strong> Till volume</div>
                    <div class="metric"><strong>12</strong> Open exceptions</div>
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
