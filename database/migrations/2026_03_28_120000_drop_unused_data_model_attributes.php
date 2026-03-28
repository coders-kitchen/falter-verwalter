<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('species', function (Blueprint $table) {
            $table->dropColumn([
                'color_description',
                'gender_differences',
                'pupal_duration_days',
                'red_list_status_de',
                'red_list_status_eu',
                'abundance_trend',
                'protection_status',
            ]);
        });

        Schema::table('plants', function (Blueprint $table) {
            $table->dropColumn([
                'family_genus',
                'threat_status',
            ]);
        });

        Schema::table('families', function (Blueprint $table) {
            $table->dropUnique('families_hierarchical_unique');
            $table->dropColumn([
                'subfamily',
                'genus',
                'tribe',
            ]);
        });

        Schema::table('generations', function (Blueprint $table) {
            $table->dropColumn([
                'host_plants',
                'nectar_plants',
                'larval_host_plants',
            ]);
        });

        Schema::table('species_plant', function (Blueprint $table) {
            $table->dropColumn([
                'adult_phagy_level',
                'larval_phagy_level',
            ]);
        });

        Schema::table('species_genus', function (Blueprint $table) {
            $table->dropColumn([
                'adult_phagy_level',
                'larval_phagy_level',
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('species', function (Blueprint $table) {
            $table->text('color_description')->nullable()->after('size_category');
            $table->text('gender_differences')->nullable()->after('special_features');
            $table->unsignedInteger('pupal_duration_days')->nullable()->after('larval_phagy_level');
            $table->string('red_list_status_de')->nullable()->after('pupal_duration_days');
            $table->string('red_list_status_eu')->nullable()->after('red_list_status_de');
            $table->string('abundance_trend')->nullable()->after('red_list_status_eu');
            $table->string('protection_status')->nullable()->after('abundance_trend');
        });

        Schema::table('plants', function (Blueprint $table) {
            $table->string('family_genus')->nullable()->after('scientific_name');
            $table->string('threat_status')->nullable()->after('is_invasive');
        });

        Schema::table('families', function (Blueprint $table) {
            $table->string('subfamily', 100)->nullable()->after('name');
            $table->string('genus', 100)->nullable()->after('subfamily');
            $table->string('tribe', 100)->nullable()->after('genus');
            $table->unique(['name', 'subfamily', 'genus', 'tribe', 'type'], 'families_hierarchical_unique');
        });

        Schema::table('generations', function (Blueprint $table) {
            $table->json('host_plants')->nullable()->after('flight_end_month');
            $table->json('nectar_plants')->nullable()->after('host_plants');
            $table->json('larval_host_plants')->nullable()->after('nectar_plants');
        });

        Schema::table('species_plant', function (Blueprint $table) {
            $table->enum('adult_phagy_level', ['unbekannt', 'monophag', 'oligophag', 'polyphag'])
                ->nullable()
                ->after('adult_preference');
            $table->enum('larval_phagy_level', ['unbekannt', 'monophag', 'oligophag', 'polyphag'])
                ->nullable()
                ->after('larval_preference');
        });

        Schema::table('species_genus', function (Blueprint $table) {
            $table->enum('adult_phagy_level', ['unbekannt', 'monophag', 'oligophag', 'polyphag'])
                ->nullable()
                ->after('adult_preference');
            $table->enum('larval_phagy_level', ['unbekannt', 'monophag', 'oligophag', 'polyphag'])
                ->nullable()
                ->after('larval_preference');
        });
    }
};
