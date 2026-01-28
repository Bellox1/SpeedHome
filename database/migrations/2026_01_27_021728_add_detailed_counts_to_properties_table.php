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
        Schema::table('properties', function (Blueprint $table) {
            $table->integer('bedroom_count')->default(1)->after('rooms');
            $table->integer('bathroom_count')->default(1)->after('bedroom_count');
            $table->integer('kitchen_count')->default(0)->after('bathroom_count');
            $table->integer('living_room_count')->default(0)->after('kitchen_count');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('properties', function (Blueprint $table) {
            $table->dropColumn(['bedroom_count', 'bathroom_count', 'kitchen_count', 'living_room_count']);
        });
    }
};
