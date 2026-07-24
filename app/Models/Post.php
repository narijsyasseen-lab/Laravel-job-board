<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
class Post extends Model
{
    use HasUuid,HasFactory; // Use the HasUuid trait for UUID primary key generation
    //استخدام مفاتيح أساسية مخصصة
    protected $primaryKey = 'id';//primary key
    protected $keyType = 'string';//UUID or int
    public $incrementing = false;//auto increment

    protected $table = 'post';//table name
    //use has factory trait to use factory method
    protected $fillable = ['title','body','published','usre_id' ];//flelds that can be update
   
   //user_id
    protected $guarded = ['id'];//fields that cannot be update;  
    public function user(){
        return $this->belongsTo(User::class);
    } 

// php artisan make:migration create _post_table
public function comments()
    {
        return $this->hasMany(Comment::class);
    }
public function tags()
    {
        return $this->belongsToMany(Tag::class);
    }
}