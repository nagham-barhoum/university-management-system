<?php

namespace App\Services;

use App\Models\Role;
use App\Models\Rule;
use App\Models\User;
use App\Services\BaseServiceInterface;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class UserService implements BaseServiceInterface
{
    protected $model, $request, $per_page;

    public function __construct(User $model, Request $request)
    {
        $this->model = $model;
        $this->request = $request;
        $this->per_page =  env('PER_PAGE');
    }

    public function add_rules($id = null)
    {
        return [


        ];
    }
    public function password_rules($id = null)
    {

    }
    public function list($pageNumber): LengthAwarePaginator
    {
    }

    public function store(array $attributes): Model
    {
        //hash password
        //create user
        //add role for the user

    }

    public function find(int $id): ?Model
    {
        return $this->model->findOrFail($id);
    }

    public function update(int $id, array $attributes): ?Model
    {

    }
    public function changePassword(int $id, array $attributes): bool
    {

    }

    public function destroy($id)
    {

    }

    public function listTrashed(): LengthAwarePaginator
    {
        return $this->model->onlyTrashed()->paginate(15);
    }

    public function restore($id)
    {

    }

    public function delete($id)
    {

    }

    public function hash(string $password): string
    {
        return Hash::make($password);
    }


}
