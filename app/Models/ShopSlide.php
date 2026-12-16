<?php

namespace App\Models;

use App\Models\Concerns\TracksActor;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

/**
 * One banner of the customer Shop's slider (Admin → Customers → Shop slider): an image per screen
 * size, the text over it (HTML from the admin's text editor) and where the text sits.
 * Images live in public/images/shop-slider (disk "shop_slider"); admin uploads go to its uploads/ folder.
 */
class ShopSlide extends Model
{
    use TracksActor;

    public const DISK = 'shop_slider';

    public const UPLOAD_DIRECTORY = 'uploads';

    /** Image column => [label, recommended size in px]. */
    public const IMAGES = [
        'image_desktop' => ['Desktop', '1960 × 427'],
        'image_tablet' => ['Tablet', '1024 × 320'],
        'image_mobile' => ['Mobile', '640 × 320'],
    ];

    /** Where the text sits on the banner (rows of the 3 × 3 picker in the admin). */
    public const POSITIONS = [
        'top-left' => 'Top left', 'top-center' => 'Top centre', 'top-right' => 'Top right',
        'middle-left' => 'Middle left', 'middle-center' => 'Centre', 'middle-right' => 'Middle right',
        'bottom-left' => 'Bottom left', 'bottom-center' => 'Bottom centre', 'bottom-right' => 'Bottom right',
    ];

    public const TEXT_COLORS = ['light' => 'White text', 'dark' => 'Black text'];

    public const FITS = [
        'cover' => 'Fill the banner (edges may be cut)',
        'contain' => 'Show the whole picture',
    ];

    protected $fillable = [
        'title', 'image_desktop', 'image_tablet', 'image_mobile', 'content', 'text_position',
        'text_color', 'image_fit', 'bg_color', 'sort_order', 'is_active',
    ];

    protected $casts = ['is_active' => 'boolean', 'sort_order' => 'integer'];

    protected $attributes = [
        'text_position' => 'middle-left', 'text_color' => 'light', 'image_fit' => 'cover', 'bg_color' => '#000000',
    ];

    /** @var Collection<int, self>|null the enabled slides, loaded once per request */
    private static ?Collection $active = null;

    protected static function booted(): void
    {
        // a new slide goes to the end of the slider
        static::creating(function (self $slide) {
            if (! $slide->sort_order) {
                $slide->sort_order = (int) static::query()->max('sort_order') + 1;
            }
        });

        static::saved(fn () => self::flush());

        // uploaded pictures that are no longer used are removed from the disk
        static::updated(function (self $slide) {
            foreach (array_keys(self::IMAGES) as $column) {
                if ($slide->wasChanged($column)) {
                    self::removeUnused($slide->getOriginal($column));
                }
            }
        });
        static::deleted(function (self $slide) {
            self::flush();
            foreach (array_keys(self::IMAGES) as $column) {
                self::removeUnused($slide->{$column});
            }
        });
    }

    /**
     * The enabled slides in play order, without the ones whose desktop image is missing.
     * Empty while the table does not exist yet (code uploaded before the database update).
     *
     * @return Collection<int, self>
     */
    public static function active(): Collection
    {
        return self::$active ??= Schema::hasTable('shop_slides')
            ? static::query()->where('is_active', true)->orderBy('sort_order')->orderBy('id')->get()
                ->filter(fn (self $slide) => self::fileExists($slide->image_desktop))->values()
            : new Collection;
    }

    /** Forget the loaded list (after the table changes). */
    public static function flush(): void
    {
        self::$active = null;
    }

    public static function fileExists(?string $file): bool
    {
        return filled($file) && Storage::disk(self::DISK)->exists($file);
    }

    /** Public address of the image in a column; null when not set or the file is missing. */
    public function imageUrl(string $column): ?string
    {
        $file = $this->{$column};

        return self::fileExists($file) ? asset('images/shop-slider/'.str_replace('\\', '/', $file)) : null;
    }

    /** Mobile picture: its own, else the tablet one (the desktop image is the last fallback, in the view). */
    public function mobileUrl(): ?string
    {
        return $this->imageUrl('image_mobile') ?? $this->imageUrl('image_tablet');
    }

    /** Is there text to show over the image? (an editor left empty saves "<p></p>") */
    public function hasText(): bool
    {
        return trim(strip_tags((string) $this->content)) !== '';
    }

    /** The text as plain words (admin list). */
    public function plainText(): string
    {
        return trim(preg_replace('/\s+/', ' ', html_entity_decode(strip_tags(str_replace('<', ' <', (string) $this->content)))));
    }

    /** @return array{0: string, 1: string} [vertical: top|middle|bottom, horizontal: left|center|right] */
    public function positionParts(): array
    {
        $position = array_key_exists((string) $this->text_position, self::POSITIONS) ? $this->text_position : 'middle-left';

        return explode('-', $position);
    }

    /** Deletes an admin upload that no slide uses any more (the pictures shipped with the site stay). */
    private static function removeUnused(?string $file): void
    {
        if (blank($file) || ! str_starts_with($file, self::UPLOAD_DIRECTORY.'/')) {
            return;
        }
        $used = static::query()->where(fn ($q) => $q->where('image_desktop', $file)
            ->orWhere('image_tablet', $file)->orWhere('image_mobile', $file))->exists();
        if (! $used) {
            Storage::disk(self::DISK)->delete($file);
        }
    }
}
