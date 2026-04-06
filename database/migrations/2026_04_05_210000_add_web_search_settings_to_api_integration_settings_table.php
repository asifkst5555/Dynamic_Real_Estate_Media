<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (!Schema::hasTable('api_integration_settings')) {
            return;
        }

        Schema::table('api_integration_settings', function (Blueprint $table): void {
            if (!Schema::hasColumn('api_integration_settings', 'web_search_enabled')) {
                $table->boolean('web_search_enabled')->nullable()->after('gemini_model');
            }
            if (!Schema::hasColumn('api_integration_settings', 'web_search_provider')) {
                $table->string('web_search_provider')->nullable()->after('web_search_enabled');
            }
            if (!Schema::hasColumn('api_integration_settings', 'web_search_api_key')) {
                $table->string('web_search_api_key')->nullable()->after('web_search_provider');
            }
            if (!Schema::hasColumn('api_integration_settings', 'web_search_base_url')) {
                $table->string('web_search_base_url')->nullable()->after('web_search_api_key');
            }
            if (!Schema::hasColumn('api_integration_settings', 'web_search_max_results')) {
                $table->unsignedTinyInteger('web_search_max_results')->nullable()->after('web_search_base_url');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('api_integration_settings')) {
            return;
        }

        Schema::table('api_integration_settings', function (Blueprint $table): void {
            foreach (['web_search_enabled', 'web_search_provider', 'web_search_api_key', 'web_search_base_url', 'web_search_max_results'] as $column) {
                if (Schema::hasColumn('api_integration_settings', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};