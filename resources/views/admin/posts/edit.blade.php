@extends('layouts.admin')

@section('content')
    <h1 class="text-3xl font-bold text-gray-800 mb-6">Edit Post</h1>

    <div class="bg-white rounded-lg shadow p-6">
        <form action="{{ route('admin.posts.update', $post) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-6">
                <label for="title" class="block text-gray-700 font-bold mb-2">Title</label>
                <input type="text" id="title" name="title" value="{{ old('title', $post->title) }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-dark" required>
                @error('title')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="image" class="block text-gray-700 font-bold mb-2">Featured Image</label>
                @if($post->image)
                    <div class="mb-2">
                        <img src="{{ Storage::url($post->image) }}" alt="Current Image" class="h-32 w-auto object-cover rounded">
                    </div>
                @endif
                <input type="file" id="image" name="image" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-dark">
                @error('image')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6">
                <label for="content" class="block text-gray-700 font-bold mb-2">Content</label>
                <textarea id="content" name="content" class="rich-text w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-dark" rows="10">{{ old('content', $post->content) }}</textarea>
                @error('content')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="mb-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="meta_title" class="block text-gray-700 font-bold mb-2">Meta Title (SEO)</label>
                    <input type="text" id="meta_title" name="meta_title" value="{{ old('meta_title', $post->meta_title) }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-dark">
                </div>
                <div>
                    <label for="meta_description" class="block text-gray-700 font-bold mb-2">Meta Description (SEO)</label>
                    <input type="text" id="meta_description" name="meta_description" value="{{ old('meta_description', $post->meta_description) }}" class="w-full px-4 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-brand-dark">
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit" class="bg-brand-dark text-brand-light font-bold py-2 px-6 rounded hover:bg-opacity-90 transition">
                    Update Post
                </button>
            </div>
        </form>
    </div>
@endsection
