<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
		if(!Schema::hasTable('users')) {
			Schema::create('users', function (Blueprint $table) {
				$table->uuid('id')->primary();
				$table->string('first_name')->nullable();
				$table->string('last_name')->nullable();
				$table->string('email')->unique();
				$table->string('role');
				$table->string('password');
				$table->string('reset_password')->nullable();
				$table->dateTime('last_activity')->nullable();
				$table->timestamps();
			});
		}

		$charset = DB::getDriverName() === 'mysql' ? ' CHARACTER SET utf8 COLLATE utf8_unicode_ci' : '';

		if(!Schema::hasTable('oauth_clients')) {
			$sql = "CREATE TABLE oauth_clients (client_id VARCHAR(80) NOT NULL, client_secret VARCHAR(80) NOT NULL, redirect_uri VARCHAR(2000) NOT NULL, grant_types VARCHAR(80), scope VARCHAR(100), user_id VARCHAR(80), CONSTRAINT clients_client_id_pk PRIMARY KEY (client_id))" . $charset;
			DB::statement($sql);
		}
		if(!Schema::hasTable('oauth_access_tokens')) {
			$sql = "CREATE TABLE oauth_access_tokens (access_token VARCHAR(40) NOT NULL, client_id VARCHAR(80) NOT NULL, user_id VARCHAR(255), expires TIMESTAMP NOT NULL, scope VARCHAR(2000), CONSTRAINT access_token_pk PRIMARY KEY (access_token))" . $charset;
			DB::statement($sql);
		}
		if(!Schema::hasTable('oauth_authorization_codes')) {
			$sql = "CREATE TABLE oauth_authorization_codes (authorization_code VARCHAR(40) NOT NULL, client_id VARCHAR(80) NOT NULL, user_id VARCHAR(255), redirect_uri VARCHAR(2000), expires TIMESTAMP NOT NULL, scope VARCHAR(2000), CONSTRAINT auth_code_pk PRIMARY KEY (authorization_code))" . $charset;
			DB::statement($sql);
		}
		if(!Schema::hasTable('oauth_refresh_tokens')) {
			$sql = "CREATE TABLE oauth_refresh_tokens (refresh_token VARCHAR(40) NOT NULL, client_id VARCHAR(80) NOT NULL, user_id VARCHAR(255), expires TIMESTAMP NOT NULL, scope VARCHAR(2000), CONSTRAINT refresh_token_pk PRIMARY KEY (refresh_token))" . $charset;
			DB::statement($sql);
		}
		if(!Schema::hasTable('oauth_users')) {
			$sql = "CREATE TABLE oauth_users (username VARCHAR(255) NOT NULL, password VARCHAR(2000), first_name VARCHAR(255), last_name VARCHAR(255), CONSTRAINT username_pk PRIMARY KEY (username))" . $charset;
			DB::statement($sql);
		}
		if(!Schema::hasTable('oauth_scopes')) {
			$sql = "CREATE TABLE oauth_scopes (scope TEXT, is_default BOOLEAN)" . $charset;
			DB::statement($sql);
		}
		if(!Schema::hasTable('oauth_jwt')) {
			$sql = "CREATE TABLE oauth_jwt (client_id VARCHAR(80) NOT NULL, subject VARCHAR(80), public_key VARCHAR(2000), CONSTRAINT jwt_client_id_pk PRIMARY KEY (client_id))" . $charset;
			DB::statement($sql);
		}
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
		Schema::dropIfExists('users');

		if (Schema::hasTable('oauth_clients')) {
			Schema::drop('oauth_clients');
		}
		if (Schema::hasTable('oauth_access_tokens')) {
			Schema::drop('oauth_access_tokens');
		}
		if (Schema::hasTable('oauth_authorization_codes')) {
			Schema::drop('oauth_authorization_codes');
		}
		if (Schema::hasTable('oauth_refresh_tokens')) {
			Schema::drop('oauth_refresh_tokens');
		}
		if (Schema::hasTable('oauth_users')) {
			Schema::drop('oauth_users');
		}
		if (Schema::hasTable('oauth_scopes')) {
			Schema::drop('oauth_scopes');
		}
		if (Schema::hasTable('oauth_jwt')) {
			Schema::drop('oauth_jwt');
		}
    }
}
