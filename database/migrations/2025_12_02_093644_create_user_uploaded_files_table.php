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
        Schema::create('user_private_files', function (Blueprint $table) {

            $table->bigIncrements('upf_id');

            $table->integer('upf_object_id')->default(0);
            $table->unsignedBigInteger('upf_object_type_id')->default(1);

            $table->string('upf_path', 191);
            $table->string('upf_uploaded_as', 191)->nullable();

            $table->string('upf_dimension', 15)->nullable();
            $table->string('upf_option', 191)->nullable();

            $table->string('upf_type', 50)->nullable();
            $table->string('upf_mime_type', 191);

            $table->string('upf_relation_type', 40)->nullable();

            $table->string('upf_file_name', 191)->nullable();
            $table->string('upf_file_hash', 191)->nullable();
            $table->string('upf_size')->nullable();
            $table->unsignedBigInteger('upf_uploader_id');
            $table->foreign('upf_uploader_id')->on('users')->references('id')->onDelete('cascade');

            $table->timestamps();
            $table->softDeletes();

            $table->index('upf_object_type_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_private_files');
    }
};
