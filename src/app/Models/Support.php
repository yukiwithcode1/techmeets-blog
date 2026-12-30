<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Support extends Model
{
    protected $fillable = ['user_id', 'post_id', 'amount', 'stripe_session_id'];

    // 応援した人をたどる道
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 応援した記事をたどる道
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}
