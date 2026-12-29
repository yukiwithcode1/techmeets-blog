<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    // この記事を書いた人をたどる道
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}