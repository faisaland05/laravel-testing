<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('avatar')->nullable()->after('email');
            $table->string('phone')->nullable()->after('avatar');
            $table->string('nid')->nullable()->after('phone');
            $table->foreignId('supervisor_id')->nullable()->constrained('users')->nullOnDelete();

            $table->tinyInteger('role')->default(0)->unsigned();
            $table->tinyInteger('is_active')->default(1)->unsigned();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['supervisor_id']); // drop FK first
            $table->dropColumn([
                'avatar',
                'phone',
                'nid',
                'supervisor_id',
                'role',
                'is_active',
            ]);
        });
    }
};
