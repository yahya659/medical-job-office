<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // جدول الوضايف
 public function up(): void
{
    Schema::create('medical_jobs', function (Blueprint $table) {
        $table->id(); // معرف الوظيفة
        $table->string('title'); // عنوان الوظيفة
        $table->string('medical_field'); // التخصص الطبي (طبيب، تمريض، صيدلة...)
        $table->string('city'); // المدينة
        $table->text('description'); // وصف الوظيفة
        $table->text('requirements')->nullable(); // متطلبات إضافية
        $table->boolean('is_active')->default(true); // هل الوظيفة نشطة
        $table->timestamps(); // created_at و updated_at
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('medical_jobs');
    }
};
