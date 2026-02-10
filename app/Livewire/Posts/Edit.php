<?php

namespace App\Livewire\Posts;

use App\Services\ApiService;
use Livewire\Component;

class Edit extends Component
{
    public $post;
    public string $title = '';
    public string $content = '';

    protected array $rules = [
        'title' => 'required|string|max:255',
        'content' => 'required|string|min:10',
    ];

    public function mount($postId)
    {
        $response = ApiService::get("/api/posts/{$postId}");
        
        if ($response['success']) {
            $this->post = $response['data'];
            $this->title = $this->post['title'];
            $this->content = $this->post['content'];
        } else {
            session()->flash('error', 'Post not found.');
            return $this->redirectRoute('dashboard', navigate: true);
        }
    }

    public function update()
    {
        $this->validate();

        $response = ApiService::put("/api/posts/{$this->post['id']}", [
            'title' => $this->title,
            'content' => $this->content,
        ]);

        if ($response['success']) {
            session()->flash('message', 'Post updated successfully!');
            return $this->redirectRoute('dashboard', navigate: true);
        }

        $message = $response['data']['message'] ?? 'Failed to update post.';
        session()->flash('error', $message);
    }

    public function render()
    {
        return view('livewire.posts.edit');
    }
}
