<?php

namespace App\Http\Controllers;

use App\Http\Requests\commands\AddCommandsRequest;
use App\Http\Requests\commands\checkStudentRequest;
use App\Http\Requests\commands\checkUserRequest;
use App\Http\Requests\commands\FilterCommandsRequest;
use App\Http\Requests\commands\UpdateFileCommandRequest;
use App\Http\Resources\CommandBaseResource;
use App\Http\Resources\CommandResource;
use App\Services\CommandService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

//أوامر قرارات جامعية يتم اصدارها لطلاب
class CommandController extends Controller
{
    protected $commandService;

    public function __construct(CommandService $commandService)
    {
        $this->middleware(['jwt','expire']);
        $this->commandService = $commandService;
    }
    /** @OA\Get(
     *     path="/api/command/getAll",
     *     summary="getAll Command's info",

     **/
    public function getAll(FilterCommandsRequest $request)
    {

    }
    /** @OA\Post(
     *     path="/api/command/store",
     *     summary="add new Command ",
     *     security={{"user":{}}},

     **/

    public function store(AddCommandsRequest $request)
    {

    }
    /** @OA\Post(
     *     path="/api/command/update-file/{id}",
     *     summary="update file command's info",

     **/
    public function updateFile(UpdateFileCommandRequest $request, int $id)
    {

    }
    /** @OA\Get(
     *     path="/api/command/get/{id}",
     *     summary="git Command's info",

     **/
    public function get($id)
    {
    }

    /** @OA\Post(
     *     path="/api/command/update/{id}",
     *     summary="update Command's info",

     **/
    public function update(AddCommandsRequest $request, int $id)
    {

    }
    /** @OA\Post(
     *     path="/api/command/check-student",

     **/

    public function checkStudent(checkStudentRequest $request)
    {

    }

    /** @OA\Post(
     *     path="/api/command/delete/{id}",
     *     summary="delete Command's info",

     **/
    public function delete($id)
    {

    }
    /** @OA\Post(
     *     path="/api/command/destroy/{id}",
     *     summary="destroy Command's info",

     **/
    public function destroy($id)
    {

    }
    /** @OA\Get(
     *     path="/api/command/list-trashed",
     *     summary="listTrashed Command's info",
     *     security={{"user":{}}},

     **/
    public function trashed(Request $request)
    {

    }
    /** @OA\Post(
     *     path="/api/command/restore/{id}",
     *     summary="restore Command's info",
     *     security={{"user":{}}},

     **/
    public function restore(int $id)
    {
        
    }
}
