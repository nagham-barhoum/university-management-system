<?php

namespace App\Services;

use App\Enums\CommandsEnums;
use App\Models\Command;
use App\Models\Student;
use Carbon\Carbon;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\DB;

class CommandService
{
    protected $model, $request, $per_page;

    public function __construct(Command $model, Request $request)
    {
        $this->model = $model;
        $this->request = $request;
        $this->per_page =  env('PER_PAGE');
    }
    public function list($filters = [], $pageNumber): LengthAwarePaginator
    {
          }

    public function store(array $attributes)
    {
        if ($attributes['type'] == CommandsEnums::1 ->value) {
            $attributes['discussion_Committee'] = json_encode($attributes['discussion_Committee']);
        }
        DB::beginTransaction();
        $command = Command::create($attributes);
        // Attach students to the command
        $studentsInfo = json_decode($attributes['studentsInfo']);
        foreach ( $studentsInfo  as $student) {
            $check = $this->checkStudent(['student_id' => $student->id, 'command_type' => $attributes['type'], 'period' => 1]);
            if (!$check[0]) {
                DB::rollBack();
                throw new Exception();
            }
            if (isset($student->period_from) && isset($student->period_to)) {
                 students()->attach($student->id, ['period_from' => $student->period_from, 'period_to' => $student->period_to]);
            } elseif ($attributes['type'] == CommandsEnums::2 ->value) {
                if (isset($student->first_supervisor_name) && isset($student->project_name_ar) && isset($student->project_name_an)) {
                }
            } else {
                $command->students()->attach($student->id);
            }
        }
        DB::commit();
        return $command;
    }

    public function find(int $id): ?Model
    {
        return $this->model->with('students')->findOrFail($id);
    }

    public function update(int $id, array $attributes): Model
    {
        $command = $this->find($id);
        // Update command details
        if (isset($attributes['type']) && $attributes['type'] == CommandsEnums::1->value) {
            $attributes['discussion_Committee'] = json_encode($attributes['discussion_Committee']);
        }
        DB::beginTransaction();
        $command->update($attributes);
        $studentsInfo = json_decode($attributes['studentsInfo']);
        foreach ( $studentsInfo  as $student) {
            if (isset($student->period_from) && isset($student->period_to)) {

                $command->students()->sync($student->id);
            }
        }
        return $command;
    }
    public function updateFile(int $id, array $attributes): Model
    {

    }
    public function getByFilter(array $filters)
    {
            // $commands =  $commands = $this->filter($filters['type'], 'type');

    }
    public function filter($filter, $type)
    {

    }
    public function delete($id)
    {
        $user = $this->model->findOrFail($id);
        $user->forceDelete();
    }
    public function destroy($id)
    {
        $user = $this->find($id);
        $user->delete();
    }

    public function listTrashed($pageNumber, $per_page): LengthAwarePaginator
    {
        return $this->model->onlyTrashed()->paginate($per_page, ['*'], 'page', $pageNumber);
    }

    public function restore($id)
    {
        $user = $this->model->onlyTrashed()->findOrFail($id);
        $user->restore();
    }

    public function checkStudent($attributes)
    {
        $user = Student::findOrFail($attributes['student_id']);
        if ($user->commands()->where('type', $attributes['command_type'])->exists()) {
            return [false, 'message' => 'الطالب لديه الأمر بالفعل '];
        }
        switch ($attributes['command_type']) {
            case CommandsEnums::1->value:
                break;
            case CommandsEnums::2->value:
                break;
            case CommandsEnums::3->value:
                 break;
            case CommandsEnums::4->value:

                break;
            case CommandsEnums::5->value:
                break;

            case CommandsEnums::6->value:
                break;

            case CommandsEnums::7->value:
                break;
            case CommandsEnums::8->value:
                               break;
            case CommandsEnums::9->value:
                               break;
            case CommandsEnums::10->value:
                              break;
            case CommandsEnums::11->value:

                break;
            case CommandsEnums::12->value:
                break;
            case CommandsEnums::13->value:

                break;
            case CommandsEnums::14->value:
                                break;
            case CommandsEnums::15->value:
                break;
            case CommandsEnums::16->value:

                break;
            case CommandsEnums::17->value:
               
                break;
        }
    }
}
