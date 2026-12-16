<?php

namespace App\Http\Controllers\Api\App;

use App\Exceptions\ApiException;
use App\Models\ShopSlide;
use App\Portal\Auth\EditMyProfile;
use App\Portal\Resources\Orders\OrderResource;
use App\Portal\Widgets\OrderCards;
use App\Support\Cart;
use App\Support\ShopCatalog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Mobile app: the home screen (dashboard cards + banners), the Shop list with its filters, and one
 * product. Same products, prices and stock as the web Shop (App\Support\ShopCatalog).
 */
class ShopController extends AppController
{
    /** Dashboard cards (order value, quantity, orders, saved), sales enquiry contacts, cart badge. */
    public function home(): JsonResponse
    {
        $company = $this->company();
        $t = OrderCards::totals((int) $company->id);
        $enquiry = (array) config('site.sales_enquiry', []);

        return $this->ok([
            'cards' => [
                'order_value' => $t['value'], 'order_value_label' => self::money($t['value']),
                'order_quantity' => $t['qty'],
                'orders' => $t['orders'],
                'saved' => $t['saved'], 'saved_label' => self::money($t['saved']),
            ],
            'sales_enquiry' => [
                'phones' => array_map(fn (array $p) => ['label' => $p[0] ?? null, 'number' => $p[1] ?? null, 'whatsapp' => $p[2] ?? null], $enquiry['phones'] ?? []),
                'email' => $enquiry['email'] ?? null,
            ],
            'cart_count' => app(Cart::class)->count($company),
            'currency' => config('api.currency', 'AED'),
        ]);
    }

    /** The Shop banners (Admin → Customers → Shop slider): a picture per screen size and the text over it. */
    public function slider(): JsonResponse
    {
        $slides = ShopSlide::active()->map(fn (ShopSlide $s) => [
            'id' => (int) $s->id,
            'title' => $s->title,
            'images' => [
                'desktop' => $s->imageUrl('image_desktop'),
                'tablet' => $s->imageUrl('image_tablet') ?? $s->imageUrl('image_desktop'),
                'mobile' => $s->mobileUrl() ?? $s->imageUrl('image_desktop'),
            ],
            'text_html' => $s->hasText() ? (string) str((string) $s->content)->sanitizeHtml() : null,
            'text' => $s->hasText() ? $s->plainText() : null,
            'text_position' => implode('-', $s->positionParts()),
            'text_color' => $s->text_color === 'dark' ? 'dark' : 'light',
            'image_fit' => $s->image_fit === 'contain' ? 'contain' : 'cover',
            'background_color' => $s->bg_color,
        ])->values()->all();

        return $this->ok($slides, ['interval_seconds' => 5]);
    }

    /** Lists for the Shop's filter bar, the checkout's cities and the order cancel reasons. */
    public function filters(): JsonResponse
    {
        return $this->ok($this->catalog()->filters() + [
            'cities' => array_values(EditMyProfile::EMIRATES),
            'cancel_reasons' => OrderResource::CANCEL_REASONS,
        ]);
    }

    public function products(Request $request): JsonResponse
    {
        $in = $request->validate([
            'keyword' => ['nullable', 'string', 'max:100'],
            'brand' => ['nullable', 'string', 'max:200'],
            'year' => ['nullable', 'string', 'max:10'],
            'origin' => ['nullable', 'string', 'max:100'],
            'location' => ['nullable', 'string', 'max:20'],
            'offer' => ['nullable', 'in:with,without'],
            'sort' => ['nullable', 'string', 'regex:/^-?('.implode('|', array_keys(ShopCatalog::SORTS)).')$/'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:'.ShopCatalog::PER_PAGE_MAX],
        ]);
        $r = $this->catalog()->products($in);

        return $this->ok($r['items'], self::pageMeta($r['page'], $r['per_page'], $r['total']));
    }

    public function product(string $code): JsonResponse
    {
        $item = $this->catalog()->product($code);
        if ($item === null) {
            throw new ApiException('NOT_FOUND', 'This item is not available.', 404);
        }

        return $this->ok($item);
    }
}
