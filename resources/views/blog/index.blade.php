@extends('layouts.public')

@section('title', 'Blog - IcalCafe')

@section('content')
    <div class="bg-brand-dark text-brand-light py-20 text-center">
        <h1 class="text-4xl md:text-6xl font-serif font-bold">The Daily Brew</h1>
        <p class="mt-4 text-xl opacity-90">Stories from the world of coffee</p>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-10">
            @foreach($posts as $post)
                <div class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-2xl transition duration-300 flex flex-col h-full">
                    <a href="{{ route('blog.show', $post) }}" class="block relative h-64 overflow-hidden group">
                        @if($post->image)
                            <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500">
                        @else
                            <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">
                                <i class="fas fa-image text-4xl"></i>
                            </div>
                        @endif
                        <div class="absolute inset-0 bg-black bg-opacity-0 group-hover:bg-opacity-20 transition"></div>
                    </a>
                    <div class="p-6 flex-1 flex flex-col">
                        <div class="text-sm text-gray-500 mb-2">{{ $post->created_at->format('M d, Y') }}</div>
                        <h2 class="text-2xl font-bold text-brand-dark mb-3 leading-tight">
                            <a href="{{ route('blog.show', $post) }}" class="hover:underline">{{ $post->title }}</a>
                        </h2>
                        <p class="text-gray-600 mb-4 line-clamp-3 flex-1">
                            {!! Str::limit(strip_tags($post->content), 120) !!}
                        </p>
                        <a href="{{ route('blog.show', $post) }}" class="inline-block text-brand-dark font-bold hover:underline mt-auto">
                            Read Article <i class="fas fa-arrow-right ml-1"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="mt-12">
            {{ $posts->links() }}
        </div>
    </div>
@endsection
