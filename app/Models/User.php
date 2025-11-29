<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'age',
        'location',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Get the images for the user.
     */
    public function images(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(UserImage::class)->orderBy('order');
    }

    /**
     * Get the interactions initiated by the user (swipes).
     */
    public function interactions(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(UserInteraction::class, 'swiper_id');
    }

    /**
     * Get the users this user has swiped on (liked or disliked).
     */
    public function swipedUsers(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(UserInteraction::class, 'swiper_id');
    }

    /**
     * Get the users who have swiped on this user.
     */
    public function swipedOnUsers(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(UserInteraction::class, 'swiped_id');
    }

    /**
     * Get the users this user has liked.
     */
    public function likes(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(UserInteraction::class, 'swiper_id')->where('type', 'like');
    }

    /**
     * Get the users this user has disliked.
     */
    public function dislikes(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(UserInteraction::class, 'swiper_id')->where('type', 'dislike');
    }

    /**
     * Get the users that have liked this user.
     */
    public function likedBy(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(UserInteraction::class, 'swiped_id')->where('type', 'like');
    }

    /**
     * Get the users that have disliked this user.
     */
    public function dislikedBy(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(UserInteraction::class, 'swiped_id')->where('type', 'dislike');
    }
}
