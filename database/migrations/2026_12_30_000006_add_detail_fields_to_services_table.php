<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table): void {
            $table->json('process_steps')->nullable()->after('features');
            $table->json('tech_stack')->nullable()->after('process_steps');
            $table->string('starting_scope', 120)->nullable()->after('tech_stack');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table): void {
            $table->dropColumn(['process_steps', 'tech_stack', 'starting_scope']);
        });
    }
};
