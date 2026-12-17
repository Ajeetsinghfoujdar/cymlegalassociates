<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('advocates', function (Blueprint $table) {
            if (! Schema::hasColumn('advocates', 'country')) {
                $table->string('country', 120)->default('India')->after('state');
            }
            if (! Schema::hasColumn('advocates', 'enrolment_year')) {
                $table->unsignedSmallInteger('enrolment_year')->nullable()->after('bar_council_enrollment_number');
            }
            if (! Schema::hasColumn('advocates', 'sub_practice_area')) {
                $table->string('sub_practice_area', 255)->nullable()->after('primary_practice_area');
            }
            if (! Schema::hasColumn('advocates', 'specialisation')) {
                $table->string('specialisation', 255)->nullable()->after('sub_practice_area');
            }
            if (! Schema::hasColumn('advocates', 'jurisdictions')) {
                $table->string('jurisdictions', 500)->nullable()->after('specialisation');
            }
            if (! Schema::hasColumn('advocates', 'firm_name')) {
                $table->string('firm_name', 255)->nullable()->after('languages_known');
            }
            if (! Schema::hasColumn('advocates', 'website_url')) {
                $table->string('website_url', 255)->nullable()->after('firm_name');
            }
            if (! Schema::hasColumn('advocates', 'linkedin_url')) {
                $table->string('linkedin_url', 255)->nullable()->after('website_url');
            }
            if (! Schema::hasColumn('advocates', 'confirmed_accurate')) {
                $table->boolean('confirmed_accurate')->default(false)->after('collaboration_types');
            }
            if (! Schema::hasColumn('advocates', 'confirmed_authorised')) {
                $table->boolean('confirmed_authorised')->default(false)->after('confirmed_accurate');
            }
            if (! Schema::hasColumn('advocates', 'agreed_terms')) {
                $table->boolean('agreed_terms')->default(false)->after('confirmed_authorised');
            }
        });
    }

    public function down(): void
    {
        Schema::table('advocates', function (Blueprint $table) {
            foreach ([
                'country', 'enrolment_year', 'sub_practice_area', 'specialisation',
                'jurisdictions', 'firm_name', 'website_url', 'linkedin_url',
                'confirmed_accurate', 'confirmed_authorised', 'agreed_terms',
            ] as $col) {
                if (Schema::hasColumn('advocates', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
