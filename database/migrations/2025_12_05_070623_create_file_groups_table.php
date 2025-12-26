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
        Schema::create('file_groups', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // owner
            $table->string('name');
            $table->timestamps();
        });

        Schema::create('file_group_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('group_id');
            $table->unsignedBigInteger('file_id'); // maps to user_private_files.upf_id
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('file_group_items');
        Schema::dropIfExists('file_groups');
    }
};
