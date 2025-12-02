<?php

namespace App\Models;

use App\Enums\CommandsEnums;
use App\Traits\handleMultiMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Command extends Model
{
    use HasFactory,SoftDeletes,handleMultiMedia;
    protected static function boot()
    {
        parent::boot();
        static::deleting(function ($command) {
            $command->students()->detach();
        });
    }
    protected $fillable =[
       // nullable required to type  1
        // nullable required to type 2,3,4,11,12
       // nullable required to type 2,3,4,11,12
         // nullable required to type 5
       // nullable required to type 6
        // nullable required to type 7
        // nullable required to type 7
       // nullable required to type 8
   // nullable required to type 8
    // nullable required to type 9
    ];
    protected $appends=[
        'discussionCommitteesInfo'
    ];
    // protected $hidden=[]

    public function getDiscussionCommitteesInfoAttribute()
    {
      //
    }

    public function students()
    {
//
  }
}
