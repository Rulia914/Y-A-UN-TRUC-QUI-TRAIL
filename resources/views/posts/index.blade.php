@extends('layouts.app')
@section('title')
    Blog
@endsection
@section('content')
    <div class="max-w-5xl mx-auto px-5 pt-10 pb-5 flex items-center gap-4">
        <span class="tag text-xs font-semibold uppercase text-stone tracking-widest">Tous les posts</span>
        <div class="flex-1 h-px bg-forest/15"></div>
    </div>
    <main class="max-w-5xl mx-auto px-5 pb-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
@foreach ($posts as $post)
@include('partials._post-card')
@endforeach
            
        </div>
    </main>
@endsection
