<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('todos', function (Blueprint $table) {
            $table->string('status')->default('todo')->after('is_complete'); // todo | doing | done
            $table->date('due_date')->nullable()->after('status');
        });

        // Keep the new "status" column consistent with the legacy "is_complete" flag
        // for any rows that already exist in the table.
        DB::table('todos')->where('is_complete', true)->update(['status' => 'done']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('todos', function (Blueprint $table) {
            $table->dropColumn(['status', 'due_date']);
        });
    }
};
