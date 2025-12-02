<?php

namespace App\Http\Controllers;

use App\Enums\UserStatusEnums;
use App\Enums\UserTypesEnums;
use App\Http\Requests\auth\LoginRequest;
use App\Http\Requests\users\changePasswordRequest;
use App\Http\Requests\users\UpdateInfoUsersRequest;
use App\Http\Requests\users\UpdateUsersRequest;
use App\Http\Resources\UsersResource;
use App\Services\AuthService;
use Exception;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\JsonResponse;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthController extends Controller
{
    protected $authService;

    public function __construct(AuthService $authService)
    {
        $this->middleware('jwt', ['only' => ['me', 'logout', 'changePassword']]);
        $this->middleware('jwt:refresh', ['only' => ['refresh']]);
        $this->authService = $authService;
    }
    /** @OA\Post(
     *     path="/api/auth/login",
     *     summary="login to your account",
     *     tags={"Auth"},
     *       @OA\RequestBody(
     *         required=true,
     *         @OA\MediaType(
     *             mediaType="application/x-www-form-urlencoded",
     *             @OA\Schema(ref="#/components/schemas/Login")
     *         )
     *     ),
     *      @OA\Response(
     *          response=200,
     *          description="Login successful",
     *          @OA\JsonContent(),
     *      ),
     *     @OA\Response(response="422", description="unSuccess")
     * )
     */

    public function login(LoginRequest $request)
    {
        // return($request);
        $credentials = $request->validated();
        if (!$token = auth('api')->attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
            return self::assistApiResponse([],'Unauthorized', 401);
        }
        return $this->createNewToken($token);
    }


    /** @OA\Get(
     *      path="/api/auth/me",
     *      summary="Get user details",
     *      security={{"user":{}}},
     *      tags={"Auth"},
     *      @OA\Response(
     *          response=200,
     *          description="User details retrieved successfully",
     *          @OA\JsonContent(),
     *      ),
     *      @OA\Response(
     *          response=401,
     *          description="Unauthorized access",
     *          @OA\JsonContent(),
     *      ),
     * )
     */
    public function me()
    {
        $user = UsersResource::make(auth()->user());
        return self::assistApiResponse(['data'=> $user ],'get data successfully');
    }
    /** @OA\Post(
     *      path="/api/auth/logout",
     *      summary="logout",
     *      security={{"user":{}}},
     *      tags={"Auth"},
     *      @OA\Response(
     *          response=200,
     *          description="logged out",
     *          @OA\JsonContent(),
     *      ),
     *      @OA\Response(
     *          response=401,
     *          description="Unauthorized access",
     *          @OA\JsonContent(),
     *      ),
     *      @OA\Response(response="500", description="server error", @OA\JsonContent(),)
     * )
     */
    public function logout()
    {
        auth()->logout();
        return self::assistApiResponse([],'logout successfully');
    }
     /** @OA\Post(
     *     path="/api/auth/change-password",
     *     summary="update user's password",
     *     security={{"user":{}}},
     *     tags={"Auth"},
     *     @OA\RequestBody(
     *          required=true,
     *          @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(ref="#/components/schemas/changePassword")
     *         ),
     *     ),
     *       @OA\Response(response="200", description="Success", @OA\JsonContent(),),
     *       @OA\Response(response="401", description="unAuthorized", @OA\JsonContent(),),
     *       @OA\Response(response="404", description="not found", @OA\JsonContent(),),
     *       @OA\Response(response="422", description="not Success", @OA\JsonContent(),),
     *         @OA\Response(response="500", description="server error", @OA\JsonContent(),)
     * )
     **/
    public function changePassword(changePasswordRequest $request)
    {
        try{
            $this->authService->changePassword($request->validated());
            return self::assistApiResponse( [], 'password changed');
        }catch(Exception $e){
            return self::assistApiResponse( [],'failed to change password, please confirm the entered password',404);
        }
    }
    /** @OA\Post(
     *     path="/api/auth/update-info",
     *     summary="update user's info",
     *     security={{"user":{}}},
     *     tags={"Auth"},
     *     @OA\RequestBody(
     *          required=true,
     *          @OA\MediaType(
     *             mediaType="multipart/form-data",
     *             @OA\Schema(ref="#/components/schemas/UpdateInfo")
     *         ),
     *     ),
     *       @OA\Response(response="200", description="Success", @OA\JsonContent(),),
     *       @OA\Response(response="401", description="unAuthorized", @OA\JsonContent(),),
     *       @OA\Response(response="404", description="not found", @OA\JsonContent(),),
     *       @OA\Response(response="422", description="not Success", @OA\JsonContent(),),
     *       @OA\Response(response="500", description="server error", @OA\JsonContent(),)
     * )
     **/
    public function UpdateInfo(UpdateInfoUsersRequest $request)
    {
        try {
            $user = $this->authService->update( $request->validated());
            return self::assistApiResponse( ['data'=>UsersResource::make($user)],'data updated successfully');
        } catch (ModelNotFoundException $e) {
            return self::assistApiResponse( [],'User not found',404);
        } catch (\Exception $e) {
            return self::assistApiResponse( [],'Error with updating user',500);
        }
    }

        /** @OA\Post(
     *      path="/api/auth/refresh",
     *      summary="refresh",
     *      security={{"user":{}}},
     *      tags={"Auth"},
     *      @OA\Response(
     *          response=200,
     *          description="refreshed",
     *          @OA\JsonContent(),
     *
     *      ),
     *      @OA\Response(
     *          response=401,
     *          description="Unauthorized access",
     *          @OA\JsonContent(), ),
     *      @OA\Response(response="500", description="server error", @OA\JsonContent(),)
     * )
     */
    public function refresh(): JsonResponse
    {
        return $this->createNewToken(auth('api')->refresh());
    }

    private static function createNewToken(string $token)
    {
        $auth = JWTAuth::setToken($token);
        $user = $auth->toUser();
        if ($user->type == UserTypesEnums::ADMIN->value) {
            if ($user->status == UserStatusEnums::UN_ACTIVE->value) {
                return self::assistApiResponse( [],'you are unActive', 403);
            }
        }
        return self::assistApiResponse([
            'id'   => $user->id,
            'access_token' => $token,
            'token_type' => 'bearer',
            'expires_in' => $auth->factory()->getTTL() * 60
        ]);
    }
}
