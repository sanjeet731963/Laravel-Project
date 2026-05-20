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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('gender'); // Male, Female
            $table->integer('age');
            $table->string('standard'); // 1st, 2nd, etc.
            $table->foreignId('school_id')->constrained()->onDelete('cascade');
            $table->string('caste'); // General, OBC, SC/ST, etc.
            $table->string('dropout_status')->default('Active'); // Active, Dropped Out
            $table->string('reason')->nullable(); // Reason for dropping out
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
