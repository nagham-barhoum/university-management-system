<?php

namespace App\Http\Controllers;

use App\Traits\ApiResponse;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Foundation\Validation\ValidatesRequests;
use Illuminate\Routing\Controller as BaseController;

/**
 * @OA\Info(
 *     title="Akwad Api",
 *     version="1.0.0",
 *     description="Akwad company project"
 * ),
 *  * @OA\SecurityScheme(
 *   securityScheme="user",
 *   in="header",
 *   name="user",
 *   type="http",
 *   scheme="bearer",
 *   bearerFormat="JWT",
 * )
 */
class Controller extends BaseController
{
    use AuthorizesRequests, ValidatesRequests ,ApiResponse;
}
