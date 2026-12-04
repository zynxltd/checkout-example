<?php

namespace App\Support;

/**
 * Star ratings for products on the demo landing pages and homepage, as shown on yougarden.com on 4 Dec 2026
 * (product page structured data / Feefo product summaries). Products with no reviews are left out, so no stars show.
 */
class ProductRatings
{
    /** @var array<string, array{0: float, 1: int}> path => [rating out of 5, review count] */
    private const BY_PATH = [
        '/item-p-120073/four-tier-greenhouse' => [4.5, 5],
        '/item-p-120121/four-tier-garden-shelf' => [2, 3],
        '/item-p-160890/amaryllis-snow-queen-complete-growing-kit' => [4, 10],
        '/item-p-160906/christmas-tree-stand' => [1, 1],
        '/item-p-170020/potted-norway-spruce-christmas-tree' => [3, 2],
        '/item-p-170068/snowflake-curtain-lights--warm-white' => [5, 1],
        '/item-p-300063/duo-fruit-tree--apple-bramley-and-braeburn' => [4, 57],
        '/item-p-300165/duo-fruit-tree--peach-redhaven-and-apricot-early-orange' => [4.5, 33],
        '/item-p-340027/avocado-tree-hass' => [5, 6],
        '/item-p-510818/christmas-flowering-camellia-yuletide' => [4.5, 13],
        '/item-p-511603/standard-holly-trees-with-premium-pinecone-planters' => [4.5, 132],
        '/item-p-530199/premium-patio-standard-roses-collection' => [4.5, 97],
        '/item-p-530211/the-best-ever-hybrid-tea-rose-bush-collection' => [5, 76],
        '/item-p-550372/winter-clematis-collection' => [4.5, 34],
        '/item-p-561309/hellebore-double-ellen-collection' => [5, 18],
        '/item-p-561379/perfect-poppy-papaver-collection' => [4, 20],
        '/item-p-580049/hosta-bare-root-collection' => [5, 68],
        '/item-p-580104/echinacea-breeders-mix' => [4, 15],
        '/item-p-580157/daylily-rainbow-collection' => [5, 24],
        '/item-p-580158/hosta-red-ninja' => [5, 7],
        '/item-p-600155/chionodoxa-lucilaea-glory-of-the-snow' => [5, 8],
        '/item-p-600552/allium-pink-jewel' => [5, 2],
        '/item-p-600567/iris-harmony' => [5, 9],
        '/item-p-600582/collared-daffodil-mix' => [5, 3],
        '/item-p-630029/miniature-daffodils' => [4.5, 17],
        '/item-p-630125/dwarf-gladiolus-nanus-lipstick-mix' => [5, 12],
        '/item-p-630126/complete-allium-collection' => [5, 21],
        '/item-p-630187/tulip-and-muscari-drop-in-bulb-kit' => [5, 4],
        '/item-p-780299/harkness-rose-parkinsons-resilience' => [3.5, 5],
        '/item-p-800362/christmas-cactus-quartet' => [4.5, 125],
        '/item-s-pa015/agapanthus-fireworks' => [4.4, 165],
        '/item-s-pa017/agapanthus-poppin-purple' => [4.7, 114],
        '/item-s-pa021/allium-purple-sensation' => [4.3, 192],
        '/item-s-pa068/cherry-stella-tree' => [5, 1],
        '/item-s-pa106/creeping-carpet-phlox-collection' => [4.5, 1411],
        '/item-s-pa122/colourful-dryopteris-jurassic-gold' => [4.1, 59],
        '/item-s-pa147/geranium-storm-cloud' => [3.9, 151],
        '/item-s-pa153/geranium-rozanne--rhs-plant-of-the-centenary' => [4.8, 5],
        '/item-s-pa185/imperata-red-baron--blood-grass' => [4.5, 39],
        '/item-s-pa229/ophiopogon-black-dragon-grass' => [5, 1],
        '/item-s-pa457/hosta-party-streamers' => [5, 6],
        '/item-s-pa561464/hellebore-christmas-carol' => [5, 2],
        '/item-s-pa571/geum-orange-pumpkin' => [4.9, 7],
        '/item-s-pa680020/sicilian-lemon-4-season-trees' => [4.9, 8],
    ];

    /** @return array{rating: float, reviews: int}|null */
    public static function forUrl(?string $url): ?array
    {
        $path = $url ? (string) parse_url($url, PHP_URL_PATH) : '';
        $r = self::BY_PATH[$path] ?? null;

        return $r ? ['rating' => (float) $r[0], 'reviews' => (int) $r[1]] : null;
    }
}
