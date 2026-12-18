<?php

namespace App\Support;

/**
 * YouGarden's Feefo service score (all time), as shown by the Feefo widget on yougarden.com on 18 Dec 2026.
 * Update by hand here; on the live site the Feefo widget should fill it in.
 */
class FeefoScore
{
    public const RATING = 4.3;

    public const REVIEWS = 225006;

    /** Real service reviews left on 17 Dec 2026, word for word. */
    public const QUOTES = [
        ['stars' => 5, 'text' => 'Great prices, well packaged for fast delivery. Excellent quality items.', 'date' => '17 Dec 2026'],
        ['stars' => 5, 'text' => 'Quick delivery. Well packaged and protected within a breathable bag.', 'date' => '17 Dec 2026'],
    ];

    /** "225,000": rounded down to the nearest thousand, for short lines */
    public static function roundedReviews(): string
    {
        return number_format(intdiv(self::REVIEWS, 1000) * 1000);
    }
}
