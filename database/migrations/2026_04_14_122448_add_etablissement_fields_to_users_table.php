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
        Schema::table('users', function (Blueprint $table) {
            $table->string('identifiant')->unique()->nullable()->after('id');
            $table->foreignId('etablissement_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('classe_id')->nullable()->constrained()->onDelete('set null');
            $table->foreignId('groupe_id')->nullable()->constrained()->onDelete('set null');
            $table->string('role')->default('student'); 
            $table->boolean('is_active')->default(false);
            $table->string('last_otp')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['identifiant', 'etablissement_id', 'classe_id', 'groupe_id', 'role', 'is_active', 'last_otp']);
        });
    }
};
