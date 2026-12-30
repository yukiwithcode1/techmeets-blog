<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Post extends Model
{
    use HasFactory; // テストで仮の記事を作れるようにする

    // この記事を書いた人をたどる道
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 画像を見るための、30分だけ使える住所(画像がなければ null)
    public function imageUrl(): ?string
    {
        if (! $this->image_path) {
            return null;
        }
        return Storage::temporaryUrl($this->image_path, now()->addMinutes(30));
    }
}