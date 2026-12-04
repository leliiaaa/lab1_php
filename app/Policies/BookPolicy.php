<?php

declare(strict_types=1);

namespace App\Policies;

use App\Models\Book;
use App\Models\User;

class BookPolicy
{
    public function viewAny(?User $user): bool
    {
        return true;
    }

    public function view(?User $user, Book $book): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return true;
    }

    public function update(User $user, Book $book): bool
    {
        return $book->user_id !== null && $user->id === $book->user_id;
    }

    public function delete(User $user, Book $book): bool
    {
        return $book->user_id !== null && $user->id === $book->user_id;
    }
}
