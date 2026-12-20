<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Create the services table and fill it with the six services the website
     * showed before, keeping any text an admin had already changed.
     */
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->string('tag')->nullable();
            $table->text('description');
            $table->json('points')->nullable();
            $table->string('vehicles')->nullable();
            $table->string('cta_label')->nullable();
            $table->string('link')->nullable();
            $table->string('image_path')->nullable();
            $table->string('image_alt')->nullable();
            $table->unsignedInteger('image_width')->nullable();
            $table->unsignedInteger('image_height')->nullable();
            $table->string('image_position', 30)->default('50% 50%');
            $table->string('seo_title')->nullable();
            $table->string('seo_description', 500)->nullable();
            $table->string('seo_keywords', 500)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_visible')->default(true);
            $table->timestamps();
        });

        $saved = Schema::hasTable('site_contents')
            ? DB::table('site_contents')->where('key', 'like', 'services.service%')->pluck('value', 'key')->all()
            : [];

        foreach ($this->originalServices() as $index => $service) {
            $number = $index + 1;
            $text = fn (string $field, string $default): string => filled($saved["services.service_{$number}_{$field}"] ?? null)
                ? $saved["services.service_{$number}_{$field}"]
                : $default;

            DB::table('services')->insert([
                'title' => $text('title', $service['title']),
                'slug' => $service['slug'],
                'tag' => $text('tag', $service['tag']),
                'description' => $text('description', $service['description']),
                'points' => json_encode(array_map(fn (int $point): string => $text('point_'.($point + 1), $service['points'][$point]), [0, 1, 2])),
                'vehicles' => $text('vehicles', $service['vehicles']),
                'cta_label' => $text('cta', $service['cta_label']),
                'image_path' => $service['image_path'],
                'image_alt' => $service['image_alt'],
                'image_width' => $service['image_width'],
                'image_height' => $service['image_height'],
                'image_position' => $service['image_position'],
                'sort_order' => $number,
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
        Schema::dropIfExists('services');
    }

    /**
     * The services as the website showed them before they became editable records.
     *
     * @return list<array{slug: string, title: string, tag: string, description: string, points: list<string>, vehicles: string, cta_label: string, image_path: string, image_alt: string, image_width: int, image_height: int, image_position: string}>
     */
    private function originalServices(): array
    {
        return [
            0 => [
                'slug' => 'full-truck-load',
                'title' => 'Full Truck Load (FTL)',
                'tag' => 'Dedicated vehicle',
                'description' => 'Full truck load transportation across India with a dedicated vehicle for your consignment, moving bulk industrial and commercial cargo point to point on a single schedule.',
                'points' => [
                    0 => 'One vehicle dedicated to your consignment',
                    1 => 'Point-to-point movement on a single schedule',
                    2 => 'Bulk industrial and commercial cargo',
                ],
                'vehicles' => '22 FT vehicles, container trucks',
                'cta_label' => 'Request an FTL quote',
                'image_path' => 'images/photos/highway-freight.webp',
                'image_alt' => 'Freight trucks travelling on an open highway for full truck load transport.',
                'image_width' => 1920,
                'image_height' => 1280,
                'image_position' => '30% 50%',
            ],
            1 => [
                'slug' => 'part-truck-load',
                'title' => 'Part Truck Load (PTL)',
                'tag' => 'Shared capacity',
                'description' => 'Part truck load services for smaller consignments, consolidated with compatible loads on shared routes so your goods move without waiting to fill a full truck.',
                'points' => [
                    0 => 'Pay for the space your consignment needs',
                    1 => 'Consolidated with compatible loads on shared routes',
                    2 => 'No waiting to fill a full truck',
                ],
                'vehicles' => 'Tata 407, Tata 709 / 909',
                'cta_label' => 'Request a PTL quote',
                'image_path' => 'images/photos/loading-dock.webp',
                'image_alt' => 'Palletised goods being loaded at a warehouse loading dock for shared part truck load movement.',
                'image_width' => 1920,
                'image_height' => 1280,
                'image_position' => '55% 50%',
            ],
            2 => [
                'slug' => 'primary-transportation',
                'title' => 'Primary Transportation',
                'tag' => 'Plant to warehouse',
                'description' => 'Primary freight transportation from manufacturing plants and suppliers to warehouses and depots, planned around your production schedules and route requirements.',
                'points' => [
                    0 => 'Plant and supplier to warehouse or depot',
                    1 => 'Planned around production schedules',
                    2 => 'Vehicles matched to route and cargo',
                ],
                'vehicles' => '22 FT vehicles, container trucks',
                'cta_label' => 'Plan primary movement',
                'image_path' => 'images/photos/container-yard.webp',
                'image_alt' => 'Container trucks and shipping containers at a freight yard for primary transportation.',
                'image_width' => 1920,
                'image_height' => 1078,
                'image_position' => '62% 50%',
            ],
            3 => [
                'slug' => 'secondary-distribution',
                'title' => 'Secondary Distribution',
                'tag' => 'Depot to market',
                'description' => 'Secondary distribution logistics that move goods from warehouses and depots onward to distributors, dealers and regional markets, coordinated with your team.',
                'points' => [
                    0 => 'Warehouse and depot to distributors and dealers',
                    1 => 'Regional market coverage across Maharashtra and India',
                    2 => 'Dispatch coordinated with your team',
                ],
                'vehicles' => 'Tata 407, Tata 709 / 909',
                'cta_label' => 'Plan distribution',
                'image_path' => 'images/photos/warehouse-racks.webp',
                'image_alt' => 'Warehouse aisle with high racks of palletised stock ready for secondary distribution.',
                'image_width' => 1920,
                'image_height' => 1280,
                'image_position' => '50% 50%',
            ],
            4 => [
                'slug' => 'last-mile-delivery',
                'title' => 'Last-Mile Delivery',
                'tag' => 'Final delivery',
                'description' => 'Last mile delivery services using light commercial vehicles such as the Tata Ace, taking goods to the business or customer address with POD captured at delivery.',
                'points' => [
                    0 => 'Light commercial vehicles such as the Tata Ace',
                    1 => 'Delivery to the business or customer address',
                    2 => 'POD captured at delivery',
                ],
                'vehicles' => 'Tata Ace',
                'cta_label' => 'Request last-mile delivery',
                'image_path' => 'images/atyusha-branded/atyusha-tata-ace-ev.webp',
                'image_alt' => 'ATYUSHA LOGISTICS LLP branded Tata Ace EV mini truck on a last-mile delivery run.',
                'image_width' => 1920,
                'image_height' => 1314,
                'image_position' => '42% 58%',
            ],
            5 => [
                'slug' => 'reverse-logistics',
                'title' => 'Reverse Logistics',
                'tag' => 'Returns and recovery',
                'description' => 'Reverse logistics services for returned goods, packaging and materials, collected from the market and moved back to your warehouse or plant.',
                'points' => [
                    0 => 'Returned goods, packaging and materials',
                    1 => 'Collected from the market',
                    2 => 'Moved back to your warehouse or plant',
                ],
                'vehicles' => 'Matched to the return volume',
                'cta_label' => 'Plan reverse logistics',
                'image_path' => 'images/photos/returns-cartons.webp',
                'image_alt' => 'Stacked cartons being sorted for return movement in a reverse logistics operation.',
                'image_width' => 1920,
                'image_height' => 1280,
                'image_position' => '58% 55%',
            ],
        ];
    }
};
