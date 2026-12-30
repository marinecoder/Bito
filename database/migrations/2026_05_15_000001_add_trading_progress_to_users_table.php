<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddTradingProgressToUsersTable extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'trading_progress_enabled')) {
                $table->boolean('trading_progress_enabled')->default(false);
            }
            if (!Schema::hasColumn('users', 'trading_progress_score')) {
                $table->integer('trading_progress_score')->default(0);
            }
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['trading_progress_enabled', 'trading_progress_score']);
        });
    }
}
