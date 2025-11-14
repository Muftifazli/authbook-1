<?php

namespace App\Policies;

use App\Models\Author;
use App\Models\User;

class AuthorPolicy
{
    public function viewAny(User $user): bool
    {
        return true; 
    }

    public function view(User $user, Author $author): bool
    {
        return true;
    }
}
