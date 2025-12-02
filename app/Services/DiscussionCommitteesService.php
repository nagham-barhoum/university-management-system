<?php

namespace App\Services;

use App\Models\DiscussionCommittee;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;

class DiscussionCommitteesService
{
    protected $model, $request, $per_page;

    public function __construct(DiscussionCommittee $model, Request $request)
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

    public function delete($id)
    {
        
    }
}
