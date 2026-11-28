@extends('layouts.app')

@section('title', 'Peopleledger HR')
@section('meta_description', 'Denver HR consulting for handbooks, pay frameworks, and manager coaching — projects, workshops, and invoices tracked so people ops stays operational, not theoretical.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Peopleledger<br>HR</h1>
        <p>Denver HR consulting for handbooks, pay frameworks, and manager coaching — projects, workshops, and invoices tracked so people ops stays operational, not theoretical.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Schedule an HR consult</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">View consulting services</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Peopleledger HR provides handbook builds, compensation frameworks, performance systems, manager coaching, DEI readiness reviews, and fractional people-ops retainers across the Front Range.</p>
        <div class="grid-3">
            @foreach([
                ['handbook-build','Handbook Build','Policies your managers can cite.','https://images.unsplash.com/photo-1521737711867-e3b97375f902?auto=format&fit=crop&w=1600&q=80'],
                ['compensation-framework','Compensation Framework','Pay bands with rollout scripts.','https://images.unsplash.com/photo-1551836022-d5d88e9218df?auto=format&fit=crop&w=1600&q=80'],
                ['manager-coaching','Manager Coaching','1:1 seats with session notes.','https://images.unsplash.com/photo-1600880292203-757bb62b4baf?auto=format&fit=crop&w=1600&q=80'],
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
        <h2>Why Front Range leaders hire Peopleledger</h2>
        <p class="lede">Consultants who leave playbooks your managers can run next Monday — with every deliverable logged on the engagement.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Adopt-ready handbooks</h3>
                <p>Policies are written for your size and tools, not a generic binder.</p>
            </div>
            <div class="panel">
                <h3>Pay bands with context</h3>
                <p>Compensation frameworks include market notes and rollout scripts.</p>
            </div>
            <div class="panel">
                <h3>ERP-run retainers</h3>
                <p>Coaching hours, workshops, and invoices share one client record.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Peopleledger ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>14</strong> Open engagements</div>
                    <div class="metric"><strong>$168k</strong> Consulting pipeline</div>
                    <div class="metric"><strong>9</strong> Coaching seats</div>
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
