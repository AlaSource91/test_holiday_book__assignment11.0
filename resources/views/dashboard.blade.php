<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Home') }}
            </h2>
            <div class="flex gap-3">
                <a href="{{ route('blog.my-posts') }}" class="inline-flex items-center px-4 py-2 bg-gray-900 border-2 border-gray-900 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 hover:border-gray-700 transition">
                    My Posts
                </a>
                <a href="{{ route('blog.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-900 border-2 border-gray-900 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 hover:border-gray-700 transition">
                    Create Post
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Banner -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                    <p class="mt-2 text-sm text-gray-600">Welcome, {{ Auth::user()->name }}! Your role: <span class="font-semibold">{{ ucfirst(Auth::user()->role ?? 'user') }}</span></p>
                    
                    <!-- Quick Actions -->
                    <div class="mt-4 pt-4 border-t border-gray-200 flex gap-3">
                        <a href="{{ route('blog.my-posts') }}" class="inline-flex items-center px-4 py-2 bg-gray-900 border-2 border-gray-900 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 hover:border-gray-700 transition">
                            My Posts
                        </a>
                        <a href="{{ route('blog.create') }}" class="inline-flex items-center px-4 py-2 bg-gray-900 border-2 border-gray-900 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 hover:border-gray-700 transition">
                            Create Post
                        </a>
                    </div>
                </div>
            </div>

            <!-- Blog Posts -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">All Blog Posts</h3>
                    
                    @php
                        if (Auth::user()->isAdmin()) {
                            $posts = \App\Models\BlogPost::with('user')->latest()->get();
                        } else {
                            $posts = \App\Models\BlogPost::with('user')
                                ->where(function($query) {
                                    $query->where('user_id', Auth::id())
                                          ->orWhere('status', 'published');
                                })
                                ->latest()
                                ->get();
                        }
                    @endphp

                    @if($posts->count() > 0)
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                            @foreach($posts as $post)
                                <div class="bg-white border border-gray-200 rounded-lg shadow-sm hover:shadow-md transition">
                                    @if($post->image)
                                        <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="w-full h-48 object-cover rounded-t-lg">
                                    @endif
                                    <div class="p-4">
                                        <div class="flex items-center justify-between mb-2">
                                            <h4 class="text-lg font-semibold text-gray-900">
                                                <a href="{{ route('blog.show', $post) }}" class="hover:text-indigo-600">
                                                    {{ Str::limit($post->title, 40) }}
                                                </a>
                                            </h4>
                                            <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $post->getStatusBadgeClass() }}">
                                                {{ ucfirst($post->status) }}
                                            </span>
                                        </div>
                                        <p class="text-gray-600 text-sm mb-3">
                                            {{ Str::limit($post->content, 100) }}
                                        </p>
                                        <div class="flex items-center justify-between text-xs text-gray-500 mb-3">
                                            <span>By {{ $post->user->name }}</span>
                                            <span>{{ $post->created_at->diffForHumans() }}</span>
                                        </div>
                                        
                                        <div class="pt-3 border-t border-gray-200 flex gap-3 text-sm">
                                            <a href="{{ route('blog.show', $post) }}" class="text-blue-600 hover:text-blue-800">View</a>
                                            @if(Auth::user()->isAdmin())
                                                {{-- Admin can update/delete all posts --}}
                                                <a href="{{ route('blog.edit', $post) }}" class="text-indigo-600 hover:text-indigo-800">Update</a>
                                                <form action="{{ route('blog.destroy', $post) }}" method="POST" class="inline" onsubmit="return confirm('Delete this post?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                                                </form>
                                            @elseif($post->user_id === Auth::id())
                                                {{-- Regular users can only update/delete their own pending/rejected posts --}}
                                                @if(in_array($post->status, ['pending', 'rejected']))
                                                    <a href="{{ route('blog.edit', $post) }}" class="text-indigo-600 hover:text-indigo-800">Update</a>
                                                    <form action="{{ route('blog.destroy', $post) }}" method="POST" class="inline" onsubmit="return confirm('Delete this post?');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-800">Delete</button>
                                                    </form>
                                                @else
                                                    <span class="text-gray-400">Update</span>
                                                    <span class="text-gray-400">Delete</span>
                                                @endif
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No posts</h3>
                            <p class="mt-1 text-sm text-gray-500">Get started by creating a new blog post.</p>
                            <div class="mt-6">
                                <a href="{{ route('blog.create') }}" class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                                    Create Post
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
