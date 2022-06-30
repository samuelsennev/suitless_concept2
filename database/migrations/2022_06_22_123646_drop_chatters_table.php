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
        Schema::table('chatters', function (Blueprint $table) {
            $table->dropForeign('chatters_user_from_foreign');
            $table->dropForeign('chatters_user_to_foreign');
        });

        Schema::dropIfExists('chatters');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::create('chatters', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_from');
            $table->unsignedBigInteger('user_to');
            $table->integer('status');
            $table->timestamps();
            
            $table->foreign('user_from')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('user_to')->references('id')->on('users')->onDelete('cascade');
        });
    }
};
