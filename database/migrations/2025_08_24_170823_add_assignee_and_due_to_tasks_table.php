<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::table('tasks', function (Blueprint $table) {
            if (!Schema::hasColumn('tasks','assignee_id')) {
                $table->foreignId('assignee_id')->nullable()->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('tasks','due_date')) {
                $table->date('due_date')->nullable();
            }
        });
    }
    public function down(): void {
        Schema::table('tasks', function (Blueprint $table) {
            if (Schema::hasColumn('tasks','assignee_id')) {
                $table->dropConstrainedForeignId('assignee_id');
            }
            if (Schema::hasColumn('tasks','due_date')) {
                $table->dropColumn('due_date');
            }
        });
    }
};
