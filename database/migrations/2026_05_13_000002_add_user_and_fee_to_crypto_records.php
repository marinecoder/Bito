<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddUserAndFeeTocryptoRecords extends Migration
{
    public function up()
    {
        Schema::table('crypto_records', function (Blueprint $table) {
            $table->unsignedBigInteger('user_id')->nullable()->after('id');
            $table->decimal('fee_amount', 18, 8)->nullable()->after('quantity');
            $table->float('fee_percentage')->nullable()->after('fee_amount');
        });
    }

    public function down()
    {
        Schema::table('crypto_records', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'fee_amount', 'fee_percentage']);
        });
    }
}
