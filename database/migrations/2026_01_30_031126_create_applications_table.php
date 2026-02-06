<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // جدول المتقدمين
   public function up(): void
{
    Schema::create('applications', function (Blueprint $table) {
        $table->id();
        $table->foreignId('job_id')->constrained('medical_jobs')->cascadeOnDelete(); // رابط للوظيفة
        $table->string('full_name'); // الاسم الكامل
        $table->string('email'); // البريد الإلكتروني
        $table->string('phone'); // رقم الهاتف
        $table->string('medical_field'); // التخصص الطبي
        $table->integer('experience_years')->nullable(); // سنوات الخبرة
        $table->string('cv'); // رابط/اسم ملف الـ CV
        $table->string('license')->nullable(); // شهادة مزاولة المهنة (اختياري)
        $table->enum('status', ['new','reviewed','accepted','rejected'])->default('new'); // حالة الطلب
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
