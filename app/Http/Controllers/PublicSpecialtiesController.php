<?php

namespace App\Http\Controllers;

use App\Http\Requests\Specialties\SpecialtiesRequest;
use App\Http\Resources\SpecialtiesResource;
use App\Services\PublicSpecialtiesService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
//التخصصات العامة (ضمن الجامعة)
class PublicSpecialtiesController extends Controller
{    protected $publicSpecialtiesService;

    public function __construct(PublicSpecialtiesService $publicSpecialtiesService)
    {
        $this->middleware(['jwt','expire']);
        $this->publicSpecialtiesService = $publicSpecialtiesService;
    }
    /** @OA\Get(
     *     path="/api/public-specialty/getAll",
     *     summary="getAll public Specialty's info",

     **/
    public function getAll(Request $request)
    {

    }
    /** @OA\Post(
     *     path="/api/public-specialty/store",
     *     summary="add new public Specialty ",
     *     security={{"user":{}}},
     *     tags={"Public Specialties"},
     *     @OA\RequestBody(
     *          required=true,
     *          @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(ref="#/components/schemas/SpecialtyInfo")
     *         ),
     *     ),
     *       @OA\Response(response="200", description="Success", @OA\JsonContent(),),
     *       @OA\Response(response="401", description="unAuthorized", @OA\JsonContent(),),
     *       @OA\Response(response="404", description="not found", @OA\JsonContent(),),
     *       @OA\Response(response="422", description="not Success", @OA\JsonContent(),),
     *       @OA\Response(response="500", description="server error", @OA\JsonContent(),)
     * )
     **/

    public function store(SpecialtiesRequest $request)
    {

    }
      /** @OA\Get(
     *     path="/api/public-specialty/get/{id}",
     *     summary="git public Specialty's info",
     **/
    public function get(int $id)
    {

    }
     /** @OA\Post(
     *     path="/api/public-specialty/update/{id}",
     *     summary="update public Specialty's info",

     **/
    public function update(SpecialtiesRequest $request, int $id)
    {

    }
    /** @OA\Post(
     *     path="/api/public-specialty/delete/{id}",
     *     summary="delete public Specialty's info",

     **/
    public function delete($id)
    {
        
    }
}
