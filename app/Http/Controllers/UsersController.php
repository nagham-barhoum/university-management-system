<?php

namespace App\Http\Controllers;

use App\Http\Requests\users\AddUsersRequest;
use App\Http\Requests\users\changePasswordRequest;
use App\Http\Requests\users\UpdateStatusRequest;
use App\Http\Requests\users\UpdateUsersRequest;
use App\Http\Resources\UsersResource;
use App\Services\UserService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class UsersController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->middleware(['jwt','expire']);
        $this->userService = $userService;
    }

    /** @OA\Get(
     *     path="/api/user/getAll",

     **/
    public function getAll(Request $request)
    {
        $users = $this->userService->list($request->page_number);
        return self::assistApiResponse(['data' => $users]);
    }
    /** @OA\Post(
     *     path="/api/user/store",

     **/

    public function store(AddUsersRequest $request)
    {

    }

    /** @OA\Get(
     *     path="/api/user/get/{id}",
     *     summary="git user's info",
     **/
    public function get(int $id)
    {
    }
      /** @OA\Post(
     *     path="/api/user/update/{id}",

     **/
    public function update(UpdateUsersRequest $request, int $id)
    {

            $user = $this->userService->update($id, $request->validated());
            return self::assistApiResponse(['data' => UsersResource::make($user)],'Model updated successfully');

    }

    /** @OA\Post(
     *     path="/api/user/delete/{id}",

     **/
    public function delete($id)
    {

    }
    /** @OA\Post(
     *     path="/api/user/destroy/{id}",

     **/
    public function destroy( $id)
    {

    }
        /** @OA\GET(
     *     path="/api/user/list-trashed",

     **/
    public function trashed (Request $request)
    {

    }
       /** @OA\Post(
     *     path="/api/user/restore/{id}",

     **/
    public function restore ( int $id )
    {
     
    }
}
