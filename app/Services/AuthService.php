<?php
namespace App\Services;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthService implements BaseServiceInterface
{
    protected $model, $request;

    public function __construct(User $model, Request $request)
    {
        $this->model = $model;
        $this->request = $request;
    }

    public function changePassword(array $attributes): bool
    {

    }

    public function update(array $attributes): ?Model
    {

    }

    public function find(int $id): ?Model
    {
        return $this->model->findOrFail($id);
    }

    public function hash(string $password): string
    {

    }
}
