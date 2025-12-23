<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Blog Posts') }}
            </h2>
            @auth
                <a href="{{ route('blog.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                    Create New Post
                </a>
            @endauth
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-100 border border-green-400 text-green-700 rounded">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @forelse($posts as $post)
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        @if($post->image)
                            <img src="{{ asset('storage/' . $post->image) }}" alt="{{ $post->title }}" class="w-full h-48 object-cover">
                        @endif
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-2">
                                <h3 class="text-lg font-semibold">
                                    <a href="{{ route('blog.show', $post) }}" class="text-gray-900 hover:text-indigo-600">
                                        {{ $post->title }}
                                    </a>
                                </h3>
                                <span class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full {{ $post->getStatusBadgeClass() }}">
                                    {{ ucfirst($post->status) }}
                                </span>
                            </div>
                            <p class="text-gray-600 text-sm mb-4">
                                {{ Str::limit($post->content, 150) }}
                            </p>
                            <div class="flex items-center justify-between text-xs text-gray-500">
                                <span>By {{ $post->user->name }}</span>
                                <span>{{ $post->created_at->diffForHumans() }}</span>
                            </div>
                            
                            @auth
                                @if($post->user_id === Auth::id() || Auth::user()->isAdmin())
                                    <div class="mt-4 pt-3 border-t border-gray-200 flex gap-3 text-sm">
                                        <a href="{{ route('blog.show', $post) }}" class="text-blue-600 hover:text-blue-800">View</a>
                                        @if(Auth::user()->isAdmin() || in_array($post->status, ['pending', 'rejected']))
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
                                    </div>
                                @endif
                            @endauth
                        </div>
                    </div>
                @empty
                    <div class="col-span-full">
                        <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 text-center">
                            <p class="text-gray-500">No blog posts yet. Be the first to create one!</p>
                            @auth
                                <a href="{{ route('blog.create') }}" class="mt-4 inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                                    Create First Post
                                </a>
                            @endauth
                        </div>
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $posts->links() }}
            </div>
        </div>
    </div>
</x-app-layout>
