@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Plakshaspans offers Engineering Skills Diagnostic, Tech Stack Coaching, Whitepaper Review Block, IT City Lab Studio, Graduate Tech Cohort, and PI Progress Review across Mohali, Chandigarh, Panchkula, Zirakpur & Tricity Punjab.</p>
        <div class="grid-3">
            @foreach([
                ['engineering-skills-diagnostic','Engineering Skills Diagnostic','https://images.unsplash.com/photo-1540959733332-eab4de83b42e?auto=format&fit=crop&w=1600&q=80'],
                ['tech-stack-coaching','Tech Stack Coaching','https://images.unsplash.com/photo-1497366754035-f20096839501?auto=format&fit=crop&w=1600&q=80'],
                ['whitepaper-review-block','Whitepaper Review Block','https://images.unsplash.com/photo-1573164713704-8395c97db3c7?auto=format&fit=crop&w=1600&q=80'],
                ['it-city-lab-studio','IT City Lab Studio','https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1600&q=80'],
                ['graduate-tech-cohort','Graduate Tech Cohort','https://images.unsplash.com/photo-1504384308090-c434fd89e95f?auto=format&fit=crop&w=1600&q=80'],
                ['pi-progress-review','PI Progress Review','https://images.unsplash.com/photo-1532187860170-429bf4b68bba?auto=format&fit=crop&w=1600&q=80'],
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
