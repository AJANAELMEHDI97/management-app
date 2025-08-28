<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('tasks', function (Blueprint $t) {
            $t->id();
            $t->foreignId('project_id')->constrained()->cascadeOnDelete();
            $t->string('title');
            $t->text('details')->nullable();
            $t->enum('status', ['todo','in_progress','done'])->default('todo');
            $t->enum('priority', ['low','medium','high'])->default('medium');
            $t->foreignId('assignee_id')->nullable()->constrained('users')->nullOnDelete();
            $t->date('due_date')->nullable();
            $t->timestamps();
        });
    }
    public function down(): void { Schema::dropIfExists('tasks'); }
};
