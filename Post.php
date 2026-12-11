<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = ['title', 'content', 'image', 'status', 'user_id'];

    // Update otomatis created_at dan updated_at
    public $timestamps = true;

    /** ----- Relationship ----- */
    /**
     * Get the user for the blog post.
     */
    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }
    
    public function comments()
    {
        return $this->hasMany('App\Models\Comment');
    }
}
