<?php

namespace App\Feed;

/**
 * Where the customer Shop, cart and checkout read products and stock: the database tables
 * (DatabaseFeed) once they hold products, else the FTP-file snapshot (before the first copy).
 */
final class ShopFeed
{
    public static function repo(): FeedRepository
    {
        return DatabaseFeed::ready() ? app(DatabaseFeed::class) : app(FeedRepository::class);
    }
}
