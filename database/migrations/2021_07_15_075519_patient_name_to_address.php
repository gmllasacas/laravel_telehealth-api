<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class PatientNameToAddress extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $addresses = \App\Models\Address::query()
            ->orWhereNull('first_name')
            ->orWhereNull('last_name')
            ->get();

        foreach ($addresses as $address) {
            if ($address->user) {
                $address->first_name = $address->user->first_name;
                $address->last_name = $address->user->last_name;
                $address->save();
            }
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {

    }
}
