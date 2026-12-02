@extends('layouts.app')

@section('title', 'Statusnote')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Lisbon</p>
        <h1>Statusnote</h1>
        <p>Statusnote is a project status: done, next, and blocked, for one week.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Status</a>
        </div>
        <ul><li><strong>Project</strong> — stored on each Status Reports record.</li><li><strong>Week</strong> — stored on each Status Reports record.</li><li><strong>Done</strong> — stored on each Status Reports record.</li><li><strong>Next</strong> — stored on each Status Reports record.</li><li><strong>Blocked</strong> — stored on each Status Reports record.</li></ul>
    </div>
</section>
@endsection
