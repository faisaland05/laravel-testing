<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
         Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->string('psuNumber',10)->nullable();
            $table->foreignId('interviewer_id')->nullable()->constrained('users')->nullOnDelete();

            $table->string('household_number',20)->nullable();
            $table->string('hhh_name')->nullable();
            $table->string('hhh_father_husband')->nullable();
            $table->string('hhh_mother')->nullable();
            $table->string('hhh_gender',10)->nullable();
            $table->string('hhh_age')->nullable();
            $table->string('hhh_occupation')->nullable();
            $table->string('hh_address')->nullable();
            $table->string('hh_phone')->nullable();
            $table->string('hh_members')->nullable();

            $table->string('hh_elderly_live')->nullable();
            $table->string('number_of_hh_elderly')->nullable();
            $table->json('hh_elderly_name')->nullable();
            $table->json('hh_elderly_age')->nullable();

            $table->text('comments')->nullable();
            $table->tinyInteger('is_active')->default(1)->unsigned();
            // hh_elderly_name,hh_elderly_age
            $table->timestamps();
        });

    }
    
    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
