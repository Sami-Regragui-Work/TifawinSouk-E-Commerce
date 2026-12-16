<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->timestamp('email_verified_at')->nullable();
            $table->rememberToken()->nullable();
        });

        // The admin form treats the image URL as optional, so the column must be too.
        Schema::table('products', function (Blueprint $table) {
            $table->string('image_url', 500)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['email_verified_at', 'remember_token']);
        });

        Schema::table('products', function (Blueprint $table) {
            $table->string('image_url', 500)->nullable(false)->change();
        });
    }
};
