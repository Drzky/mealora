<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class CommunityPost extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'category',
        'content',
        'image',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function comments(): HasMany
    {
        return $this->hasMany(CommunityComment::class)
            ->latest();
    }

    public function likes(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'community_post_likes',
            'community_post_id',
            'user_id'
        )->withTimestamps();
    }

    public function getLikesCountAttribute(): int
    {
        return $this->likes()->count();
    }

    public function getCommentsCountAttribute(): int
    {
        return $this->comments()->count();
    }

    public function isLikedBy($user): bool
    {
        if (!$user) {
            return false;
        }

        return $this->likes()
            ->where('users.id', $user->id)
            ->exists();
    }
}