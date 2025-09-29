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
        Schema::create('table_reservations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable(); 
            $table->string('table_id');
            $table->string('name');
           $table->string('email');
           $table->string('mobile');
           $table->string('guest_type');
           $table->string('dining_location');
           $table->string('occasion');
           $table->integer('number_of_guests');
           $table->string('decoration_type')->nullable();
           $table->date('date_of_booking');
           $table->time('time');
           $table->text('instructions')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('table_reservations');
    }
};
