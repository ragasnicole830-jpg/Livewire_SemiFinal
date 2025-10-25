<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Post;

class PostsTableRow extends Component
{
    public Post $post;

    public function archive()
    {
        $this->post->update(['is_archived' => true]);

    }

    public function render()
    {
        return view('livewire.posts-table-row');
    }
}