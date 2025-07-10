<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    use HasUlids;      
    //
protected $primaryKey = 'id';
protected $keyType = 'string';
public $incrementing = false;
  
     protected $table="tag";
    protected $fillable = [
        'title',
    ];
    protected $guarded = [
        'id'
    ];
     public function posts(){
        return $this->belongsToMany(Post::class);
    }

}
