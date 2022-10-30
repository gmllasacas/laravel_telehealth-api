<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AssignAssessments extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        $tmp = [
            '236b0779-8286-4041-937a-7d106a3a81be' => '1461',
            '439c60d6-8dd3-4e17-bbf4-eda26cfa617c' => '1676',
        ];

        foreach ($tmp as $id => $assmnt_id) {
            \App\Models\Product::query()
                ->where('id', $id)
                ->update(['genie_md_assessment_id' => $assmnt_id]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
