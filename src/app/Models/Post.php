<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Post extends Model
{
    use HasFactory; // テストで仮の記事を作れるようにする

    // この記事を書いた人をたどる道
    /** @return BelongsTo<User, $this> */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // この記事に付いたいいね
    /** @return HasMany<Like, $this> */
    public function likes(): HasMany
    {
        return $this->hasMany(Like::class);
    }

    // この記事に付いたコメント
    /** @return HasMany<Comment, $this> */
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    // この人は、もういいねを押したか
    public function isLikedBy(?User $user): bool
    {
        return $user !== null && $this->likes()->where("user_id", $user->id)->exists();
    }

    // カテゴリーの色:未分類は灰色、ほかは名前ごとに決まった色
    public function categoryColor(): string
    {
        if ($this->category === "未分類") {
            return "#6c757d";
        }

        // 青、緑、ピンク、紫、オレンジ、青緑
        $colors = ["#0b5ed7", "#157347", "#c2255c", "#6f42c1", "#c2410c", "#0f766e"];

        return $colors[crc32($this->category) % count($colors)];
    }

    // 画像を見るための住所(画像がなければ null)
    // 公開中のブログは CloudFront の住所、Mac の中は30分だけ使える住所
    public function imageUrl(): ?string
    {
        if (! $this->image_path) {
            return null;
        }
        if (config('filesystems.default') === 's3' && config('filesystems.disks.s3.url')) {
            return Storage::url($this->image_path);
        }
        return Storage::temporaryUrl($this->image_path, now()->addMinutes(30));
    }
}
