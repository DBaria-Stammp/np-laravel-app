<div class="py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="mb-8">
            <div class="flex justify-between items-center">
                <h1 class="text-3xl font-bold text-gray-900">Posts</h1>
                <a href="{{ route('posts.create') }}" 
                   class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Create Post
                </a>
            </div>
            
            @if (session()->has('message'))
                <div class="mt-4 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded">
                    {{ session('message') }}
                </div>
            @endif
            
            @if (session()->has('error'))
                <div class="mt-4 bg-red-50 border border-red-200 text-red-800 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif
        </div>

        @if ($loading)
            <div class="bg-white shadow overflow-hidden sm:rounded-md">
                <div class="p-6 text-center text-gray-500">Loading posts...</div>
            </div>
        @else
            <div class="bg-white shadow overflow-hidden sm:rounded-md">
                <ul class="divide-y divide-gray-200">
                    @forelse ($posts as $post)
                        <li class="p-6">
                            <div class="flex items-start justify-between">
                                <div class="flex-1">
                                    <h3 class="text-lg font-medium text-gray-900">
                                        {{ $post['title'] }}
                                    </h3>
                                    <p class="mt-2 text-sm text-gray-600">
                                        {{ Str::limit($post['content'], 150) }}
                                    </p>
                                    <div class="mt-3 flex items-center text-sm text-gray-500">
                                        <span>By {{ $post['user']['name'] }}</span>
                                        <span class="mx-2">•</span>
                                        <span>{{ \Carbon\Carbon::parse($post['created_at'])->format('M d, Y') }}</span>
                                    </div>
                                </div>
                                <div class="ml-4 flex-shrink-0">
                                    @if (session()->get('api_token') && isset($post['user_id']))
                                        <div class="flex space-x-2">
                                            <a href="{{ route('posts.edit', $post['id']) }}" 
                                               class="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                                                Edit
                                            </a>
                                            <button wire:click="delete({{ $post['id'] }})" 
                                                    wire:confirm="Are you sure you want to delete this post?"
                                                    class="text-red-600 hover:text-red-900 text-sm font-medium">
                                                Delete
                                            </button>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </li>
                    @empty
                        <li class="p-6 text-center text-gray-500">
                            No posts found. 
                            <a href="{{ route('posts.create') }}" class="text-indigo-600 hover:text-indigo-900 font-medium">
                                Create your first post
                            </a>
                        </li>
                    @endforelse
                </ul>
            </div>
        @endif
    </div>
</div>
