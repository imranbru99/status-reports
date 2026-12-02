<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('status_reports', function (Blueprint $table) {
            $table->id();
            $table->string('project');
            $table->date('week_of')->nullable();
            $table->text('done')->nullable();
            $table->text('next')->nullable();
            $table->text('blocked')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('status_reports');
    }
};
