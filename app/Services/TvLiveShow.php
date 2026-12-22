<?php

namespace App\Services;

use DateTimeImmutable;
use DateTimeZone;

/**
 * TV Live show data — mirrors yougarden.com/tv-live (live product codes, prices and photos).
 *
 * @see https://www.yougarden.com/tv-live
 */
class TvLiveShow
{
    public const SHOW_DURATION_MINUTES = 120;

    public const YOUTUBE_CHANNEL_ID = 'UCLMujNspgKbXY3oAQ4qUvYg';

    public const YOUTUBE_CHANNEL_URL = 'https://www.youtube.com/channel/UCLMujNspgKbXY3oAQ4qUvYg';

    /** Latest show video featured on yougarden.com/tv-live */
    public const YOUTUBE_LATEST_VIDEO_ID = 'vrCMh2O_cg0';

    /**
     * Weekly slots: Thursday 14:00 and Sunday 11:00 (Europe/London).
     *
     * @var list<array{dow: int, hour: int, minute: int, label: string}>
     */
    private const SHOW_SLOTS = [
        ['dow' => 4, 'hour' => 14, 'minute' => 0, 'label' => 'Thursday 2pm'],
        ['dow' => 7, 'hour' => 11, 'minute' => 0, 'label' => 'Sunday 11am'],
    ];

    /**
     * The show's products on yougarden.com/tv-live on 22 December 2026, in the same order.
     * These are also registered in DemoCart::catalogue(), so each has a product page and adds to the basket as itself.
     *
     * @var list<array{sku: string, title: string, display_price: float, was: ?float, category: string, variant: string}>
     */
    private const LINEUP = [
        ['sku' => '100213', 'title' => 'Premium Professional Compost 110 Litre Bundle + Multi Purpose Handy Scoop', 'display_price' => 29.99, 'was' => 42.99, 'category' => 'care', 'variant' => '1 x 60L Bag, 1 x 50L Bag and 1 x Scoop'],
        ['sku' => '100149', 'title' => 'Strulch Mineralised Straw Garden Mulch 9kg x2', 'display_price' => 34.96, 'was' => 53.96, 'category' => 'care', 'variant' => '2 x 9kg Bags'],
        ['sku' => '100061', 'title' => 'Spruce Bark Mulch', 'display_price' => 22.99, 'was' => 29.99, 'category' => 'care', 'variant' => '1 x 70 Litre Bag'],
        ['sku' => '350063', 'title' => 'Complete Patio Potato Kit - With Green Grow Bags', 'display_price' => 24.95, 'was' => 38.95, 'category' => 'fruit', 'variant' => '18 x Tubers, 1 x 1kg Fertiliser, 3 x Grow Pods'],
        ['sku' => '540376', 'title' => 'Rose of the Year 2027 \'Art Deco\'', 'display_price' => 19.99, 'was' => null, 'category' => 'roses', 'variant' => '1 x Bare Root'],
        ['sku' => '540281', 'title' => 'Rose of the Year 2025 \'You\'re My Everything\'', 'display_price' => 19.99, 'was' => null, 'category' => 'roses', 'variant' => '1 x Bare Root'],
        ['sku' => '540301', 'title' => 'Rose of the Year 2026 \'Coral Gardens\'', 'display_price' => 19.99, 'was' => null, 'category' => 'roses', 'variant' => '1 x Bare Root'],
        ['sku' => '530011', 'title' => 'Garden Glamour Rose Collection', 'display_price' => 19.95, 'was' => 49.95, 'category' => 'roses', 'variant' => '5 x Bare Roots'],
        ['sku' => '530199', 'title' => 'Premium Patio Standard Roses Collection', 'display_price' => 29.96, 'was' => 79.96, 'category' => 'roses', 'variant' => '4 x Bare Roots'],
        ['sku' => '580004', 'title' => 'Hardy Peony Collection', 'display_price' => 19.99, 'was' => null, 'category' => 'perennials', 'variant' => '3 x Bare Roots'],
        ['sku' => '580023', 'title' => 'Agapanthus africanus \'Blue African Lily\'', 'display_price' => 12.99, 'was' => 14.99, 'category' => 'perennials', 'variant' => '5 x Bare Root'],
        ['sku' => '580039', 'title' => '\'Festival Mix\' Geranium & Potentilla', 'display_price' => 12.99, 'was' => 14.99, 'category' => 'perennials', 'variant' => '6 x Bare Roots'],
        ['sku' => '580050', 'title' => 'Lily of the Valley', 'display_price' => 12.99, 'was' => 14.99, 'category' => 'perennials', 'variant' => '10 x Pips'],
        ['sku' => '580059', 'title' => 'Papaver \'Patty\'s Plum\'', 'display_price' => 12.99, 'was' => 14.99, 'category' => 'perennials', 'variant' => '3 x Bare Root'],
        ['sku' => '580103', 'title' => 'Delphinium Mix', 'display_price' => 12.99, 'was' => 14.99, 'category' => 'perennials', 'variant' => '5 x Bare Roots'],
        ['sku' => '580067', 'title' => 'Red Hot Poker', 'display_price' => 9.99, 'was' => 12.99, 'category' => 'perennials', 'variant' => '5 x Bare Roots'],
        ['sku' => '500461', 'title' => 'The Ultimate Winter Hardy Shrub Collection', 'display_price' => 24.99, 'was' => 29.99, 'category' => 'trees', 'variant' => '10 x Bare Roots'],
        ['sku' => '300165', 'title' => 'Duo Fruit Tree - Peach \'Redhaven\' & Apricot \'Early Orange\'', 'display_price' => 24.99, 'was' => 34.99, 'category' => 'fruit', 'variant' => '1 x Bare Root'],
        ['sku' => '300063', 'title' => 'Duo Fruit Tree - Apple \'Bramley\' & \'Braeburn\'', 'display_price' => 24.99, 'was' => 34.99, 'category' => 'fruit', 'variant' => '1 x Bare Root'],
        ['sku' => '300065', 'title' => 'Duo Fruit Tree - Cherry \'Stella\' & \'Sunburst\'', 'display_price' => 24.99, 'was' => 34.99, 'category' => 'fruit', 'variant' => '1 x Bare Root'],
        ['sku' => '300064', 'title' => 'Duo Fruit Tree - Pear \'Conference\' & \'Concorde\'', 'display_price' => 24.99, 'was' => 34.99, 'category' => 'fruit', 'variant' => '1 x Bare Root'],
        ['sku' => '300066', 'title' => 'Duo Fruit Tree - Plum \'Victoria\' & \'Czar\'', 'display_price' => 24.99, 'was' => 34.99, 'category' => 'fruit', 'variant' => '1 x Bare Root'],
        ['sku' => '330062', 'title' => 'All Season Raspberry Collection', 'display_price' => 24.99, 'was' => 34.99, 'category' => 'fruit', 'variant' => '15 x Canes'],
        ['sku' => '300315', 'title' => 'Edible Pineapple Plant', 'display_price' => 22.99, 'was' => 24.99, 'category' => 'fruit', 'variant' => '1 x 12cm Pot'],
        ['sku' => '510198', 'title' => 'Tricolour Buddleia Butterfly Bush', 'display_price' => 17.99, 'was' => 19.99, 'category' => 'trees', 'variant' => '1 x 2L Pot'],
        ['sku' => '511631', 'title' => 'Golden Indian Bean Tree', 'display_price' => 24.99, 'was' => 29.99, 'category' => 'trees', 'variant' => '1 x 5 Litre Pot'],
        ['sku' => '680234', 'title' => 'Standard Bay Tree', 'display_price' => 39.99, 'was' => null, 'category' => 'trees', 'variant' => '1 x Standard Tree'],
        ['sku' => '510183', 'title' => 'Standard Photinia \'Carre Rouge\' Tree', 'display_price' => 39.99, 'was' => 44.99, 'category' => 'trees', 'variant' => '1 x 18cm Pot'],
        ['sku' => '500080', 'title' => 'Hibiscus \'Blue Chiffon\' Standard', 'display_price' => 39.99, 'was' => 44.99, 'category' => 'trees', 'variant' => '1 x 3 Litre Pot'],
        ['sku' => '510182', 'title' => 'Standard Holly Tree', 'display_price' => 34.99, 'was' => 39.99, 'category' => 'trees', 'variant' => '1 x 65-90cm Standard'],
        ['sku' => '510220', 'title' => 'Magnolia stellata Standard', 'display_price' => 34.99, 'was' => 39.99, 'category' => 'trees', 'variant' => '1 x 3 Litre Pot'],
        ['sku' => '120033', 'title' => 'Pair of Red Handled Bypass Secateurs', 'display_price' => 14.99, 'was' => 39.98, 'category' => 'care', 'variant' => '2 x Pairs'],
    ];

    /**
     * Products of an earlier show: no longer on the page, still in the shop.
     *
     * @var list<array{sku: string, title: string, display_price: float, category: string, variant: string}>
     */
    private const EARLIER = [
        ['sku' => '800362', 'title' => 'Christmas Cactus \'Quartet\'', 'display_price' => 14.99, 'category' => 'christmas', 'variant' => '1 x 13cm pot'],
        ['sku' => '510818', 'title' => 'Christmas Flowering Camellia \'Yuletide\'', 'display_price' => 29.99, 'category' => 'christmas', 'variant' => '1 x 2 litre pot'],
        ['sku' => '561464', 'title' => 'Hellebore \'Christmas Carol\'', 'display_price' => 14.99, 'category' => 'christmas', 'variant' => '1 x 1 litre pot'],
        ['sku' => '510182', 'title' => 'Standard Holly Tree', 'display_price' => 34.99, 'category' => 'christmas', 'variant' => '1 x 3 litre pot'],
        ['sku' => '170033', 'title' => 'Fresh Christmas Wreath', 'display_price' => 24.99, 'category' => 'christmas', 'variant' => '1 x 40cm wreath'],
        ['sku' => '170034', 'title' => 'Fresh Christmas Garland', 'display_price' => 29.99, 'category' => 'christmas', 'variant' => '1 x 1.8m garland'],
        ['sku' => '160984', 'title' => 'Victorian Lanterns Classic LED String Lights', 'display_price' => 34.99, 'category' => 'christmas', 'variant' => '1 x 10m string'],
        ['sku' => '120033', 'title' => 'Pair of Red Handled Bypass Secateurs', 'display_price' => 14.99, 'category' => 'care', 'variant' => '2 x secateurs'],
        ['sku' => '100213', 'title' => 'Premium Professional Compost 110 Litre Bundle + Multi Purpose Handy Scoop', 'display_price' => 29.99, 'category' => 'care', 'variant' => '2 x 55 litre bags + scoop'],
        ['sku' => '100149', 'title' => 'Strulch Mineralised Straw Garden Mulch 9kg x2', 'display_price' => 34.96, 'category' => 'care', 'variant' => '2 x 9kg bags'],
        ['sku' => '100061', 'title' => 'Spruce Bark Mulch', 'display_price' => 22.99, 'category' => 'care', 'variant' => '1 x 70 litre bag'],
        ['sku' => '540385', 'title' => 'Rose \'Iceberg\'', 'display_price' => 19.99, 'category' => 'shrubs', 'variant' => '1 x 3.5 litre pot'],
        ['sku' => '510563', 'title' => 'Sarcococca hookeriana \'Winter Gem\'', 'display_price' => 19.99, 'category' => 'shrubs', 'variant' => '1 x 2 litre pot'],
        ['sku' => '300165', 'title' => 'Duo Fruit Tree - Peach \'Redhaven\' & Apricot \'Early Orange\'', 'display_price' => 24.99, 'category' => 'fruit', 'variant' => '1 x 5 litre pot'],
        ['sku' => '300063', 'title' => 'Duo Fruit Tree - Apple \'Bramley\' & \'Braeburn\'', 'display_price' => 24.99, 'category' => 'fruit', 'variant' => '1 x 5 litre pot'],
        ['sku' => '300065', 'title' => 'Duo Fruit Tree - Cherry \'Stella\' & \'Sunburst\'', 'display_price' => 24.99, 'category' => 'fruit', 'variant' => '1 x 5 litre pot'],
        ['sku' => '300064', 'title' => 'Duo Fruit Tree - Pear \'Conference\' & \'Concorde\'', 'display_price' => 24.99, 'category' => 'fruit', 'variant' => '1 x 5 litre pot'],
        ['sku' => '300066', 'title' => 'Duo Fruit Tree - Plum \'Victoria\' & \'Czar\'', 'display_price' => 24.99, 'category' => 'fruit', 'variant' => '1 x 5 litre pot'],
        ['sku' => '510536', 'title' => 'Chimonanthus \'Wintersweet\'', 'display_price' => 14.99, 'category' => 'shrubs', 'variant' => '1 x 9cm pot'],
        ['sku' => '560292', 'title' => 'Geranium \'Rozanne\' - RHS Plant of the Centenary', 'display_price' => 12.99, 'category' => 'perennials', 'variant' => '1 x 9cm pot'],
        ['sku' => '560592', 'title' => 'Imperata \'Red Baron\' - Blood Grass', 'display_price' => 14.99, 'category' => 'perennials', 'variant' => '3 x 9cm pots'],
        ['sku' => '510604', 'title' => 'Loropetalum \'Black Pearl\' Chinese Witch Hazel', 'display_price' => 14.99, 'category' => 'shrubs', 'variant' => '1 x 9cm pot'],
        ['sku' => '510823', 'title' => 'Nandina \'Fire Power\'', 'display_price' => 14.99, 'category' => 'shrubs', 'variant' => '1 x 9cm pot'],
        ['sku' => '130791', 'title' => 'Aegean Planter Bowls - Powder Blue', 'display_price' => 19.98, 'category' => 'planters', 'variant' => '2 x bowls'],
        ['sku' => '130793', 'title' => 'Honey Pot Planters - Cream', 'display_price' => 14.98, 'category' => 'planters', 'variant' => '2 x planters'],
        ['sku' => '130797', 'title' => 'Honey Pot Planters - Speckled Grey', 'display_price' => 14.98, 'category' => 'planters', 'variant' => '2 x planters'],
        ['sku' => '130795', 'title' => 'Honey Pot Planters - Teal', 'display_price' => 14.98, 'category' => 'planters', 'variant' => '2 x planters'],
    ];

    /** @return array{heading: string, intro: string, perks: list<string>} */
    public static function pageCopy(): array
    {
        return [
            'heading' => 'Watch our Live Shows every Thursday from 2pm & Sunday from 11am',
            'intro' => 'Join our live and interactive shows every week from the Potting Shed at the YouGarden Nursery. We have special offers not available elsewhere and free gifts for live viewers. Hosted by friendly and familiar faces with all of the expert advice and guidance that you will need to make the most of your garden all year through.',
            'perks' => [
                'Show-only prices',
                'Free gifts for live viewers',
                'Expert advice from the Potting Shed',
            ],
        ];
    }

    public static function youtubeEmbedSrc(bool $isLive): string
    {
        if ($isLive) {
            return 'https://www.youtube.com/embed/live_stream?channel='.self::YOUTUBE_CHANNEL_ID.'&autoplay=1';
        }

        return 'https://www.youtube.com/embed/'.self::YOUTUBE_LATEST_VIDEO_ID.'?rel=0&modestbranding=1';
    }

    public static function youtubePosterUrl(): string
    {
        return 'https://i.ytimg.com/vi/'.self::YOUTUBE_LATEST_VIDEO_ID.'/sddefault.jpg';
    }

    /**
     * @return array{
     *     is_live: bool,
     *     status: string,
     *     label: string,
     *     slot_label: string,
     *     next_at: DateTimeImmutable,
     *     next_iso: string,
     *     show_day_label: string,
     *     countdown_seconds: int
     * }
     */
    public static function schedule(): array
    {
        $tz = new DateTimeZone('Europe/London');
        $now = new DateTimeImmutable('now', $tz);
        $current = self::currentOrNextShow($now, $tz);
        $start = $current['start'];
        $end = $current['end'];
        $isLive = $now >= $start && $now < $end;

        if ($isLive) {
            $label = 'Live now · '.$current['label'];
            $status = 'live';
            $countdownTarget = $end;
        } else {
            $label = 'Next show: '.$current['label'];
            $status = 'upcoming';
            $countdownTarget = $start;
        }

        return [
            'is_live' => $isLive,
            'status' => $status,
            'label' => $label,
            'slot_label' => $current['label'],
            'next_at' => $start,
            'next_iso' => $countdownTarget->format(DateTimeImmutable::ATOM),
            'show_day_label' => $start->format('l j F Y · g:ia'),
            'countdown_seconds' => max(0, $countdownTarget->getTimestamp() - $now->getTimestamp()),
        ];
    }

    /**
     * @return list<array{
     *     sku: string,
     *     line_id: string,
     *     name: string,
     *     variant: string,
     *     image: string,
     *     price: float,
     *     was_price: ?float,
     *     category: string,
     *     category_label: string
     * }>
     */
    public static function lineup(): array
    {
        $categories = self::categoryLabels();
        $items = [];

        foreach (self::LINEUP as $index => $row) {
            $price = (float) $row['display_price'];
            $items[] = [
                'sku' => $row['sku'],
                'line_id' => $row['sku'].'-'.$index,
                'name' => $row['title'],
                'variant' => $row['variant'],
                'image' => self::image($row['sku']),
                'price' => $price,
                'club_price' => round($price * 0.85, 2),
                'was_price' => $row['was'],
                'category' => $row['category'],
                'category_label' => $categories[$row['category']] ?? ucfirst($row['category']),
            ];
        }

        return $items;
    }

    public static function image(string $sku): string
    {
        return 'https://s3.amazonaws.com/YouGarden/Web/500x500/'.$sku.'.jpg';
    }

    /**
     * Basket entries for the show products (merged into DemoCart::catalogue()).
     *
     * @return array<string, array<string, mixed>>
     */
    public static function catalogueEntries(): array
    {
        $entries = [];
        foreach ([...self::LINEUP, ...self::EARLIER] as $row) {
            $price = (float) $row['display_price'];
            $entries[$row['sku']] = [
                'sku' => $row['sku'],
                'name' => $row['title'],
                'variant' => $row['variant'],
                'image' => self::image($row['sku']),
                'price' => $price,
                'was_price' => $row['was'] ?? null,
                'club_price' => round($price * 0.85, 2),
                'club_saving_per_unit' => round($price - round($price * 0.85, 2), 2),
            ];
        }

        return $entries;
    }

    /**
     * The next show on each weekly slot, soonest first (for the schedule list).
     *
     * @return list<array{label: string, day: string, time: string, date: string, iso: string, is_next: bool, is_live: bool}>
     */
    public static function upcoming(): array
    {
        $tz = new DateTimeZone('Europe/London');
        $now = new DateTimeImmutable('now', $tz);
        $rows = [];
        foreach (self::SHOW_SLOTS as $slot) {
            for ($week = 0; $week < 3; $week++) {
                $start = self::slotStart($now, $tz, $slot, $week);
                $end = $start->modify('+'.self::SHOW_DURATION_MINUTES.' minutes');
                if ($now < $end) {
                    $rows[] = [
                        'start' => $start,
                        'label' => $slot['label'],
                        'day' => $start->format('l'),
                        'time' => $start->format('ga'),
                        'date' => $start->format('j M'),
                        'iso' => $start->format(DateTimeImmutable::ATOM),
                        'is_live' => $now >= $start,
                        'is_next' => false,
                    ];
                    break;
                }
            }
        }
        usort($rows, static fn (array $a, array $b): int => $a['start'] <=> $b['start']);
        if ($rows) {
            $rows[0]['is_next'] = true;
        }

        return array_map(static function (array $r): array {
            unset($r['start']);

            return $r;
        }, $rows);
    }

    /** @return list<array{id: string, label: string}> */
    public static function filterCategories(): array
    {
        $used = [];
        foreach (self::lineup() as $item) {
            $used[$item['category']] = $item['category_label'];
        }

        $filters = [['id' => 'all', 'label' => 'All']];
        foreach ($used as $id => $label) {
            $filters[] = ['id' => $id, 'label' => $label];
        }

        return $filters;
    }

    /** @return array<string, string> */
    public static function categoryLabels(): array
    {
        return [
            'roses' => 'Roses',
            'perennials' => 'Perennials',
            'fruit' => 'Fruit and veg',
            'trees' => 'Trees and shrubs',
            'care' => 'Compost and tools',
        ];
    }

    /**
     * @return array{start: DateTimeImmutable, end: DateTimeImmutable, label: string}
     */
    private static function currentOrNextShow(DateTimeImmutable $now, DateTimeZone $tz): array
    {
        $candidates = [];

        foreach (self::SHOW_SLOTS as $slot) {
            for ($week = 0; $week < 3; $week++) {
                $start = self::slotStart($now, $tz, $slot, $week);
                $end = $start->modify('+'.self::SHOW_DURATION_MINUTES.' minutes');
                if ($now < $end) {
                    $candidates[] = [
                        'start' => $start,
                        'end' => $end,
                        'label' => $slot['label'],
                    ];
                }
            }
        }

        usort($candidates, static fn (array $a, array $b): int => $a['start'] <=> $b['start']);

        return $candidates[0];
    }

    /**
     * @param  array{dow: int, hour: int, minute: int, label: string}  $slot
     */
    private static function slotStart(DateTimeImmutable $now, DateTimeZone $tz, array $slot, int $weekOffset): DateTimeImmutable
    {
        $cursor = $now->setTime($slot['hour'], $slot['minute'], 0);
        $dow = (int) $cursor->format('N');
        $daysAhead = ($slot['dow'] - $dow + 7) % 7;
        $daysAhead += $weekOffset * 7;

        return $cursor->modify('+'.$daysAhead.' days');
    }
}
