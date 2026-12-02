@extends('layouts.app')

@section('title', 'Fridayreview')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Chattogram</p>
        <h1>Fridayreview</h1>
        <p>Fridayreview is what worked, what failed, and the one change for next week.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Review</a>
        </div>
        <ul><li><strong>Week</strong> — stored on each Weekly Business Review record.</li><li><strong>Worked</strong> — stored on each Weekly Business Review record.</li><li><strong>Failed</strong> — stored on each Weekly Business Review record.</li><li><strong>Change</strong> — stored on each Weekly Business Review record.</li></ul>
    </div>
</section>
@endsection
