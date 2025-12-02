<?php

namespace App\Models;

use App\Enums\CommandsEnums;
use App\Enums\PeriodStudyEnums;
use App\Enums\ProgramEnums;
use App\Traits\handleMultiMedia;
use Carbon\Carbon;
use Dyrynda\Database\Support\CascadeSoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use HasFactory, SoftDeletes, handleMultiMedia, CascadeSoftDeletes;
    protected static function boot()
    {
        parent::boot();
        static::deleting(function ($model) {
            $model->commands()->detach();
        });
    }
    protected $fillable = [
        'first_name',
        'second_name',
        'third_name',
        'fourth_name',
        'mother_name',
        'birth_year',
        'email',

    ];

    protected $appends = [
        'is_postpone',
        'end_study_date',
        'study_period',
        'is_end_relation',
        'end_study_date_with_commands',
        'command_for_supervision_info',
    ];
    protected $hidden = [
        'study_period',
        'command_for_supervision_info',
        'command_for_extension_info'
    ];
    public function getStudyPeriodAttribute(): string
    {

    }
    public function  getEndStudyDateAttribute()
    {

    }
    public function getEndStudyDateWithCommandsAttribute()
    {

    }
    public function getIsPostponeAttribute(): bool
    {
        $command_postpone = $this->commands()->where('type', CommandsEnums::Decision_to_postpone->value)->first();
        if ($command_postpone) {
            if ($command_postpone->postponement_year > now()) {
                return true;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    public function getIsEndRelationAttribute(): bool
    {

    }
    public function getCommandForSupervisionInfoAttribute()
    {
       
    }



    public function college()
    {
        return $this->belongsTo(College::class);
    }
    public function department()
    {
        return $this->belongsTo(Department::class);
    }
    public function acceptance_channel()
    {
        return $this->belongsTo(AcceptanceChannel::class);
    }
    public function public_specialties()
    {
        return $this->belongsTo(PublicSpecialty::class);
    }
    public function precise_specialties()
    {
        return $this->belongsTo(PreciseSpecialty::class);
    }
    public function commands()
    {
        return $this->belongsToMany(Command::class)->withPivot('period_from', 'period_to', 'first_supervisor_name', 'co_supervisor_name', 'project_name_ar', 'project_name_an');
    }
}
