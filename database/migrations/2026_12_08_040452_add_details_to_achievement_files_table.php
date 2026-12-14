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
    Schema::table('achievement_files', function (Blueprint $table) {
        $table->foreignId('achievement_id')->constrained()->cascadeOnDelete();
        $table->string('file_name');
        $table->string('file_path');
        $table->string('file_type');
    });
}

public function down(): void
{
    Schema::table('achievement_files', function (Blueprint $table) {
        $table->dropConstrainedForeignId('achievement_id');
        $table->dropColumn(['file_name', 'file_path', 'file_type']);
    });
}
};
