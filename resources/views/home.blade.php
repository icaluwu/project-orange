@extends('layouts.public')

@section('content')
    <!-- Hero Section -->
    <section class="relative bg-brand-dark text-brand-light h-[80vh] flex items-center bg-cover bg-center" style="background-image: url('{{ asset('assets/hero.jpg') }}');">
        <div class="absolute inset-0 bg-black opacity-50"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <h1 class="text-5xl md:text-7xl font-serif font-bold mb-6 animate-fade-in-up drop-shadow-lg">
                Experience the Perfect Brew
            </h1>
            <p class="text-xl md:text-2xl mb-8 opacity-90 max-w-2xl mx-auto drop-shadow-md text-white">
                Artisan coffee and freshly baked pastries, crafted with passion for the true connoisseur.
            </p>
            <a href="{{ route('menu') }}" class="inline-block bg-brand-light text-brand-dark px-8 py-3 rounded-full font-bold text-lg hover:bg-white transition shadow-lg transform hover:scale-105">
                View Menu
            </a>
        </div>
    </section>

    <!-- Services / Features -->
    <section class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-serif font-bold text-brand-dark mb-4">Why Choose Us?</h2>
                <div class="w-24 h-1 bg-brand-dark mx-auto"></div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12">
                <div class="text-center p-6 rounded-lg hover:shadow-xl transition duration-300">
                    <div class="text-brand-dark text-5xl mb-6"><i class="fas fa-coffee"></i></div>
                    <h3 class="text-xl font-bold mb-4">Premium Beans</h3>
                    <p class="text-gray-600">Sourced from the best farms around the world, roasted to perfection.</p>
                </div>
                <div class="text-center p-6 rounded-lg hover:shadow-xl transition duration-300">
                    <div class="text-brand-dark text-5xl mb-6"><i class="fas fa-bread-slice"></i></div>
                    <h3 class="text-xl font-bold mb-4">Fresh Pastries</h3>
                    <p class="text-gray-600">Baked fresh every morning to pair perfectly with your cup of joe.</p>
                </div>
                <div class="text-center p-6 rounded-lg hover:shadow-xl transition duration-300">
                    <div class="text-brand-dark text-5xl mb-6"><i class="fas fa-wifi"></i></div>
                    <h3 class="text-xl font-bold mb-4">Cozy Atmosphere</h3>
                    <p class="text-gray-600">Free WiFi and a relaxing environment for work or catching up.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Blog Snippet -->
    <section class="py-20 bg-[#FDF8F6]">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-end mb-12">
                <div>
                    <h2 class="text-3xl md:text-4xl font-serif font-bold text-brand-dark mb-2">Latest from the Blog</h2>
                    <div class="w-24 h-1 bg-brand-dark"></div>
                </div>
                <a href="{{ route('blog.index') }}" class="text-brand-dark font-bold hover:underline">View All Posts <i class="fas fa-arrow-right ml-2"></i></a>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                @foreach($latestPosts as $post)
                    <div class="bg-white rounded-lg overflow-hidden shadow-md hover:shadow-xl transition duration-300">
                        @if($post->image)
                            <img src="{{ Storage::url($post->image) }}" alt="{{ $post->title }}" class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-gray-200 flex items-center justify-center text-gray-500">
                                <i class="fas fa-image text-4xl"></i>
                            </div>
                        @endif
                        <div class="p-6">
                            <h3 class="text-xl font-bold mb-2 text-brand-dark line-clamp-2">
                                <a href="{{ route('blog.show', $post) }}">{{ $post->title }}</a>
                            </h3>
                            <p class="text-gray-600 mb-4 text-sm">{{ $post->created_at->format('M d, Y') }}</p>
                            <p class="text-gray-700 line-clamp-3 mb-4">{!! Str::limit(strip_tags($post->content), 100) !!}</p>
                            <a href="{{ route('blog.show', $post) }}" class="text-brand-dark font-bold text-sm hover:underline">Read More</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Contact Snippet -->
    <section class="py-20 bg-brand-dark text-brand-light">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-serif font-bold mb-6">Visit Us Today</h2>
            <p class="text-xl mb-8 max-w-2xl mx-auto opacity-90">
                We are open daily from 7:00 AM to 9:00 PM. Come taste the difference.
            </p>
            <a href="{{ route('contact') }}" class="inline-block border-2 border-brand-light text-brand-light px-8 py-3 rounded-full font-bold text-lg hover:bg-brand-light hover:text-brand-dark transition">
                Get Directions
            </a>
        </div>
    </section>
@endsection
