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
        Schema::table('chat_notifications', function (Blueprint $table) {
            $table->unsignedBigInteger('room_key')->after('user_to');
            $table->foreign('room_key')->references('key')->on('chat_room')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('chat_notifications', function (Blueprint $table) {
            $table->dropColumn('room_key');
        });
    }
};
