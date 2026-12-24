<?php

namespace App;

use DB;
use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $table = 'comments';

    protected $fillable = [
        'created_for',
        'parent_id',
        'by_user_id',
        'user_name',
        'user_email',
        'message',
        'link',
        'is_active',
        'stars',
        'created_at',
        'updated_at',
    ];

    protected $casts = [
        'parent_id' => 'integer',
        'by_user_id' => 'integer',
        'is_active' => 'integer',
        'stars' => 'integer',
    ];

    /**
     * Rebuild the public review summary for a product.
     *
     * Only active product comments that the storefront can display and that
     * have a valid 1..5 score are included. The product is addressed by link
     * because that is how comments are related in the shared database.
     *
     * @param string|null $link
     * @return void
     */
    public static function recalculateProductRating($link)
    {
        if ($link === null || $link === '') {
            return;
        }

        $summary = static::query()
            ->where('created_for', 'product')
            ->where('link', $link)
            ->where('is_active', 1)
            ->whereNotNull('user_name')
            ->where('user_name', '<>', '')
            ->whereNotNull('user_email')
            ->where('user_email', '<>', '')
            ->whereNotNull('message')
            ->where('message', '<>', '')
            ->whereBetween('stars', [1, 5])
            ->selectRaw('COUNT(*) as review_count, AVG(stars) as rating')
            ->first();

        $count = (int) ($summary->review_count ?? 0);
        $rating = $summary->rating === null ? 0 : round((float) $summary->rating, 1);

        DB::table('products')
            ->where('link', $link)
            ->update([
                'reviewCount' => $count,
                'rating' => $rating,
                'updated_at' => now(),
            ]);
    }
}
