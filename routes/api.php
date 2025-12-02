<?php

use App\Http\Controllers\AcceptanceChannelsController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CollegesController;
use App\Http\Controllers\CommandController;
use App\Http\Controllers\DepartmentsController;
use App\Http\Controllers\DiscussionCommitteesController;
use App\Http\Controllers\PreciseSpecialtiesController;
use App\Http\Controllers\ProgramsController;
use App\Http\Controllers\PublicSpecialtiesController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\UsersController;
use App\Services\PublicSpecialtiesService;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::group([
    'middleware' => 'api',
    'prefix' => 'auth',
], function ($router) {
    Route::post('login',    [AuthController::class, 'login']);
    Route::post('logout',   [AuthController::class, 'logout']);
    Route::post('refresh',  [AuthController::class, 'refresh']);
    Route::post('change-password',  [AuthController::class, 'changePassword']);
    Route::post('update-info',  [AuthController::class, 'UpdateInfo']);
    Route::get('me',       [AuthController::class, 'me']);
});


Route::group([
    'prefix' => 'user',
    'middleware'=>['expire']
], function () {
    Route::get('getAll',  [UsersController::class, 'getAll']);
    Route::post('store', [UsersController::class, 'store']);
    Route::post('change-password/{id}', [UsersController::class, 'changePassword']);
    Route::post('update-status/{id}', [UsersController::class, 'updateStatus']);
    Route::post('update/{id}',  [UsersController::class, 'update'])->middleware('role:can_update_user');
    Route::get('get/{id}',   [UsersController::class, 'get']);
    Route::group(['middleware' => ['role:can_make_trashed_action']], function () {
        Route::post('delete/{id}',  [UsersController::class, 'delete']);
        Route::post('destroy/{id}',  [UsersController::class, 'destroy']);
        Route::get('list-trashed', [UsersController::class, 'trashed']);
        Route::post('restore/{id}', [UsersController::class, 'restore']);
    });
});

Route::group(['prefix' => 'college'], function () {
    Route::get('getAll', [CollegesController::class, 'getAll']);
    Route::post('store', [CollegesController::class, 'store'])->middleware('role:can_add_college');
    Route::post('update/{id}', [CollegesController::class, 'update'])->middleware('role:can_update_college');
    Route::get('get/{id}', [CollegesController::class, 'get']);
    Route::get('getDepByCollage/{id}', [CollegesController::class, 'getDeptByCollage']);
    Route::post('delete/{id}', [CollegesController::class, 'delete'])->middleware('role:can_delete_college');
});


Route::group(['prefix' => 'department'], function () {
    Route::get('getAll', [DepartmentsController::class, 'getAll']);
    Route::post('store', [DepartmentsController::class, 'store'])->middleware('role:can_add_department');
    Route::post('update/{id}', [DepartmentsController::class, 'update'])->middleware('role:can_update_department');
    Route::get('get/{id}', [DepartmentsController::class, 'get']);
    Route::post('delete/{id}', [DepartmentsController::class, 'delete'])->middleware('role:can_delete_department');
});


Route::group(['prefix' => 'acceptance-channel'], function () {
    Route::get('getAll', [AcceptanceChannelsController::class, 'getAll']);
    Route::post('store', [AcceptanceChannelsController::class, 'store'])->middleware('role:can_add_acceptance_channel');
    Route::post('update/{id}', [AcceptanceChannelsController::class, 'update'])->middleware('role:can_update_acceptance_channel');
    Route::get('get/{id}', [AcceptanceChannelsController::class, 'get']);
    Route::post('delete/{id}', [AcceptanceChannelsController::class, 'delete'])->middleware('role:can_delete_acceptance_channel');
});


Route::group(['prefix' => 'public-specialty'], function () {
    Route::get('getAll', [PublicSpecialtiesController::class, 'getAll']);
    Route::post('store', [PublicSpecialtiesController::class, 'store'])->middleware('role:can_add_specialty');
    Route::post('update/{id}', [PublicSpecialtiesController::class, 'update'])->middleware('role:can_update_specialty');
    Route::get('get/{id}', [PublicSpecialtiesController::class, 'get']);
    Route::post('delete/{id}', [PublicSpecialtiesController::class, 'delete'])->middleware('role:can_delete_specialty');
});


Route::group(['prefix' => 'precise-specialty'], function () {
    Route::get('getAll', [PreciseSpecialtiesController::class, 'getAll']);
    Route::post('store', [PreciseSpecialtiesController::class, 'store'])->middleware('role:can_add_specialty');
    Route::post('update/{id}', [PreciseSpecialtiesController::class, 'update'])->middleware('role:can_update_specialty');
    Route::get('get/{id}', [PreciseSpecialtiesController::class, 'get']);
    Route::post('delete/{id}', [PreciseSpecialtiesController::class, 'delete'])->middleware('role:can_delete_specialty');
});


Route::group(['prefix' => 'discussion-committees'], function () {
    Route::get('getAll', [DiscussionCommitteesController::class, 'getAll']);
    Route::post('store', [DiscussionCommitteesController::class, 'store'])->middleware('role:can_add_commands');
    Route::post('update/{id}', [DiscussionCommitteesController::class, 'update'])->middleware('role:can_update_commands');
    Route::get('get/{id}', [DiscussionCommitteesController::class, 'get']);
    Route::post('delete/{id}', [DiscussionCommitteesController::class, 'delete'])->middleware('role:can_delete_commands');
});


Route::group(['prefix' => 'student'], function () {
    Route::get('getAll', [StudentController::class, 'getAll']);
    Route::post('store', [StudentController::class, 'store'])->middleware('role:can_add_student');
    Route::post('update/{id}', [StudentController::class, 'update'])->middleware('role:can_update_student');
    Route::get('get/{id}', [StudentController::class, 'get']);
    Route::group(['middleware' => ['role:can_make_trashed_action']], function () {
        Route::post('delete/{id}', [StudentController::class, 'delete']);
        Route::post('destroy/{id}', [StudentController::class, 'destroy']);
        Route::get('list-trashed', [StudentController::class, 'trashed']);
        Route::post('restore/{id}', [StudentController::class, 'restore']);
    });
});

Route::group(['prefix' => 'command'], function () {
    Route::get('getAll', [CommandController::class, 'getAll']);
    Route::get('filter-command', [CommandController::class, 'filterCommand']);
    Route::post('store', [CommandController::class, 'store'])->middleware('role:can_add_commands');
    Route::post('check-student', [CommandController::class, 'checkStudent'])->middleware('role:can_add_commands');
    Route::post('update/{id}', [CommandController::class, 'update'])->middleware('role:can_update_commands');
    Route::post('update-file/{id}', [CommandController::class, 'updateFile'])->middleware('role:can_update_commands');
    Route::get('get/{id}', [CommandController::class, 'get']);
    Route::group(['middleware' => ['role:can_make_trashed_action']], function () {
        Route::post('delete/{id}', [CommandController::class, 'delete']);
        Route::post('destroy/{id}', [CommandController::class, 'destroy']);
        Route::get('list-trashed', [CommandController::class, 'trashed']);
        Route::post('restore/{id}', [CommandController::class, 'restore']);
    });
});


Route::get('program/enums', [ProgramsController::class, 'getProgramEnums']);
// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });
