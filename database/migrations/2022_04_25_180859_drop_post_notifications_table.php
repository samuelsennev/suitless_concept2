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
        Schema::table('post_notifications', function (Blueprint $table) {
            $table->dropForeign('post_notifications_post_id_foreign');
            $table->dropForeign('post_notifications_user_from_foreign');
            $table->dropForeign('post_notifications_user_to_foreign');
        });

        Schema::dropIfExists('post_notifications');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
};
