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
        // Carts table
        Schema::create('carts', function (Blueprint $table) {
            $table->bigIncrements('crt_id');
            $table->unsignedBigInteger('crt_usr_id');
            $table->string('crt_session_id', 128)->nullable();
            $table->text('crt_content')->nullable();
            $table->integer('crt_send_type')->default(0);
            $table->tinyInteger('crt_completed')->default(0);
            $table->integer('crt_items_count')->default(0);
            $table->timestamps();

            $table->foreign('crt_usr_id')->references('id')->on('users')->onDelete('cascade');
        });

        // Orders table
        Schema::create('orders', function (Blueprint $table) {
            $table->bigIncrements('ord_id');
            $table->string('ord_date', 10);
            $table->integer('ord_object_id')->default(0);
            $table->integer('ord_object_type_id')->default(0);
            $table->double('ord_total')->default(0);
            $table->enum('ord_status', ['pending','processing','completed','cancelled'])->default('pending');
            $table->string('ord_description', 2000)->nullable();
            $table->string('ord_tracking_number', 2500)->nullable();
            $table->unsignedBigInteger('ord_creator_id');
            $table->integer('ord_submit_type')->nullable();
            $table->text('ord_data')->nullable();
            $table->string('ord_cart_type', 191)->nullable();
            $table->unsignedBigInteger('ord_cart_id');
            $table->timestamps();

            $table->foreign('ord_creator_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('ord_cart_id')->references('crt_id')->on('carts')->onDelete('cascade');
        });

        // Payments table
        Schema::create('payments', function (Blueprint $table) {
            $table->bigIncrements('pay_id');
            $table->integer('pay_type_id')->default(0);
            $table->string('pay_date', 10);
            $table->double('pay_amount')->default(0);
            $table->integer('pay_status_id')->default(0);
            $table->string('pay_invoice_bank_id', 30)->nullable();
            $table->tinyInteger('pay_confirm')->default(0);
            $table->unsignedBigInteger('pay_creator_id')->default(0);
            $table->enum('pay_is_deleted', ['0','1'])->default('0');
            $table->integer('pay_fsp_id')->nullable();
            $table->unsignedBigInteger('pay_ord_id');
            $table->double('pay_discount_value')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('pay_creator_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('pay_ord_id')->references('ord_id')->on('orders')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('payments');
        Schema::dropIfExists('orders');
        Schema::dropIfExists('carts');
    }
};
