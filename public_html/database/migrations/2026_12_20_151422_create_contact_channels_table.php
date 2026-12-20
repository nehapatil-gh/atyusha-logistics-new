<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the phone numbers and email addresses table, moving in the three
     * phone numbers and the email address the website showed before.
     */
    public function up(): void
    {
        Schema::create('contact_channels', function (Blueprint $table) {
            $table->id();
            $table->string('type', 10)->index();
            $table->string('label')->nullable();
            $table->string('value');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });

        $saved = Schema::hasTable('site_contents')
            ? DB::table('site_contents')->whereIn('key', ['contact.phone_1', 'contact.phone_2', 'contact.phone_3', 'contact.email'])->pluck('value', 'key')->all()
            : [];

        $channels = [
            ['phone', 'contact.phone_1', '+91 98503 52058'],
            ['phone', 'contact.phone_2', '+91 91723 89232'],
            ['phone', 'contact.phone_3', '+91 97024 74847'],
            ['email', 'contact.email', 'atyushalogistics@gmail.com'],
        ];

        foreach ($channels as $index => [$type, $key, $default]) {
            DB::table('contact_channels')->insert([
                'type' => $type,
                'value' => filled($saved[$key] ?? null) ? $saved[$key] : $default,
                'sort_order' => $type === 'phone' ? $index + 1 : 1,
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
        Schema::dropIfExists('contact_channels');
    }
};
