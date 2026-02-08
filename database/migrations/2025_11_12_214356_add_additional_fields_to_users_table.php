<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('phone_number')->nullable()->after('email');
            $table->text('address')->nullable()->after('phone_number');
            $table->date('birth_date')->nullable()->after('address');
            $table->integer('birth_month')->nullable()->after('birth_date');
            $table->integer('birth_day')->nullable()->after('birth_month');
            $table->string('photo_url')->nullable()->after('birth_day');
            $table->enum('role', ['admin', 'user'])->default('user')->after('photo_url');
            $table->boolean('is_baptized')->default(false)->after('role');
            $table->boolean('is_church_member')->default(true)->after('is_baptized');
            $table->string('origin_church')->nullable()->after('is_church_member');
            $table->string('fcm_token')->nullable()->after('origin_church');
            $table->softDeletes()->after('updated_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'phone_number',
                'address',
                'birth_date',
                'birth_month',
                'birth_day',
                'photo_url',
                'role',
                'is_baptized',
                'is_church_member',
                'origin_church',
                'fcm_token',
            ]);
            $table->dropSoftDeletes();
        });
    }
};