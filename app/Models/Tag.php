<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasFactory;
    use HasUuids;
     //استخدام مفاتيح أساسية مخصصة
    protected $primaryKey = 'id';//primary key
    protected $keyType = 'string';//UUID or int
    public $incrementing = false;//auto increment

    protected $table = 'tag';//table name
    //use has factory trait to use factory method
    protected $fillable = ['title' ];//fields that can be updated
    protected $guarded = ['id'];//fields that cannot be updated
    public function posts()
    {
        return $this->belongsToMany(Post::class);
    }
}
