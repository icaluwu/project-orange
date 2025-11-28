@extends('layouts.public')

@section('title', $post->meta_title ?? $post->title . ' - IcalCafe')

@section('content')
    <div class="relative h-[60vh] min-h-[400px]">
        @if($post->image)
            <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover">
        @else
            <div class="w-full h-full bg-gray-200"></div>
        @endif
        <div class="absolute inset-0 bg-black bg-opacity-50"></div>
        <div class="absolute inset-0 flex items-center justify-center">
            <div class="max-w-4xl mx-auto px-4 text-center text-white">
                <h1 class="text-4xl md:text-6xl font-serif font-bold mb-4">{{ $post->title }}</h1>
                <p class="text-lg opacity-90">{{ $post->created_at->format('F d, Y') }} &bull; {{ $post->views }} views</p>
            </div>
        </div>
    </div>

    <article class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="prose prose-lg prose-indigo mx-auto text-gray-800">
            {!! $post->content !!}
        </div>
        
        <div class="mt-12 pt-8 border-t border-gray-200">
            <a href="{{ route('blog.index') }}" class="text-brand-dark font-bold hover:underline">
                <i class="fas fa-arrow-left mr-2"></i> Back to Blog
            </a>
        </div>
    </article>
@endsection
