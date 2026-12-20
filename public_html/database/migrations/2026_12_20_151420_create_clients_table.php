<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the clients table with the partners the logo carousel showed before.
     */
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('logo_path')->nullable();
            $table->unsignedInteger('logo_width')->nullable();
            $table->unsignedInteger('logo_height')->nullable();
            $table->boolean('is_large')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });

        $clients = [
            ['Britannia Industries Ltd.', 'britannia.png', 1000, 333, false],
            ['ITC Ltd.', 'itc.webp', 97, 110, false],
            ['Whirlpool of India', 'whirlpool.svg', 1680, 560, false],
            ['LG Electronics', 'lg.svg', 225, 99, false],
            ['Minds Corp. Ltd.', null, null, null, false],
            ['Atharva Metal Pvt. Ltd.', 'atharva.webp', 250, 160, true],
            ['UNO Minda', 'uno-minda.webp', 349, 160, false],
            ['Vakratund Transport', 'vakratund-transport.webp', 166, 200, true],
            ['Morde', 'morde.webp', 547, 140, false],
        ];

        foreach ($clients as $index => [$name, $logo, $width, $height, $isLarge]) {
            DB::table('clients')->insert([
                'name' => $name,
                'logo_path' => $logo === null ? null : 'images/clients/'.$logo,
                'logo_width' => $width,
                'logo_height' => $height,
                'is_large' => $isLarge,
                'sort_order' => $index + 1,
                'is_visible' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('clients');
    }
};
