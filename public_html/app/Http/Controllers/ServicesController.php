<?php

namespace App\Http\Controllers;

use App\Models\SiteContent;

class ServicesController extends Controller
{
    /**
     * The photo and layout of each service. Its text is edited in the admin panel.
     *
     * @var list<array{number: string, slug: string, image: string, alt: string, width: int, height: int, position: string}>
     */
    public const SERVICES = [
        [
            'number' => '01',
            'slug' => 'full-truck-load',
            'image' => 'images/photos/highway-freight.webp',
            'alt' => 'Freight trucks travelling on an open highway for full truck load transport.',
            'width' => 1920,
            'height' => 1280,
            'position' => '30% 50%',
        ],
        [
            'number' => '02',
            'slug' => 'part-truck-load',
            'image' => 'images/photos/loading-dock.webp',
            'alt' => 'Palletised goods being loaded at a warehouse loading dock for shared part truck load movement.',
            'width' => 1920,
            'height' => 1280,
            'position' => '55% 50%',
        ],
        [
            'number' => '03',
            'slug' => 'primary-transportation',
            'image' => 'images/photos/container-yard.webp',
            'alt' => 'Container trucks and shipping containers at a freight yard for primary transportation.',
            'width' => 1920,
            'height' => 1078,
            'position' => '62% 50%',
        ],
        [
            'number' => '04',
            'slug' => 'secondary-distribution',
            'image' => 'images/photos/warehouse-racks.webp',
            'alt' => 'Warehouse aisle with high racks of palletised stock ready for secondary distribution.',
            'width' => 1920,
            'height' => 1280,
            'position' => '50% 50%',
        ],
        [
            'number' => '05',
            'slug' => 'last-mile-delivery',
            'image' => 'images/atyusha-branded/atyusha-tata-ace-ev.webp',
            'alt' => 'ATYUSHA LOGISTICS LLP branded Tata Ace EV mini truck on a last-mile delivery run.',
            'width' => 1920,
            'height' => 1314,
            'position' => '42% 58%',
        ],
        [
            'number' => '06',
            'slug' => 'reverse-logistics',
            'image' => 'images/photos/returns-cartons.webp',
            'alt' => 'Stacked cartons being sorted for return movement in a reverse logistics operation.',
            'width' => 1920,
            'height' => 1280,
            'position' => '58% 55%',
        ],
    ];

    /**
     * Each service with its current text.
     *
     * @return list<array{number: string, slug: string, title: string, type: string, description: string, points: list<string>, vehicles: string, cta: string, image: string, alt: string, width: int, height: int, position: string}>
     */
    public static function services(): array
    {
        return array_map(function (array $service): array {
            $field = fn (string $name): string => SiteContent::text('services.service_'.(int) $service['number'].'_'.$name);

            return $service + [
                'title' => $field('title'),
                'type' => $field('tag'),
                'description' => $field('description'),
                'points' => [$field('point_1'), $field('point_2'), $field('point_3')],
                'vehicles' => $field('vehicles'),
                'cta' => $field('cta'),
            ];
        }, self::SERVICES);
    }
}
