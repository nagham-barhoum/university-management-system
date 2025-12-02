<?php

namespace App\Http\Controllers;

use App\Enums\ProgramEnums;


class ProgramsController extends Controller
{
      /** @OA\Get(
     *     path="/api/program/enums",
     *     summary="git programs info",
     *     security={{"user":{}}},
     *     tags={"Programs"},
     *       
     * )
     **/
    public function getProgramEnums()
    {
        return self::assistApiResponse(['data'=>ProgramEnums::getProgramEnums()],'get Model Succeefully') ;
    }
}
