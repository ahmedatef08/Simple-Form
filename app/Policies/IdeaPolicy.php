<?php

namespace App\Policies;

use App\Models\Idea;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class IdeaPolicy
{

    public function modify(User $user, Idea $idea):Response
    {
        return $idea->user_id === $user->id? Response::allow() : Response::denyAsNotFound();
    }

}
