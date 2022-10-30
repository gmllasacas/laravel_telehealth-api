<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class TenantShippingMethod extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('tenant_shipping')) {
            Schema::create('tenant_shipping', function (Blueprint $table) {
                $table->uuid('tenant_id');
                $table->uuid('shipping_method_id');
                $table->primary(array('tenant_id', 'shipping_method_id'), 'tenant_shipping_key');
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
        Schema::dropIfExists('tenant_shipping');
    }
}
