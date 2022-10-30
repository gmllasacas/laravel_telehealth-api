<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class SiteStylesUpdates extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasColumn('site_styles', 'nav_link_hex')) {
            Schema::table('site_styles', function (Blueprint $table) {
                $table->string('nav_link_hex')->nullable()
                    ->after('id');
            });
        }

        if (!Schema::hasColumn('site_styles', 'nav_active_link_hex')) {
            Schema::table('site_styles', function (Blueprint $table) {
                $table->string('nav_active_link_hex')->nullable()
                    ->after('nav_link_hex');
            });
        }

        if (!Schema::hasColumn('site_styles', 'text_link_underline_hex')) {
            Schema::table('site_styles', function (Blueprint $table) {
                $table->string('text_link_underline_hex')->nullable()
                    ->after('text_link_hex');
            });
        }

        if (!Schema::hasColumn('site_styles', 'button_background_hex')) {
            Schema::table('site_styles', function (Blueprint $table) {
                $table->string('button_background_hex')->nullable()
                    ->after('text_link_underline_hex');
            });
        }

        if (!Schema::hasColumn('site_styles', 'icons_hex')) {
            Schema::table('site_styles', function (Blueprint $table) {
                $table->string('icons_hex')->nullable()
                    ->after('button_text_hex');
            });
        }

        if (Schema::hasColumn('site_styles', 'logo_url')) {
            Schema::table('site_styles', function($table) {
                $table->dropColumn('logo_url');
            });
        }

        if (Schema::hasColumn('site_styles', 'favico_url')) {
            Schema::table('site_styles', function($table) {
                $table->dropColumn('favico_url');
            });
        }

        if (Schema::hasColumn('site_styles', 'brand_hex')) {
            Schema::table('site_styles', function($table) {
                $table->dropColumn('brand_hex');
            });
        }

        if (Schema::hasColumn('site_styles', 'facebook_link')) {
            Schema::table('site_styles', function($table) {
                $table->dropColumn('facebook_link');
            });
        }

        if (Schema::hasColumn('site_styles', 'instagram_link')) {
            Schema::table('site_styles', function($table) {
                $table->dropColumn('instagram_link');
            });
        }

        if (Schema::hasColumn('site_styles', 'youtube_link')) {
            Schema::table('site_styles', function($table) {
                $table->dropColumn('youtube_link');
            });
        }

        if (Schema::hasColumn('site_styles', 'twitter_link')) {
            Schema::table('site_styles', function($table) {
                $table->dropColumn('twitter_link');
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
        if (Schema::hasColumn('site_styles', 'nav_link_hex')) {
            Schema::table('site_styles', function($table) {
                $table->dropColumn('nav_link_hex');
            });
        }

        if (Schema::hasColumn('site_styles', 'nav_active_link_hex')) {
            Schema::table('site_styles', function($table) {
                $table->dropColumn('nav_active_link_hex');
            });
        }

        if (Schema::hasColumn('site_styles', 'text_link_underline_hex')) {
            Schema::table('site_styles', function($table) {
                $table->dropColumn('text_link_underline_hex');
            });
        }

        if (Schema::hasColumn('site_styles', 'button_background_hex')) {
            Schema::table('site_styles', function($table) {
                $table->dropColumn('button_background_hex');
            });
        }

        if (Schema::hasColumn('site_styles', 'icons_hex')) {
            Schema::table('site_styles', function($table) {
                $table->dropColumn('icons_hex');
            });
        }
    }
}
