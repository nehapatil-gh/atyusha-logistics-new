<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * The search title and description an admin saved under "Site & branding"
     * move to the new SEO section, keeping their text.
     */
    public function up(): void
    {
        foreach (['meta_title', 'meta_description'] as $field) {
            $this->moveKey('general.'.$field, 'seo.'.$field);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        foreach (['meta_title', 'meta_description'] as $field) {
            $this->moveKey('seo.'.$field, 'general.'.$field);
        }
    }

    private function moveKey(string $from, string $to): void
    {
        if (DB::table('site_contents')->where('key', $to)->doesntExist()) {
            DB::table('site_contents')->where('key', $from)->update(['key' => $to]);
        }
    }
};
