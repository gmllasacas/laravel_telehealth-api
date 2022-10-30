<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DemoMediasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        if (!Schema::hasTable('demo_medias')) {
            Schema::create('demo_medias', function (Blueprint $table) {
                $table->id();
                $table->string('file_name')->nullable();
                $table->timestamps();
            });
        }

        $list = [
            'Blue Dropper.jpg', 'Bottle with Pills.jpg', 'Bottle with Red Cap.jpg',
            'Cosmetics.jpg', 'Cream Jar.jpg', 'Cream Jars.jpg', 'Curved Bottle.jpg',
            'Eye Dropper.jpg', 'Face Mask.jpg', 'Grey Tube.jpg', 'Hand Sanitizer.jpg',
            'Jars.jpg', 'Liquid Dropper.jpg', 'Medicine Bottle.jpg', 'Medicine Bottle Closed.jpg',
            'Medicine Bottle with Box.jpg', 'Minimal Dropper.jpg', 'Narrow Spray Bottle.jpg',
            'Paper Box.jpg', 'Pouch.jpg', 'Pouches.jpg', 'Pouch on Table.jpg', 'Pump Dispenser.jpg',
            'Sachet.jpg', 'Skincare Containers.jpg', 'Small Dropper.jpg', 'Spray Bottle.jpg',
            'Three Jars.jpg', 'Tube.jpg'
        ];

        foreach ($list as $item) {
            \App\Models\DemoMedia::create(['file_name' => $item]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('demo_medias');
    }
}
