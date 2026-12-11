<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->string('headline')->nullable()->after('excerpt');
            $table->text('challenge')->nullable()->after('headline');
            $table->text('approach')->nullable()->after('challenge');
            $table->string('quote')->nullable()->after('approach');
            $table->string('quote_author')->nullable()->after('quote');
        });
    }

    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->dropColumn(['headline', 'challenge', 'approach', 'quote', 'quote_author']);
        });
    }
};
