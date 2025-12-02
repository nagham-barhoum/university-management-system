<?php

namespace App\Models;

use App\Traits\FileManager;
use App\Traits\handleMultiMedia;
use App\Traits\SaveImage;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Department extends Model
{
    use HasFactory,SoftDeletes,handleMultiMedia;

    protected $fillable = [
//
    ];




    /* Relations */
    public function college(){
//
    }
}
