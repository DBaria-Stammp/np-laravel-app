<?php

namespace App\Livewire\Posts;

use App\Services\ApiService;
use Livewire\Component;

class Create extends Component
{
    public string $title = '';
    public string $content = '';

    protected array $rules = [
        'title' => 'required|string|max:255',
        'content' => 'required|string|min:10',
    ];

    public function save()
    {
        $this->validate();

        $response = ApiService::post('/api/posts', [
            'title' => $this->title,
            'content' => $this->content,
        ]);
        // dd($response);
        if ($response['success']) {
            session()->flash('message', 'Post created successfully!');
            return $this->redirectRoute('dashboard', navigate: true);
        }

        session()->flash('error', 'Failed to create post.');
    }

    public function render()
    {
        return view('livewire.posts.create');
    }
}
