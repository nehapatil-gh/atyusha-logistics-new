<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the offices table, moving in the office address the website showed before.
     */
    public function up(): void
    {
        Schema::create('offices', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('address');
            $table->string('phone', 40)->nullable();
            $table->string('email')->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });

        $saved = Schema::hasTable('site_contents')
            ? DB::table('site_contents')->whereIn('key', ['contact.address', 'contact.office_heading'])->pluck('value', 'key')->all()
            : [];

        DB::table('offices')->insert([
            'name' => filled($saved['contact.office_heading'] ?? null) ? $saved['contact.office_heading'] : 'Office',
            'address' => filled($saved['contact.address'] ?? null) ? $saved['contact.address'] : 'Office No. 39, Mahaganapati Vyapar Sankul, Ranjangaon Ganpati, Pune, Maharashtra – 412209, India',
            'sort_order' => 1,
            'is_visible' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('offices');
    }
};
