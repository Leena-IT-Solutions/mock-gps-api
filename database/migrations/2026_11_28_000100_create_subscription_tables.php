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
            $table->string('role')->default('user')->after('mobile');
            $table->string('subscription_status')->default('trial')->after('role'); // trial, active, expired
            $table->timestamp('trial_ends_at')->nullable()->after('subscription_status');
            $table->timestamp('subscription_ends_at')->nullable()->after('trial_ends_at');
            $table->string('device_id')->nullable()->index()->after('subscription_ends_at');
            $table->string('device_model')->nullable()->after('device_id');
            $table->string('android_version')->nullable()->after('device_model');
            $table->string('app_version')->nullable()->after('android_version');
            $table->boolean('is_mocking')->default(false)->after('app_version');
            $table->string('current_mock_mode')->nullable()->after('is_mocking');
            $table->decimal('last_mock_lat', 10, 7)->nullable()->after('current_mock_mode');
            $table->decimal('last_mock_lng', 10, 7)->nullable()->after('last_mock_lat');
            $table->timestamp('last_seen_at')->nullable()->after('last_mock_lng');
        });

        Schema::create('app_settings', function (Blueprint $table) {
            $table->id();
            $table->string('plan_name')->default('Monthly All-Access Plan');
            $table->decimal('monthly_price', 8, 2)->default(99.00);
            $table->integer('trial_days')->default(3);
            $table->integer('subscription_days')->default(30);
            $table->string('currency')->default('INR');
            $table->string('razorpay_key_id')->nullable();
            $table->string('razorpay_key_secret')->nullable();
            $table->timestamps();
        });

        Schema::create('subscriptions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('plan_name')->default('Monthly All-Access Plan');
            $table->string('type')->default('monthly'); // trial, monthly, admin_extension
            $table->decimal('amount', 8, 2)->default(99.00);
            $table->string('currency')->default('INR');
            $table->string('razorpay_order_id')->nullable()->index();
            $table->string('razorpay_payment_id')->nullable()->index();
            $table->string('razorpay_signature')->nullable();
            $table->string('status')->default('created'); // created, paid, failed
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('expires_at')->nullable();
            $table->timestamps();
        });

        Schema::create('mock_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('device_id')->nullable();
            $table->string('device_model')->nullable();
            $table->string('action')->default('start'); // start, heartbeat, stop
            $table->string('mode')->default('fixed'); // fixed, route, random
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('route_origin')->nullable();
            $table->string('route_destination')->nullable();
            $table->string('city_name')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mock_logs');
        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('app_settings');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'subscription_status',
                'trial_ends_at',
                'subscription_ends_at',
                'device_id',
                'device_model',
                'android_version',
                'app_version',
                'is_mocking',
                'current_mock_mode',
                'last_mock_lat',
                'last_mock_lng',
                'last_seen_at',
            ]);
        });
    }
};
