@extends('layouts.app')

@section('title', 'Decideline')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Penang</p>
        <h1>Decideline</h1>
        <p>Decideline writes the choice, the option you took, the one you left, and the reason.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Decisions</a>
        </div>
        <ul><li><strong>Choice</strong> — stored on each Decision Maker record.</li><li><strong>Took</strong> — stored on each Decision Maker record.</li><li><strong>Left</strong> — stored on each Decision Maker record.</li><li><strong>Reason</strong> — stored on each Decision Maker record.</li></ul>
    </div>
</section>
@endsection
