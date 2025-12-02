<?php

namespace App\Services;

use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

class DepartmentsService
{
    protected $model, $request, $per_page;

    public function __construct(Department $model, Request $request)
    {
        $this->model = $model;
        $this->request = $request;
        $this->per_page =  env('PER_PAGE');
    }

    public function rules($id = null)
    {
        return [

            'college_id' =>  $id ? 'nullable|integer|exists:colleges,id' : 'required|integer|exists:colleges,id'
        ];
    }
    public function list($page_number, $is_all)
    {

    }

    public function store(array $attributes): Model
    {

    }

    public function find(int $id): ?Model
    {

    }

    public function update(int $id, array $attributes): Model
    {

    }

    public function delete($id)
    {
       
    }
}
