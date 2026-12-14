<?php

/*
| Admin dashboard: every block of numbers shows only for the admin users with its section ticked
| (System → Admin users → Edit); the Super Admin sees them all.
*/

use App\Models\Company;
use App\Models\Enquiry;
use App\Models\Order;
use App\Models\User;
use App\Support\AdminAccess;
use Filament\Facades\Filament;

beforeEach(function () {
    seedApp();
    Filament::setCurrentPanel(Filament::getPanel('admin'));
});

/** An admin user with only these sections ticked. */
function adminWith(string ...$sections): User
{
    $u = User::query()->create(['name' => 'Desk '.implode('-', $sections), 'email' => uniqid('desk').'@klever.ae', 'password' => 'Password1!xY', 'is_active' => true]);
    $u->syncRoles(['staff']);
    AdminAccess::ensurePermissions();
    $u->syncPermissions(array_map([AdminAccess::class, 'permission'], $sections));

    return $u->refresh();
}

/** One heading / stat label per dashboard block. */
const BLOCKS = [
    'orders' => 'Order value this month',
    'stock_reservations' => 'Held in carts',
    'companies' => 'Waiting for approval',
    'enquiries' => 'Not answered yet',
    'feed_products' => 'in stock',
    'feed_builds' => 'Scheduler last ran',
    'api_logs' => 'Blocked IP attempts',
    'activity_log' => 'Changes today',
];

/** Blocks commented out of the dashboard for now (Dashboard::getWidgets, AdminPanelProvider): nobody sees them. */
const HIDDEN_BLOCKS = ['stock_reservations', 'feed_builds'];

it('shows the Super Admin every block that is switched on', function () {
    $page = $this->actingAs(superAdmin())->get('/admin')->assertOk();
    foreach (array_diff_key(BLOCKS, array_flip(HIDDEN_BLOCKS)) as $text) {
        $page->assertSee($text);
    }
    foreach (HIDDEN_BLOCKS as $section) {
        $page->assertDontSee(BLOCKS[$section]);
    }
    $page->assertDontSee('Database size')->assertSee('Brands')->assertSee('Locations')->assertDontSee('Nothing to show here yet');
});

it('shows an admin user only the blocks of the sections ticked for them', function () {
    Order::query()->create(['order_number' => 'ORD-2026-90001', 'customer_id' => companyWithKey()[0]->id, 'order_status' => 'pending', 'payment_status' => 'unpaid', 'order_date' => now(), 'grand_total' => 525]);
    Enquiry::query()->create(['name' => 'A', 'email' => 'a@a.test', 'enquiry_for' => 'Contact Us', 'message' => 'hi', 'status' => 0, 'form_type' => 'contact_us']);

    $page = $this->actingAs(adminWith('orders', 'enquiries'))->get('/admin')->assertOk()
        ->assertSee('Order value this month')->assertSee('AED 525.00')->assertSee('Not answered yet');
    foreach (array_diff_key(BLOCKS, array_flip(['orders', 'enquiries'])) as $text) {
        $page->assertDontSee($text);
    }
});

it('shows Customers and only the catalogue numbers ticked', function () {
    $this->actingAs(adminWith('companies', 'brands'))->get('/admin')->assertOk()
        ->assertSee('Waiting for approval')->assertSee('Brands')->assertDontSee('Locations')
        ->assertDontSee('Order value this month')->assertDontSee('Blocked IP attempts');
});

it('keeps Stock on hold off the dashboard while it is commented out, even with stock reservations ticked', function () {
    $this->actingAs(adminWith('stock_reservations'))->get('/admin')->assertOk()
        ->assertDontSee('Held by orders')->assertDontSee('Held in carts')->assertDontSee('Waiting for approval');
});

it('tells an admin user with no dashboard section ticked to ask the Super Admin', function () {
    $this->actingAs(adminWith('api_fields'))->get('/admin')->assertOk()
        ->assertSee('Nothing to show here yet')->assertDontSee('Order value this month');
});
