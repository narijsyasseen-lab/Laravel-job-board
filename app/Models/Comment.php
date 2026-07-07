<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;



class Comment extends Model
{
    use HasUuids;
    use HasFactory;
     //استخدام مفاتيح أساسية مخصصة
    protected $primaryKey = 'id';//primary key
    protected $keyType = 'string';//UUID or int
    public $incrementing = false;//auto increment

    protected $table = 'comments';//table name
    //use has factory trait to use factory method
    protected $fillable = ['author','content','post_id' ];//flelds that can be update
    protected $guarded = ['id'];//fields that cannot be update;
    
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
   
}
