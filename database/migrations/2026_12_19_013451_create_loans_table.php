<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            // Keep historical records even if a returned book is deleted.
            $table->foreignId('book_id')->nullable()->constrained()->nullOnDelete();
            // Only one current loan per book; NULL for completed loans.
            $table->foreignId('active_book_id')->nullable()->unique()
                ->constrained('books')->restrictOnDelete();
            $table->string('book_title');
            $table->string('book_author');
            $table->string('borrower_name');
            $table->foreignId('borrowed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('returned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('borrowed_at');
            $table->date('due_date');
            $table->timestamp('returned_at')->nullable();
            $table->timestamps();
            $table->index(['returned_at', 'due_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
