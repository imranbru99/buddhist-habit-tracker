@extends('layouts.app')

@section('title', 'Silahabit')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Buddhism</p>
        <h1>Silahabit</h1>
        <p>Silahabit checks one training you are keeping today, and names the moment it was broken if it was.</p>
        <p>8 December 2026 is Bodhi Day for several Mahayana and Japanese communities, marking the Buddha\'s awakening. Vesak was observed earlier in 2026 and the date is not the same in every country. Theravada, Mahayana, and Vajrayana calendars are stored side by side here, not collapsed into one feast.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Habits</a></div>
        <ul><li><strong>Training</strong> — recorded on each habits row.</li><li><strong>Day</strong> — recorded on each habits row.</li><li><strong>Kept</strong> — recorded on each habits row.</li><li><strong>Precept</strong> — recorded on each habits row.</li><li><strong>Streak</strong> — recorded on each habits row.</li><li><strong>Broke</strong> — recorded on each habits row.</li><li><strong>Note</strong> — recorded on each habits row.</li></ul>
    </div>
</section>
@endsection
