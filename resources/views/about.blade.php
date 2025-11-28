@extends('layouts.public')

@section('title', 'About Us - IcalCafe')

@section('content')
    <div class="bg-brand-dark text-brand-light py-20 text-center">
        <h1 class="text-4xl md:text-6xl font-serif font-bold">About IcalCafe</h1>
    </div>

    <section class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
            <div class="relative">
                <div class="absolute -inset-4 bg-brand-light rounded-lg opacity-30 transform rotate-3"></div>
                <img src="{{ asset('assets/cafe.jpg') }}" alt="IcalCafe Interior" class="relative rounded-lg shadow-xl w-full h-auto object-cover transform -rotate-1 hover:rotate-0 transition duration-500">
            </div>
            <div>
                <h2 class="text-3xl font-serif font-bold text-brand-dark mb-6">Our Story</h2>
                <p class="text-gray-700 mb-4 leading-relaxed">
                    Founded in 2024, IcalCafe began with a simple mission: to serve the community with high-quality coffee and handmade pastries in a warm, welcoming environment.
                </p>
                <p class="text-gray-700 mb-4 leading-relaxed">
                    We believe that coffee is more than just a drink; it's a ritual, a moment of pause, and a catalyst for connection. That's why we source our beans ethically and roast them locally to ensure every cup tells a story.
                </p>
                <p class="text-gray-700 leading-relaxed">
                    Whether you're here to work, chat with a friend, or simply enjoy a quiet moment alone, we hope you feel at home at IcalCafe.
                </p>
                <div class="mt-6 border-l-4 border-brand-dark pl-4 italic text-gray-600">
                    "Coffee is a language in itself."
                </div>
            </div>
        </div>
    </section>
@endsection
