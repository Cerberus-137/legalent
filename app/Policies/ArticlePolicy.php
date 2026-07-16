<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Article;

class ArticlePolicy
{
    public function isAdmin(User $user): bool
    {
        return $user->is_admin;
    }

    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Article $article): bool
    {
        return $article->is_published || $user->is_admin;
    }

    public function create(User $user): bool
    {
        return $user->is_admin;
    }

    public function update(User $user, Article $article): bool
    {
        return $user->is_admin || $article->user_id === $user->id;
    }

    public function delete(User $user, Article $article): bool
    {
        return $user->is_admin;
    }
}
