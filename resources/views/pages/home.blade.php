@extends('layouts.app')

@section('title', 'Dharmalesson')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Buddhism</p>
        <h1>Dharmalesson</h1>
        <p>Dharmalesson plans a class, the text, the teacher, and the question students will sit with overnight.</p>
        <p>8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha\'s awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Classes</a></div>
        <ul><li><strong>Class</strong> — recorded on each classes row.</li><li><strong>Text</strong> — recorded on each classes row.</li><li><strong>Teacher</strong> — recorded on each classes row.</li><li><strong>Taught</strong> — recorded on each classes row.</li><li><strong>Overnight question</strong> — recorded on each classes row.</li><li><strong>Ready</strong> — recorded on each classes row.</li><li><strong>Plan</strong> — recorded on each classes row.</li></ul>
    </div>
</section>
@endsection
