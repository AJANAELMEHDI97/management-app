<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // add actual_cost to tasks if missing
        if (! Schema::hasColumn('tasks', 'actual_cost')) {
            Schema::table('tasks', function (Blueprint $table) {
                $table->decimal('actual_cost', 12, 2)->default(0)->after('priority');
            });
        }

        // add user_id to attachments if missing
        if (! Schema::hasColumn('attachments', 'user_id')) {
            Schema::table('attachments', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()
                      ->after('task_id')
                      ->constrained()
                      ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('tasks', 'actual_cost')) {
            Schema::table('tasks', function (Blueprint $table) {
                $table->dropColumn('actual_cost');
            });
        }

        if (Schema::hasColumn('attachments', 'user_id')) {
            Schema::table('attachments', function (Blueprint $table) {
                $table->dropConstrainedForeignId('user_id');
            });
        }
    }
};
