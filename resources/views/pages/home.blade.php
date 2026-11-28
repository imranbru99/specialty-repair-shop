@extends('layouts.app')

@section('title', 'Mendwright Specialty Fix')
@section('meta_description', 'Austin specialty repairs for luggage, lamps, small electronics, and the odd jobs big-box stores refuse — photographed intake and ERP-tracked estimates.')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <h1>Mendwright<br>Specialty Fix</h1>
        <p>Austin specialty repairs for luggage, lamps, small electronics, and the odd jobs big-box stores refuse — photographed intake and ERP-tracked estimates.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="{{ route('contact') }}">Start a repair ticket</a>
            <a class="btn btn-ghost" href="{{ route('services') }}">Explore repair categories</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Mendwright handles luggage zipper and wheel repair, lamp rewiring, small electronics triage, vacuum service, vacuum attachments, and hard-to-classify household fixes across metro Austin.</p>
        <div class="grid-3">
            @foreach([
                ['luggage-repair','Luggage Repair','Zippers and wheels with intake photos.','https://images.unsplash.com/photo-1581092918056-0c4c3acd3789?auto=format&fit=crop&w=1600&q=80'],
                ['lamp-rewire','Lamp Rewire','Cord and switch refresh with notes.','https://images.unsplash.com/photo-1558618666-fcd25c85cd64?auto=format&fit=crop&w=1600&q=80'],
                ['vacuum-service','Vacuum Service','Belts and filters matched to model.','https://images.pexels.com/photos/162553/keys-workshop-mechanic-tools-162553.jpeg?auto=compress&cs=tinysrgb&w=1600'],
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
        <h2>Why Austin brings odd jobs to Mendwright</h2>
        <p class="lede">A specialty bench that writes down what broke — and whether parts exist — before taking your money.</p>
        <div class="grid-3">
            <div class="panel">
                <h3>Honest triage</h3>
                <p>We say no when parts or safety make repair a bad bet.</p>
            </div>
            <div class="panel">
                <h3>Photographed intake</h3>
                <p>Serials, damage, and accessories land on the ticket.</p>
            </div>
            <div class="panel">
                <h3>ERP estimates</h3>
                <p>Parts holds and labor windows update in one place.</p>
            </div>
        </div>
    </div>
</section>

<section class="section" style="padding-top:0">
    <div class="wrap">
        <h2>Ops dashboard preview</h2>
        <p class="lede">A glimpse of the Mendwright ERP used to dispatch crews, track inventory, and close invoices.</p>
        <div class="dash-preview">
            <div>
                <div class="grid-3" style="grid-template-columns:repeat(3,1fr)">
                    <div class="metric"><strong>47</strong> Open tickets</div>
                    <div class="metric"><strong>$38k</strong> Pipeline</div>
                    <div class="metric"><strong>160</strong> Parts bins</div>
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
