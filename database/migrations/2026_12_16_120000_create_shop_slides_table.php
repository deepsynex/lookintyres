<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Banner slides of the customer Shop (Admin → Customers → Shop slider): one image per screen size
 * (desktop, tablet, mobile; file names inside public/images/shop-slider), the text over the image
 * (HTML from the admin's text editor) and where that text sits. The slides that were written in the
 * view (shop-slider.blade.php) are loaded so the Shop looks the same after the update.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shop_slides', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150); // admin name of the slide; also the image's alt text
            $table->string('image_desktop');
            $table->string('image_tablet')->nullable(); // empty = the desktop image
            $table->string('image_mobile')->nullable(); // empty = the tablet image, else the desktop image
            $table->text('content')->nullable(); // HTML shown over the image
            $table->string('text_position', 20)->default('middle-left'); // top|middle|bottom - left|center|right
            $table->string('text_color', 10)->default('light'); // light = white text, dark = black text
            $table->string('image_fit', 10)->default('cover'); // cover = fill the banner, contain = whole picture
            $table->string('bg_color', 9)->default('#000000'); // behind the picture
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->bigInteger('created_by')->nullable();
            $table->bigInteger('updated_by')->nullable();
            $table->timestamps();
        });

        $slides = [
            ['Matrax Tyres', 'matrax.jpg', '#000000', 'light', 'MatraX Tyres – A European Brand', 'AT, MT, RT – ALL APPLICATIONS AVAILABLE', 'Trusted Brand by UAE Residents and Citizens.'],
            ['Dunlop', 'dunlop.jpg', '#F7DD00', 'dark', 'Dunlop Tires - Lowest Price', 'CHEAPEST PRICE IN UAE', 'Special Prices on All 4x4 & PCR OEM Sizes.'],
            ['Continental', 'continental.jpg', '#FBA42C', 'dark', 'Available Major OEM Sizes', 'CHEAPEST PRICE IN UAE', 'Performance You Trust, Journeys You Enjoy Continental Tyres.'],
            ['Unifier All-Terrain A/T F03', 'unifier.png', '#111111', 'light', null, null, null],
            ['Bridgestone', 'bridgestone.jpg', '#CB3234', 'light', 'Full Range with OEM Options', 'COMPETITIVE PRICES', 'Available in Multi Origin'],
            ['Kumho Tire', 'kumho.jpg', '#000000', 'light', 'Kumho Tyres', 'AVAILABLE IN FULL SEGMENTS', 'AT | MT | EV Tires'],
            ['Pirelli', 'pirelli.jpg', '#FEE102', 'dark', 'Pirelli Tyres', 'AVAILABLE IN A FULL LINEUP', 'Including EV OEM sizes, at unbeatable prices.'],
            ['Yokohama', 'yokohama.jpg', '#111111', 'light', 'OEM Sizes Available', 'COMPLETE YOKOHAMA RANGE', 'Including AT sizes- G015 & G018 at unbeatable prices.'],
            ['Unifier All-Terrain A/T F03', 'unifier.png', '#111111', 'light', null, null, null],
        ];

        $now = now();
        $rows = [];
        foreach ($slides as $i => [$title, $file, $bg, $color, $heading, $sub, $tagline]) {
            $rows[] = [
                'title' => $title,
                'image_desktop' => $file,
                'content' => $heading === null ? null
                    : '<h2>'.e($heading).'</h2><p>'.e($sub).'</p><p><mark>'.e($tagline).'</mark></p>',
                'text_position' => 'middle-left',
                'text_color' => $color,
                'image_fit' => $heading === null ? 'contain' : 'cover', // a banner with its text in the picture is shown whole
                'bg_color' => $bg,
                'sort_order' => $i + 1,
                'is_active' => true,
                'created_by' => -1,
                'updated_by' => -1,
                'created_at' => $now,
                'updated_at' => $now,
            ];
        }
        DB::table('shop_slides')->insert($rows);
    }

    public function down(): void
    {
        Schema::dropIfExists('shop_slides');
    }
};
