<?php

namespace App\Livewire\Users;

use Livewire\Component;
use App\Models\User;

class Table extends Component
{
    public $users;

    public function mount()
    {
        $this->users = User::all();
        [
            'users' => $this->users
        ];
    }



    public function render()
    {
        return view('livewire.users.table');
    }
}