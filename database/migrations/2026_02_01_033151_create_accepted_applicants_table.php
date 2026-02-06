<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('accepted_applicants', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('email');
            $table->string('job_title');
            $table->string('photo')->nullable(); // عمود الصورة
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('accepted_applicants');
    }
};
