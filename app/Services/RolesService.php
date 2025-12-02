<?php

namespace App\Services;


use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

class RolesService
{
    protected $model, $request;

    public function __construct(Role $model, Request $request)
    {
        $this->model = $model;
        $this->request = $request;
    }

    public function rules()
    {
        return [
            'user_id' => 'required|integer|exists:users,id',
            'can_add_user'=>'required|boolean',
          
        ];
    }
    public function list($pageNumber,$per_page): LengthAwarePaginator
    {
        return $this->model->withTrashed()->paginate($per_page, ['*'], 'page', $pageNumber);
    }

    public function find(int $id): ?Model
    {
        return $this->model->where('user_id',$id)->first();
    }

    public function update(int $id, array $attributes): Model
    {
        $rule = $this->find($id);
        $rule->update($attributes);
        return $rule;
    }


}
