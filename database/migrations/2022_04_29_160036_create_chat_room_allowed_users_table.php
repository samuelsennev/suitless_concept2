<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('chat_room_allowed_users', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('room_key');
            $table->unsignedBigInteger('user_host');
            $table->unsignedBigInteger('user_allowed')->nullable();
            $table->timestamps();

            $table->foreign('room_key')->references('key')->on('chat_rooms')->onDelete('cascade');
            $table->foreign('user_host')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('user_allowed')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('chat_room_allowed_users');
    }
};
