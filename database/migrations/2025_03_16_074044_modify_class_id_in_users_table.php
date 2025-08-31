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
        Schema::table('users', function (Blueprint $table) {
            // Modify the class_id column to be unsigned and nullable (if you want it to be nullable)
            $table->unsignedBigInteger('class_id')->nullable()->change();

            // Add the foreign key constraint to the class_id column
            $table->foreign('class_id')->references('id')->on('class_models')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop the foreign key constraint and revert class_id to a string if needed
            $table->dropForeign(['class_id']);
            $table->string('class_id')->change();  // Revert to the original type
        });
    }
};
