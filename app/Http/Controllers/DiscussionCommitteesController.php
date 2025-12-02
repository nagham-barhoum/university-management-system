<?php

namespace App\Http\Controllers;

use App\Http\Requests\committees\DiscussionCommitteesRequest;
use App\Http\Resources\DiscussionCommitteesResource;
use App\Services\DiscussionCommitteesService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
//لجنة مناقشة المشاريع
class DiscussionCommitteesController extends Controller
{
    protected $discussionCommitteesService;

    public function __construct(DiscussionCommitteesService $discussionCommitteesService)
    {
        $this->middleware([ 'jwt','expire']);
        $this->discussionCommitteesService = $discussionCommitteesService;
    }
    /** @OA\Post(
     *     path="/api/discussion-committees/store",

     **/

    public function store(DiscussionCommitteesRequest $request)
    {

            $member = $this->discussionCommitteesService->store($request->validated());

    }

    /** @OA\Get(
     *     path="/api/discussion-committees/get/{id}",

     **/
    public function get(int $id)
    {

            $member =  $this->discussionCommitteesService->find($id);
            return self::assistApiResponse(['data' => DiscussionCommitteesResource::make($member)], 'data get success');

    }
    /** @OA\Post(
     *     path="/api/discussion-committees/update/{id}",
     *     summary="update discussion-committees's info",
     **/
    public function update(DiscussionCommitteesRequest $request, int $id)
    {

            $college = $this->discussionCommitteesService->update($id, $request->validated());

    }
    /** @OA\Post(
     *     path="/api/discussion-committees/delete/{id}",
     *     summary="delete discussion-committees's info",
     *     security={{"user":{}}},
     **/
    public function delete($id)
    {
        $deleted= $this->discussionCommitteesService->delete($id);
    }
}
