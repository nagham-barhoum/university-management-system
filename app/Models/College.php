<?php

namespace App\Models;

use App\Traits\handleMultiMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class College extends Model
{
    use HasFactory,SoftDeletes,handleMultiMedia;
    // protected $cascadeDeletes = ['departments'];
    protected $fillable = [
        'name',
        'description',
        'image'
    ];


    /* Relations */
    public function departments()
    {
        return $this->hasMany(Department::class);
    }
    public function students()
    {
        return $this->hasMany(Student::class);
    }

}
