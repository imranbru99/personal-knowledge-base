@extends('layouts.app')

@section('title', 'Ownwiki')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Edinburgh</p>
        <h1>Ownwiki</h1>
        <p>Ownwiki is a personal page with a slug, a summary, and the source you trust.</p>
        <div class="hero-ctas">
            <a class="btn btn-primary" href="/admin">Wiki</a>
        </div>
        <ul><li><strong>Title</strong> — stored on each Knowledge Base Personal record.</li><li><strong>Page key</strong> — stored on each Knowledge Base Personal record.</li><li><strong>Summary</strong> — stored on each Knowledge Base Personal record.</li><li><strong>Source</strong> — stored on each Knowledge Base Personal record.</li><li><strong>Trusted</strong> — stored on each Knowledge Base Personal record.</li></ul>
    </div>
</section>
@endsection
