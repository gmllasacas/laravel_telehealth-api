<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DrugsRebuild extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('drugs', 'medication_type')) {
            Schema::table('drugs', function (Blueprint $table) {
                $table->string('medication_type')->nullable()
                    ->after('type');
            });
        }

        if (Schema::hasColumn('drugs', 'pack_size')) {
            Schema::table('drugs', function (Blueprint $table) {
                $table->string('pack_size')
                    ->nullable()
                    ->change();
            });
        }

        if (Schema::hasColumn('drugs', 'tenant_id')) {
            Schema::table('drugs', function($table) {
                $table->dropColumn('tenant_id');
            });
        }

        if (Schema::hasColumn('drugs', 'linked_site_id')) {
            Schema::table('drugs', function($table) {
                $table->dropColumn('linked_site_id');
            });
        }

        if (Schema::hasColumn('drugs', 'linked_to_site')) {
            Schema::table('drugs', function($table) {
                $table->dropColumn('linked_to_site');
            });
        }

        if (Schema::hasColumn('drugs', 'pack_size_s')) {
            Schema::table('drugs', function($table) {
                $table->dropColumn('pack_size_s');
            });
        }

        if (Schema::hasColumn('drugs', 'price')) {
            Schema::table('drugs', function($table) {
                $table->dropColumn('price');
            });
        }

        if (Schema::hasColumn('drugs', 'prescriber_information')) {
            Schema::table('drugs', function($table) {
                $table->dropColumn('prescriber_information');
            });
        }

        if (Schema::hasColumn('drugs', 'terms_and_conditions')) {
            Schema::table('drugs', function($table) {
                $table->dropColumn('terms_and_conditions');
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        if (Schema::hasColumn('drugs', 'medication_type')) {
            Schema::table('drugs', function($table) {
                $table->dropColumn('medication_type');
            });
        }

        if (Schema::hasColumn('drugs', 'pack_size')) {
            Schema::table('drugs', function (Blueprint $table) {
                $table->integer('pack_size')
                    ->nullable()
                    ->change();
            });
        }

        if (!Schema::hasColumn('drugs', 'tenant_id')) {
            Schema::table('drugs', function (Blueprint $table) {
                $table->uuid('tenant_id')->nullable()
                    ->after('id');
            });
        }

        if (!Schema::hasColumn('drugs', 'linked_site_id')) {
            Schema::table('drugs', function (Blueprint $table) {
                $table->uuid('linked_site_id')->nullable()
                    ->after('tenant_id');
            });
        }

        if (!Schema::hasColumn('drugs', 'linked_to_site')) {
            Schema::table('drugs', function (Blueprint $table) {
                $table->uuid('linked_to_site')->nullable()
                    ->after('linked_site_id');
            });
        }

        if (!Schema::hasColumn('drugs', 'pack_size_s')) {
            Schema::table('drugs', function (Blueprint $table) {
                $table->string('pack_size_s')->nullable()
                    ->after('pack_size');
            });
        }

        if (!Schema::hasColumn('drugs', 'price')) {
            Schema::table('drugs', function (Blueprint $table) {
                $table->decimal('price')->nullable()
                    ->after('pack_size_s');
            });
        }

        if (!Schema::hasColumn('drugs', 'prescriber_information')) {
            Schema::table('drugs', function (Blueprint $table) {
                $table->text('prescriber_information')->nullable()
                    ->after('route');
            });
        }

        if (!Schema::hasColumn('drugs', 'terms_and_conditions')) {
            Schema::table('drugs', function (Blueprint $table) {
                $table->text('terms_and_conditions')->nullable()
                    ->after('type');
            });
        }
    }
}
