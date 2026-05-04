<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('query_analyses', function (Blueprint $table) {
            $table->json('structured_analysis')
                ->nullable()
                ->after('ai_analysis');
        });
    }

    public function down(): void
    {
        Schema::table('query_analyses', function (Blueprint $table) {
            $table->dropColumn('structured_analysis');
        });
    }
};
