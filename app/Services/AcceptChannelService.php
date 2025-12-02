<?php

namespace App\Services;

use App\Models\AcceptanceChannel;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

class AcceptChannelService
{
    protected $model, $request, $per_page;

    public function __construct(AcceptanceChannel $model, Request $request)
    {
        $this->model = $model;
        $this->request = $request;
        $this->per_page =  env('PER_PAGE');
    }

    public function rules($id = null)
    {
        return [

        ];
    }
    public function list($page_number, $is_all)
    {

    }

    public function store(array $attributes): Model
    {
        return $this->model->create($attributes);
    }

    public function find(int $id): ?Model
    {
        return $this->model->findOrFail($id);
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

    public function listTrashed()
    {
    }

    public function restore($id)
    {

    }
}
