<?php

namespace App\Http\Controllers;

use App\Http\Requests\Specialties\SpecialtiesRequest;
use App\Http\Resources\SpecialtiesResource;
use App\Services\PreciseSpecialtiesService;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;
//التخصصات الدقيقة (ضمن الجامعة)
class PreciseSpecialtiesController extends Controller
{
    protected $preciseSpecialtiesService;

    public function __construct(PreciseSpecialtiesService $preciseSpecialtiesService)
    {
        $this->middleware(['jwt','expire']);
        $this->preciseSpecialtiesService = $preciseSpecialtiesService;
    }
    /** @OA\Get(
     *     path="/api/precise-specialty/getAll",
     *     summary="getAll precise Specialty's info",
     *     security={{"user":{}}},

     **/
    public function getAll(Request $request)
    {

    }
    /** @OA\Post(
     *     path="/api/precise-specialty/store",
     *     summary="add new precise Specialty ",

     **/

    public function store(SpecialtiesRequest $request)
    {

            // $preciseSpecialty = $this->preciseSpecialtiesService->store($request->validated());
            // return self::assistApiResponse(['data' => SpecialtiesResource::make($preciseSpecialty)], 'data get success');

    }
    /** @OA\Get(
     *     path="/api/precise-specialty/get/{id}",
     *     summary="git precise Specialty's info",

     **/
    public function get(int $id)
    {

    }
    /** @OA\Post(
     *     path="/api/precise-specialty/update/{id}",
     *     summary="update precise Specialty's info",
     *security={{"user":{}}},
     **/
    public function update(SpecialtiesRequest $request, int $id)
    {

    }
    /** @OA\Post(
     *     path="/api/precise-specialty/delete/{id}",
     *     summary="delete precise Specialty's info",
     *security={{"user":{}}},

     **/
    public function delete($id)
    {
    
    }
}
