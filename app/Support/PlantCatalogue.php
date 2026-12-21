<?php

namespace App\Support;

use App\Cms\Categories;
use App\Cms\Products;
use App\Models\Plant;
use Illuminate\Support\Collection;

class PlantCatalogue
{
    // Reuse the shop's category membership, including manually assigned products.
    private const PATHS = [
        'perennial' => 'garden-plants/perennial-plants-and-flowers',
        'shrub' => 'trees-and-shrubs/garden-shrubs',
        'tree' => 'trees-and-shrubs/garden-trees',
        'climbing' => 'garden-plants/climbing-plants',
        'fruit_tree' => 'grow-your-own-fruit-and-veg/fruit-trees',
        'fruit_bush' => 'grow-your-own-fruit-and-veg',
        'citrus' => 'trees-and-shrubs/mediterranean-plants-for-uk-gardens',
        'bedding' => 'garden-plants/bedding-plants',
        'bulb' => 'garden-plants/garden-bulbs',
        'rose' => 'garden-plants/roses',
    ];

    /** @return Collection<int, Plant> */
    public static function all(): Collection
    {
        $membership = [];
        foreach (self::PATHS as $key => $path) {
            foreach (Categories::skus($path) as $sku) {
                $membership[$sku][] = $key;
            }
        }

        $plants = collect();
        foreach (Products::live() as $p) {
            if (!$p['planting_months'] && !$p['flowering_months'] && !$p['fruiting_months']) {
                continue;
            }
            $price = Products::cardPrice($p);
            $labels = array_column($p['features'], 'label');
            $plants->push(new Plant([
                'name' => $p['name'],
                'product' => $p,
                'shop_url' => Products::url($p),
                'categories' => $membership[$p['sku']] ?? [],
                'features' => array_keys(array_intersect(PlantFinderCatalog::features(), $labels)),
                'planting_times' => array_map('strtolower', $p['planting_months']),
                'flowering_times' => array_map('strtolower', $p['flowering_months']),
                'fruiting_times' => array_map('strtolower', $p['fruiting_months']),
                'price' => $price['price'],
            ]));
        }

        return $plants;
    }
}
