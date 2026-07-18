<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        //
         Schema::table('order_items', function (Blueprint $table) {

          

              // 1️⃣ Drop foreign key first
        $table->dropForeign(['user_id']);

        // 2️⃣ Then drop column
        $table->dropColumn('user_id');
        $table->dropColumn('count');
        $table->dropColumn('status');
        });
    }

    /**
     * Reverse the migrations.
     */

    public function down(): void
    {
        //
        Schema::table('order_items', function (Blueprint $table) {

        //    $table->foreignId('user_id')
        //       ->nullable()
        //       ->constrained()
        //       ->onDelete('cascade');

        // $table->integer('count')->default(1);
        // $table->tinyInteger('status')->default(0);

         $table->unsignedBigInteger('user_id')->nullable();
        $table->integer('count')->default(1);
        $table->tinyInteger('status')->default(0);

        // add FK ONLY if it existed before
        $table->foreign('user_id')
              ->references('id')
              ->on('users')
              ->onDelete('cascade');
        });
    }
};
