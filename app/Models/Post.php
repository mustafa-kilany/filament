<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'thumbnail',
        'title',
        'color',
        'slug',
        'category_id',
        'content',
        'tags',
        'published',
    ];

    public function category()
{
    return $this->belongsTo(Category::class);
}
 public function setTagsAttribute($value)
    {
        $this->attributes['tags'] = is_array($value) ? implode(',', $value) : $value;
    }

    public function getTagsAttribute($value)
    {
        return explode(',', $value);
    }

     public function authors()
{
    return $this->belongsToMany(User::class, 'post_user' )->withPivot(['order'])->withTimestamps()
        ->withTimestamps();
}
public function comment()
{
    return $this->morphMany(Comment::class, 'commentable');
}

}