<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    protected $fillable = [
        'user_id',
        'category_id',
        'title',
        'description',
        'location',
        'status',
        'verification_status',
        'visibility',
        'tracking_code',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function media()
    {
        return $this->hasMany(ComplaintMedia::class);
    }

    public function comments()
    {
        return $this->hasMany(Comment::class);
    }

    public function supports()
    {
        return $this->hasMany(ComplaintSupport::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(ComplaintStatusHistory::class);
    }
}