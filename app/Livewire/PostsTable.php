<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Post;

class PostsTable extends Component
{
    public $posts = [];
    public $title, $content, $postId;
    public $isEditing = false;

    public function mount()
    {
        $this->loadPosts();
    }

    public function loadPosts()
    {
        $this->posts = Post::latest()->get();
    }

    public function resetFields()
    {
        $this->title = '';
        $this->content = '';
        $this->postId = null;
        $this->isEditing = false;
    }

    public function save()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
        ]);

        if ($this->isEditing) {
            $post = Post::find($this->postId);
            $post->update([
                'title' => $this->title,
                'content' => $this->content,
            ]);
        } else {
            Post::create([
                'title' => $this->title,
                'content' => $this->content,
            ]);
        }

        $this->resetFields();
        $this->loadPosts();
    }

    public function edit($id)
    {
        $post = Post::findOrFail($id);
        $this->postId = $post->id;
        $this->title = $post->title;
        $this->content = $post->content;
        $this->isEditing = true;
    }

    public function delete($id)
    {
        Post::findOrFail($id)->delete();
        $this->loadPosts();
    }

    public function render()
    {
        return view('livewire.posts-table');
    }
}

