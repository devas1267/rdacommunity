<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('commissions', function (Blueprint $table) {

            // Drop foreign keys first if they exist
            if (Schema::hasColumn('commissions', 'source_order_id')) {
                $table->dropForeign(['source_order_id']);
                $table->dropColumn('source_order_id');
            }

            if (Schema::hasColumn('commissions', 'percentage')) {
                $table->dropColumn('percentage');
            }

            if (Schema::hasColumn('commissions', 'amount')) {
                $table->dropColumn('amount');
            }

            $table->unsignedBigInteger('from_user_id')->after('user_id');
            $table->unsignedBigInteger('order_id')->after('from_user_id');
            $table->integer('points')->after('level');
        });
    }

    public function down(): void
    {
        Schema::table('commissions', function (Blueprint $table) {
            $table->dropColumn(['from_user_id','order_id','points']);

            $table->decimal('percentage', 5, 2);
            $table->decimal('amount', 15, 2);
            $table->unsignedBigInteger('source_order_id');
        });
    }
};
