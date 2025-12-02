<?php
namespace App\Http\SwaggerSchemas\Auth;
/** @OA\Schema(
 *      title="Login",
 *      @OA\Property(
 *          property="email",
 *          description="your email",
 *          type="string",
 *          example="support@akwad.com"
 *      ),
 *      @OA\Property(
 *          property="password",
 *          description="your password",
 *          type="password",
 *           example="12345678"
 *      ),
 *       required={"email", "password"}
 *  )
 */
class Login{
    public $email;
    public $password;
}
