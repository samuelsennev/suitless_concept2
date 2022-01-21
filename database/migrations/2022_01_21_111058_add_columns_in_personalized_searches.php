<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnsInPersonalizedSearches extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('personalized_searches', function (Blueprint $table) {
            $table->dropColumn('content');

            $table->string('occupation_area', 255)->after('user_from');
            $table->string('experience', 255)->after('occupation_area');
            $table->string('graduation', 255)->after('experience');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('personalized_searches', function (Blueprint $table) {
            $table->dropColumn('occupation_area');
            $table->dropColumn('experience');
            $table->dropColumn('graduation');
        });
    }
}
