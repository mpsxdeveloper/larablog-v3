<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{

    protected $fillable = [
        'comment', 
        'user_id', 
        'post_id'
    ];
    
    protected static function boot()
    {
        parent::boot();
        static::created(function ($comment) {
            $comment->post()->increment('totalComments');
        });
        static::deleted(function ($comment) {       
            $comment->post()->decrement('totalComments');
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
