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
    Schema::table('achievements', function (Blueprint $table) {
        $table->foreignId('student_id')->constrained()->cascadeOnDelete();
        $table->foreignId('category_id')->constrained()->restrictOnDelete();
        $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
        $table->string('title');
        $table->text('description')->nullable();
        $table->enum('level', ['SCHOOL', 'CITY', 'PROVINCE', 'NATIONAL', 'INTERNATIONAL']);
        $table->date('achievement_date');
        $table->enum('status', ['PENDING', 'APPROVED', 'REJECTED'])->default('PENDING');
        $table->text('rejection_reason')->nullable();
    });
}

public function down(): void
{
    Schema::table('achievements', function (Blueprint $table) {
        $table->dropConstrainedForeignId('student_id');
        $table->dropConstrainedForeignId('category_id');
        $table->dropConstrainedForeignId('verified_by');
        $table->dropColumn([
            'title',
            'description',
            'level',
            'achievement_date',
            'status',
            'rejection_reason',
        ]);
    });
}
};
