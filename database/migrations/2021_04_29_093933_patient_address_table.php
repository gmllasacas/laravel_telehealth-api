<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PatientAddressTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if(!Schema::hasTable('addresses')) {
            Schema::create('addresses', function (Blueprint $table) {
                $table->id();
                $table->uuid('user_id')->nullable();
                $table->string('primary_address')->nullable();
                $table->string('secondary_address')->nullable();
                $table->string('city')->nullable();
                $table->string('state')->nullable();
                $table->string('zip_code')->nullable();
                $table->string('country')->nullable()->default('US');
                $table->boolean('is_primary')->default(0);
                $table->string('type')->nullable();
                $table->timestamps();
            });
        }

        $patients = \App\Models\Patient::all();
        foreach ($patients as $patient) {
            $data = [
                'user_id' => $patient->id,
                'primary_address' => $patient->address1,
                'city' => $patient->city,
                'state' => $patient->state_code,
                'zip_code' => $patient->zip_code,
                'country' => 'US',
                'is_primary' => 1,
            ];

            \App\Models\Address::create($data);

            if ($patient->address2) {
                $data['primary_address'] = $patient->address2;
                $data['is_primary'] = 0;

                \App\Models\Address::create($data);
            }

            if ($patient->address3) {
                $data['primary_address'] = $patient->address3;
                $data['is_primary'] = 0;

                \App\Models\Address::create($data);
            }
        }

        if (Schema::hasColumn('patients', 'zip_code')) {
            Schema::table('patients', function($table) {
                $table->dropColumn('zip_code');
            });
        }

        if (Schema::hasColumn('patients', 'address1')) {
            Schema::table('patients', function($table) {
                $table->dropColumn('address1');
            });
        }

        if (Schema::hasColumn('patients', 'address2')) {
            Schema::table('patients', function($table) {
                $table->dropColumn('address2');
            });
        }

        if (Schema::hasColumn('patients', 'address3')) {
            Schema::table('patients', function($table) {
                $table->dropColumn('address3');
            });
        }

        if (Schema::hasColumn('patients', 'city')) {
            Schema::table('patients', function($table) {
                $table->dropColumn('city');
            });
        }

        if (Schema::hasColumn('patients', 'state_code')) {
            Schema::table('patients', function($table) {
                $table->dropColumn('state_code');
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
        Schema::dropIfExists('patient_addresses');

        if (!Schema::hasColumn('patients', 'zip_code')) {
            Schema::table('patients', function (Blueprint $table) {
                $table->string('zip_code')->nullable()
                    ->after('date_of_birth');
            });
        }

        if (!Schema::hasColumn('patients', 'address1')) {
            Schema::table('patients', function (Blueprint $table) {
                $table->string('address1')->nullable()
                    ->after('zip_code');
            });
        }

        if (!Schema::hasColumn('patients', 'address2')) {
            Schema::table('patients', function (Blueprint $table) {
                $table->string('address2')->nullable()
                    ->after('address1');
            });
        }

        if (!Schema::hasColumn('patients', 'address3')) {
            Schema::table('patients', function (Blueprint $table) {
                $table->string('address3')->nullable()
                    ->after('address2');
            });
        }

        if (!Schema::hasColumn('patients', 'city')) {
            Schema::table('patients', function (Blueprint $table) {
                $table->string('city')->nullable()
                    ->after('address3');
            });
        }

        if (!Schema::hasColumn('patients', 'state_code')) {
            Schema::table('patients', function (Blueprint $table) {
                $table->string('state_code')->nullable()
                    ->after('city');
            });
        }
    }
}
