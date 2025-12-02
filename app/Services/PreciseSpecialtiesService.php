<?php

namespace App\Services;

use App\Models\PreciseSpecialty;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

class PreciseSpecialtiesService
{
    protected $model, $request,$per_page;

    public function __construct(PreciseSpecialty $model, Request $request)
    {
        $this->model = $model;
        $this->request = $request;
        $this->per_page =  env('PER_PAGE' );
    }

    public function rules($id = null)
    {
        return [
            'name' => $id ? 'nullable|string|min:3|max:255' : 'required|string|min:3|max:255',
            'description' => $id ? 'nullable|string|min:3|max:255' : 'required|string|min:3|max:255',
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
