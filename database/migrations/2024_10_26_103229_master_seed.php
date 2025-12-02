<?php

use App\Enums\UserStatusEnums;
use App\Enums\UserTypesEnums;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration {
    private array $usersSeedValue = [];

    public function __construct()
    {
        $this->usersSeedValue = [
            [
                "name" => "super_admin",
                "email" => "support@akwad.com",
                "created_at" => now()
            ]
        ];
    }

    public function up(): void
    {
        DB::transaction(function () {
            $userId = DB::table("users")->insertGetId($this->usersSeedValue[0]);

            $roles = [
                [
                    'can_add_user' => true,
                    'can_delete_user' => true,
                    "user_id" => $userId
                ]
            ];

            DB::table("roles")->insert($roles);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table("users")->whereIn(
            "email",
            array_map(
                function ($row) {
                    return $row["email"];
                },
                $this->usersSeedValue
            )
        )->delete();
    }
};
