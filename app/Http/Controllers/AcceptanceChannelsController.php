<?php

namespace App\Http\Controllers;

use App\Http\Requests\accept_channels\AcceptChannelsRequest;
use App\Http\Resources\AcceptChannelsResource;
use App\Services\AcceptChannelService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
//قنوات القبول
class AcceptanceChannelsController extends Controller
{
    protected $acceptChannelService;

    public function __construct(AcceptChannelService $acceptChannelService)
    {
        $this->middleware(['jwt','expire']);
        $this->acceptChannelService = $acceptChannelService;
    }
    /** @OA\Get(
     *     path="/api/acceptance-channel/getAll",
     *     summary="getAll channel's info",

     **/
    public function getAll(Request $request)
    {
        $accept_channels = $this->acceptChannelService->list($request->page_number, $request->is_all);
        return self::assistApiResponse(['data' => $accept_channels]);
    }
    /** @OA\Post(
     *     path="/api/acceptance-channel/store",
     *     summary="add new Acceptance Channel ",

     **/
    public function store(AcceptChannelsRequest $request)
    {
         $accept_channels = $this->acceptChannelService->store($request->validated());
            // 'data' => AcceptChannelsResource::make($accept_channels);

    }
    /** @OA\Get(
     *     path="/api/acceptance-channel/get/{id}",

     **/
    public function get(int $id)
    {

    }
    /** @OA\Post(
     *     path="/api/acceptance-channel/update/{id}",
     *     summary="update Acceptance Channels's info",

     **/
    public function update(AcceptChannelsRequest $request, int $id)
    {

    }
    /** @OA\Post(
     *     path="/api/acceptance-channel/delete/{id}",
     *     summary="delete Acceptance Channel's info",

     **/
    public function delete($id)
    {
        
    }
}
