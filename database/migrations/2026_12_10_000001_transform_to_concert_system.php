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
        if (Schema::hasTable('wedding_settings') && !Schema::hasTable('concert_settings')) {
            Schema::rename('wedding_settings', 'concert_settings');
        } elseif (!Schema::hasTable('concert_settings')) {
            Schema::create('concert_settings', function (Blueprint $table) {
                $table->id();
                $table->string('key')->unique();
                $table->longText('value')->nullable();
                $table->timestamps();
            });
        }

        if (Schema::hasTable('guests')) {
            Schema::table('guests', function (Blueprint $table) {
                if (!Schema::hasColumn('guests', 'guest_category')) {
                    $table->string('guest_category')->nullable()->after('custom_greeting');
                }
                if (!Schema::hasColumn('guests', 'special_requests')) {
                    $table->text('special_requests')->nullable()->after('dietary_notes');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('concert_settings') && !Schema::hasTable('wedding_settings')) {
            Schema::rename('concert_settings', 'wedding_settings');
        }

        if (Schema::hasTable('guests')) {
            Schema::table('guests', function (Blueprint $table) {
                if (Schema::hasColumn('guests', 'guest_category')) {
                    $table->dropColumn('guest_category');
                }
                if (Schema::hasColumn('guests', 'special_requests')) {
                    $table->dropColumn('special_requests');
                }
            });
        }
    }
};
