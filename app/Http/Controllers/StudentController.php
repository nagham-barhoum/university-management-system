<?php

namespace App\Http\Controllers;

use App\Http\Requests\students\AddStudentsRequest;
use App\Http\Requests\students\FilterStudentsRequest;
use App\Http\Requests\students\SearchStudentsRequest;
use App\Http\Requests\students\UpdateImageStudentsRequest;
use App\Http\Requests\students\UpdateStudentsRequest;
use App\Http\Requests\users\UpdateUsersRequest;
use App\Http\Resources\StudentResource;
use App\Services\StudentService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    protected $studentService;

    public function __construct(StudentService $studentService)
    {
        $this->middleware(['jwt','expire']);
        $this->studentService = $studentService;
    }
    /** @OA\Get(
     *     path="/api/student/getAll",
     **/
    public function getAll(FilterStudentsRequest $request)
    {
        $students = $this->studentService->list($request->validated(),$request->page_number,$request->is_all);
        return self::assistApiResponse(['data' => $students]);
    }
    /** @OA\GET(
     *     path="/api/student/list-trashed",
     **/
    public function trashed(Request $request)
    {
    }
    /** @OA\Post(
     *     path="/api/student/store",
     **/

    public function store(AddStudentsRequest $request)
    {
    }

    /** @OA\Get(
     *     path="/api/student/get/{id}",
     **/
    public function get(int $id)
    {
    }
    /** @OA\Post(
     *     path="/api/student/update/{id}",
     *     summary="update student's info",
     **/
    public function update(UpdateStudentsRequest $request, int $id)
    {
    }

    /** @OA\Post(

     **/
    public function delete($id)
    {
    }
    /** @OA\Post(
     **/
    public function destroy($id)
    {

    }

    /** @OA\POST(
     *     path="/api/student/restore/{id}",
     **/
    public function restore($id)
    {

    }
}
