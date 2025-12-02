<?php

namespace App\Http\Controllers;

use App\Http\Requests\colleges\CollegesRequest;
use App\Http\Resources\CollegesResource;
use App\Http\Resources\CollegeWithDepartmentResource;
use App\Services\CollegeService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class CollegesController extends Controller
{
    protected $collegeService;

    public function __construct(CollegeService $collegeService)
    {
        $this->middleware(['jwt','expire']);
        $this->collegeService = $collegeService;
    }
    /** @OA\Get(
     *     path="/api/college/getAll",
     *     summary="getAll college's info",
     **/
    public function getAll(Request $request)
    {
        $colleges = $this->collegeService->list($request->page_number,$request->is_all);
        return self::assistApiResponse(['data' => $colleges]);
    }
    /** @OA\Post(
     *     path="/api/college/store",
     *     summary="add new college ",
     **/

    public function store(CollegesRequest $request)
    {
    }

    /** @OA\Get(
     *     path="/api/college/get/{id}",
     *     summary="git college's info",
     **/
    public function get(int $id)
    {

    }
    /** @OA\Get(
     *     path="/api/college/getDepByCollage/{id}",
     *     summary="git departments's info",
     *     security={{"user":{}}},

     **/
    public function getDeptByCollage(int $id)
    {

    }
    /** @OA\Post(
     *     path="/api/college/update/{id}",
     *     summary="update college's info",

     **/
    public function update(CollegesRequest $request, int $id)
    {

    }
    /** @OA\Post(
     *     path="/api/college/delete/{id}",
     *     summary="delete college's info",

     **/
    public function delete($id)
    {
      
            $canDelete = $this->collegeService->delete($id);

    }
}
