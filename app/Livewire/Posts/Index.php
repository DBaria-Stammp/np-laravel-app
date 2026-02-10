<?php

namespace App\Livewire\Posts;

use App\Services\ApiService;
use Livewire\Component;
use Livewire\WithPagination;

class Index extends Component
{
    use WithPagination;

    public $posts = [];
    public $loading = true;

    public function mount()
    {
        $this->loadPosts();
    }

    public function loadPosts()
    {
        $this->loading = true;
        
        $response = ApiService::get('/api/posts');
        
        if ($response['success']) {
            $this->posts = $response['data']['data'];
        }
        
        $this->loading = false;
    }

    public function delete($postId)
    {
        $response = ApiService::delete("/api/posts/{$postId}");
        
        if ($response['success']) {
            $this->loadPosts();
            session()->flash('message', 'Post deleted successfully!');
        } else {
            $message = $response['data']['message'] ?? 'Failed to delete post.';
            session()->flash('error', $message);
        }
    }

    public function render()
    {
        return view('livewire.posts.index');
    }
}
