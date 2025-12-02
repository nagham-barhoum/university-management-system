<?php

namespace App\Models;

use App\Enums\CommandsEnums;
use App\Traits\handleMultiMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DiscussionCommittee extends Model
{
    use HasFactory, handleMultiMedia, SoftDeletes;

    protected $fillable = [
        //
    ];

    protected $appends = [
        'have_commands'
    ];
    public function getHaveCommandsAttribute()
    {
        //
    }
}
