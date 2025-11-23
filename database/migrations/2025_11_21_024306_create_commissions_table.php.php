<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::create('commissions', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');         // who receives commission
            $table->unsignedBigInteger('source_order_id'); // from which order
            $table->integer('level');                      // 1, 2, 3
            $table->decimal('percentage', 5, 2);
            $table->decimal('amount', 15, 2);

            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('source_order_id')->references('id')->on('orders')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('commissions');
    }
};
