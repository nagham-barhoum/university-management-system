<?php

namespace App\Http\Controllers;

use App\Http\Requests\departments\DepartmentsRequest;
use App\Http\Resources\DepartmentWithCollegeResource;
use App\Services\DepartmentsService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class DepartmentsController extends Controller
{
    protected $departmentService;

    public function __construct(DepartmentsService $departmentService)
    {
        $this->middleware(['jwt','expire']);
        $this->departmentService = $departmentService;
    }
    /** @OA\Get(
     *     path="/api/department/getAll",
     **/
    public function getAll(Request $request)
    {
        $departments = $this->departmentService->list($request->page_number,$request->is_all);
        return self::assistApiResponse(['data' =>$departments]);
    }
    /** @OA\Post(
     *     path="/api/department/store",
     **/

    public function store(DepartmentsRequest $request)
    {

    }
      /** @OA\Get(
     *     path="/api/department/get/{id}",

     **/
    public function get(int $id)
    {

    }
     /** @OA\Post(
     *     path="/api/department/update/{id}",
     *     summary="update departments's info",

     **/
    public function update(DepartmentsRequest $request, int $id)
    {

            $department = $this->departmentService->update($id, $request->validated());

    }
    /** @OA\Post(
     *     path="/api/department/delete/{id}",
     *     summary="delete departments's info",
     **/
    public function delete($id)
    {
        try {
            $canDelete = $this->departmentService->delete($id);
            if ($canDelete) {

            }
    }
}
