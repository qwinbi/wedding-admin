<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('location');
            $table->string('package_or_vendor');
            $table->date('event_date');
            $table->time('event_time');
            $table->integer('makeup_count');
            $table->text('attire_details');
            $table->text('accessories')->nullable();
            $table->timestamp('booking_date')->nullable();
            $table->string('transfer_proof_path')->nullable();
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('clients');
    }
};