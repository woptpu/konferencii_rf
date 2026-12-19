<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reviews', function (Blueprint $table) {
            $table->foreignId('booking_id')->nullable()->unique()
                ->constrained('bookings')->cascadeOnDelete();
            $table->text('text')->nullable();
        });

        DB::table('reviews')->whereNotNull('comment')->update(['text' => DB::raw('comment')]);
    }

    public function down(): void
    {
        DB::table('reviews')->whereNotNull('booking_id')->update(['comment' => DB::raw('text')]);
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropForeign(['booking_id']);
            $table->dropUnique(['booking_id']);
        });
        Schema::table('reviews', function (Blueprint $table) {
            $table->dropColumn(['booking_id', 'text']);
        });
    }
};
