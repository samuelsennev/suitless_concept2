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
        Schema::create('partnership_notifications', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_from');
            $table->unsignedBigInteger('user_to');
            $table->unsignedBigInteger('partnership_id');
            $table->string('content', 50);
            $table->integer('readed');
            $table->timestamps();

            $table->foreign('user_from')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('user_to')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('partnership_id')->references('id')->on('partnertships')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('partnership_notifications');
    }
};
