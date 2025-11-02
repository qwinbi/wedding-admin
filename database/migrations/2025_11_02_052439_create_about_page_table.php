<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('about_page', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('nim');
            $table->text('description')->nullable();
            $table->string('photo_path')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('about_page');
    }
};