<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('online_payment_type')->nullable()->after('payment_method'); // razorpay
            $table->json('payment_details')->nullable()->after('online_payment_type'); // stores razorpay details
            $table->string('razorpay_order_id')->nullable()->after('payment_details');
            $table->string('razorpay_payment_id')->nullable()->after('razorpay_order_id');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['online_payment_type', 'payment_details', 'razorpay_order_id', 'razorpay_payment_id']);
        });
    }
};
