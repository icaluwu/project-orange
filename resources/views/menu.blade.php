@extends('layouts.public')

@section('title', 'Menu - IcalCafe')

@section('content')
    <div class="bg-brand-dark text-brand-light py-20 text-center">
        <h1 class="text-4xl md:text-6xl font-serif font-bold">Our Menu</h1>
        <p class="mt-4 text-xl opacity-90">Deliciously crafted for you</p>
    </div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        @forelse($products as $category => $items)
            <div class="mb-16">
                <h2 class="text-3xl font-serif font-bold text-brand-dark mb-8 capitalize border-b-2 border-brand-dark inline-block pb-2">
                    {{ $category }}
                </h2>
                
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                    @foreach($items as $product)
                        <div class="bg-white rounded-lg shadow-md hover:shadow-xl transition duration-300 overflow-hidden group">
                            <div class="relative overflow-hidden h-64">
                                @if($product->image)
                                    <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover transform group-hover:scale-110 transition duration-500">
                                @else
                                    <div class="w-full h-full bg-gray-200 flex items-center justify-center text-gray-400">
                                        <i class="fas fa-coffee text-4xl"></i>
                                    </div>
                                @endif
                                <div class="absolute inset-0 bg-black bg-opacity-20 group-hover:bg-opacity-10 transition"></div>
                            </div>
                            <div class="p-6">
                                <div class="flex justify-between items-start mb-2">
                                    <h3 class="text-xl font-bold text-brand-dark">{{ $product->name }}</h3>
                                    <span class="text-lg font-bold text-[#E8D1C5] bg-[#452829] px-2 py-1 rounded text-sm">
                                        Rp {{ number_format($product->price, 0, ',', '.') }}
                                    </span>
                                </div>
                                <p class="text-gray-600 mb-4 text-sm">{{ $product->description }}</p>
                                <button onclick="addToCart({{ $product->id }}, '{{ $product->name }}')" class="w-full block text-center bg-brand-dark text-brand-light py-2 rounded hover:bg-opacity-90 transition font-bold">
                                    Add to Cart
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @empty
            <div class="text-center py-20">
                <p class="text-2xl text-gray-500">Menu items coming soon!</p>
            </div>
        @endforelse
    </div>

    <script>
        function addToCart(id, name) {
            alert(name + " added to cart! (Demo)");
            // In a real app, implement cart logic here
        }
    </script>
@endsection
