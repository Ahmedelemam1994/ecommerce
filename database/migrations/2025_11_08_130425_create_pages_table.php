<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // عنوان الصفحة
            $table->string('type')->unique(); // 👈 مميز لكل نوع صفحة
            $table->text('content'); // محتوى الصفحة
            $table->boolean('status')->default(1); // مفعل / غير مفعل
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pages');
    }
};
