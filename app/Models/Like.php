<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Like extends Model
{

    protected $fillable = ['user_id', 'post_id', 'liked'];
    protected $casts = [
        'liked' => 'boolean',
    ];    

    protected static function boot()
    {
        parent::boot();        
        static::saved(function ($like) {
            Post::where('id', $like->post_id)->update([
                'totalLikes' => Like::where('post_id', $like->post_id)->where('liked', true)->count()
            ]);
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function post()
    {
        return $this->belongsTo(Post::class);
    }

}
