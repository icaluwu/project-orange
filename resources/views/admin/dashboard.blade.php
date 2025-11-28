@extends('layouts.admin')

@section('content')
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Dashboard</h1>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Posts -->
        <div class="bg-white rounded-lg shadow p-6 flex items-center">
            <div class="p-4 bg-blue-100 text-blue-600 rounded-full mr-4">
                <i class="fas fa-file-alt text-2xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-bold">Total Posts</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalPosts }}</p>
            </div>
        </div>

        <!-- Total Products -->
        <div class="bg-white rounded-lg shadow p-6 flex items-center">
            <div class="p-4 bg-green-100 text-green-600 rounded-full mr-4">
                <i class="fas fa-coffee text-2xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-bold">Menu Items</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalProducts }}</p>
            </div>
        </div>

        <!-- Total Views -->
        <div class="bg-white rounded-lg shadow p-6 flex items-center">
            <div class="p-4 bg-indigo-100 text-indigo-600 rounded-full mr-4">
                <i class="fas fa-eye text-2xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-bold">Total Blog Views</p>
                <p class="text-2xl font-bold text-gray-800">{{ $totalViews }}</p>
            </div>
        </div>

        <!-- CTR -->
        <div class="bg-white rounded-lg shadow p-6 flex items-center">
            <div class="p-4 bg-orange-100 text-orange-600 rounded-full mr-4">
                <i class="fas fa-chart-line text-2xl"></i>
            </div>
            <div>
                <p class="text-sm text-gray-500 font-bold">Est. CTR</p>
                <p class="text-2xl font-bold text-gray-800">{{ $ctr }}</p>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-lg shadow p-6">
        <h2 class="text-xl font-bold mb-4">Quick Actions</h2>
        <div class="flex space-x-4">
            <a href="{{ route('admin.posts.create') }}" class="bg-brand-dark text-brand-light px-4 py-2 rounded hover:bg-opacity-90">
                <i class="fas fa-plus mr-2"></i> New Post
            </a>
            <a href="{{ route('admin.products.create') }}" class="bg-brand-dark text-brand-light px-4 py-2 rounded hover:bg-opacity-90">
                <i class="fas fa-plus mr-2"></i> New Product
            </a>
        </div>
    </div>
@endsection
