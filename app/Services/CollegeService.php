<?php

namespace App\Services;

use App\Models\College;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Eloquent\Model;
use Symfony\Component\CssSelector\Node\ElementNode;

class CollegeService
{
    protected $model, $request, $per_page;

    public function __construct(College $model, Request $request)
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

    }

    public function find(int $id): ?Model
    {

    }

    public function update(int $id, array $attributes): Model
    {

    }
    public function findItsDepartment(int $id){

    }

    public function delete($id)
    {
        
    }
}
