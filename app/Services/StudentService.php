<?php

namespace App\Services;


use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

class StudentService
{
    protected $model, $request, $per_page;

    public function __construct(Student $model, Request $request)
    {
        $this->model = $model;
        $this->request = $request;
        $this->per_page =  env('PER_PAGE');
    }

    public function list($filters = [],$pageNumber = 1, $is_all = null)
    {
        if ($is_all) {
            return $this->model->with('department', 'acceptance_channel', 'college', 'precise_specialties', 'public_specialties')->where('is_postpone', false)->get();
        } else {
            $query = $this->model->newQuery();

            if (!empty($filters['college_id'])) {
                $query->where('college_id', $filters['college_id']);
            }
             }
    }
    public function store(array $attributes): Model
    {
        return $this->model->create($attributes);
    }


    public function find(int $id): ?Model
    {
        return $this->model->with('department', 'acceptance_channel', 'college', 'precise_specialties', 'public_specialties')->findOrFail($id);
    }

    public function update(int $id, array $attributes): Model
    {

    }

    public function delete($id)
    {

    }


    public function destroy($id)
    {

    }

    public function listTrashed(): LengthAwarePaginator
    {
    }

    public function restore($id)
    {
       
    }
}
