<?php

/*
| Shop slider (Admin → Customers → Shop slider): slides in the shop_slides table with a picture per
| screen size, HTML text over the picture, and a text position. The customer Shop shows the enabled ones.
*/

use App\Filament\Resources\ShopSlides\Pages\ManageShopSlides;
use App\Models\CompanyUser;
use App\Models\ShopSlide;
use App\Portal\Pages\ProductBrowser;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

beforeEach(function () {
    seedApp();
    ShopSlide::flush();
});

function sliderShop()
{
    skipWithoutPortal();
    useTestFeed();
    buildTestFeed();
    [$company] = companyWithKey();
    $user = CompanyUser::query()->create(['company_id' => $company->id, 'name' => 'Slider user', 'email' => 'slider@a.test', 'role' => 'owner', 'password' => 'Secret123!'])->refresh();
    Filament::setCurrentPanel(Filament::getPanel('portal'));

    return Livewire::actingAs($user, 'company')->test(ProductBrowser::class);
}

/** A slide whose pictures exist on a fake disk. */
function fakeSlide(array $attrs = []): ShopSlide
{
    foreach (['d.jpg', 't.jpg', 'm.jpg'] as $f) {
        Storage::disk(ShopSlide::DISK)->put('uploads/'.$f, 'x');
    }

    return ShopSlide::query()->create(array_merge(['title' => 'Test slide', 'image_desktop' => 'uploads/d.jpg'], $attrs));
}

it('loads the slides that were written in the view, in the same order', function () {
    expect(ShopSlide::query()->count())->toBe(9)
        ->and(ShopSlide::query()->orderBy('sort_order')->pluck('image_desktop')->take(3)->all())->toBe(['matrax.jpg', 'dunlop.jpg', 'continental.jpg'])
        ->and(ShopSlide::query()->where('image_desktop', 'dunlop.jpg')->value('content'))->toContain('<h2>Dunlop Tires - Lowest Price</h2>')
        ->and(ShopSlide::query()->where('image_desktop', 'unifier.png')->first()->hasText())->toBeFalse();
});

it('lists the slides in the admin', function () {
    $this->actingAs(superAdmin())->get('/admin/shop-slider')->assertOk()->assertSee('Slide name');

    Livewire::actingAs(superAdmin())->test(ManageShopSlides::class)
        ->assertCanSeeTableRecords(ShopSlide::query()->get());
});

it('hides the page from an admin without the Shop slider section', function () {
    $staff = staffUser();
    $staff->syncPermissions(['section.brands']);

    $this->actingAs($staff->refresh())->get('/admin/shop-slider')->assertForbidden();
});

it('adds a slide with a picture per screen size, text and a text position', function () {
    Storage::fake(ShopSlide::DISK);

    Livewire::actingAs(superAdmin())->test(ManageShopSlides::class)
        ->callAction('create', [
            'title' => 'Winter offer',
            'image_desktop' => [UploadedFile::fake()->image('desktop.jpg', 1960, 427)],
            'image_tablet' => [UploadedFile::fake()->image('tablet.jpg', 1024, 320)],
            'image_mobile' => [UploadedFile::fake()->image('mobile.jpg', 640, 320)],
            'content' => '<h2>Winter offer</h2><p>Up to 20% off</p>',
            'text_position' => 'bottom-right',
            'text_color' => 'dark',
            'image_fit' => 'cover',
            'bg_color' => '#112233',
        ])
        ->assertHasNoActionErrors();

    $slide = ShopSlide::query()->where('title', 'Winter offer')->firstOrFail();
    expect($slide->text_position)->toBe('bottom-right')
        ->and($slide->text_color)->toBe('dark')
        ->and($slide->sort_order)->toBe(10) // after the 9 loaded slides
        ->and($slide->content)->toContain('<h2>Winter offer</h2>')
        ->and($slide->plainText())->toBe('Winter offer Up to 20% off')
        ->and($slide->created_by)->toBe(superAdmin()->id);
    foreach (['image_desktop', 'image_tablet', 'image_mobile'] as $column) {
        expect($slide->{$column})->toStartWith('uploads/');
        Storage::disk(ShopSlide::DISK)->assertExists($slide->{$column});
    }
});

it('needs a desktop picture and a known text position', function () {
    Storage::fake(ShopSlide::DISK);

    Livewire::actingAs(superAdmin())->test(ManageShopSlides::class)
        ->callAction('create', ['title' => 'No picture', 'text_position' => 'somewhere'])
        ->assertHasActionErrors(['image_desktop' => 'required', 'text_position']);
});

it('edits the text position and deletes a slide with its uploaded pictures', function () {
    Storage::fake(ShopSlide::DISK);
    $slide = fakeSlide(['image_mobile' => 'uploads/m.jpg']);

    Livewire::actingAs(superAdmin())->test(ManageShopSlides::class)
        ->callAction(TestAction::make('edit')->table($slide), ['text_position' => 'top-center'])
        ->assertHasNoActionErrors();
    expect($slide->fresh()->text_position)->toBe('top-center');

    Livewire::actingAs(superAdmin())->test(ManageShopSlides::class)
        ->callAction(TestAction::make('delete')->table($slide));
    expect(ShopSlide::query()->whereKey($slide->id)->exists())->toBeFalse();
    Storage::disk(ShopSlide::DISK)->assertMissing('uploads/d.jpg');
    Storage::disk(ShopSlide::DISK)->assertMissing('uploads/m.jpg');
});

it('keeps a picture that another slide still uses, and the pictures shipped with the site', function () {
    Storage::fake(ShopSlide::DISK);
    Storage::disk(ShopSlide::DISK)->put('matrax.jpg', 'x');
    $a = fakeSlide();
    fakeSlide(['title' => 'Copy']);
    $a->delete();
    Storage::disk(ShopSlide::DISK)->assertExists('uploads/d.jpg');

    ShopSlide::query()->where('image_desktop', 'matrax.jpg')->firstOrFail()->delete();
    Storage::disk(ShopSlide::DISK)->assertExists('matrax.jpg');
});

it('shows the enabled slides in the Shop with their pictures, text and position', function () {
    Storage::fake(ShopSlide::DISK);
    ShopSlide::query()->delete();
    fakeSlide([
        'title' => 'Tablet and phone', 'image_tablet' => 'uploads/t.jpg', 'image_mobile' => 'uploads/m.jpg',
        'content' => '<h2>Big line</h2><p><mark>Label</mark></p>', 'text_position' => 'bottom-right', 'text_color' => 'dark', 'bg_color' => '#112233',
    ]);
    fakeSlide(['title' => 'Switched off', 'content' => '<h2>Hidden line</h2>', 'is_active' => false]);
    ShopSlide::flush();

    sliderShop()
        ->assertSeeHtml('<h2>Big line</h2>')
        ->assertSeeHtml('<mark>Label</mark>')
        ->assertSeeHtml('media="(max-width: 639px)" srcset="'.asset('images/shop-slider/uploads/m.jpg').'"')
        ->assertSeeHtml('media="(max-width: 1023px)" srcset="'.asset('images/shop-slider/uploads/t.jpg').'"')
        ->assertSeeHtml('src="'.asset('images/shop-slider/uploads/d.jpg').'"')
        ->assertSeeHtml('justify-end items-end text-right text-gray-950')
        ->assertSeeHtml('background-color: #112233')
        ->assertSeeHtml('max-sm:aspect-[2/1]')
        ->assertDontSee('Hidden line');
});

it('removes scripts from the text and shows no slider when every slide is off', function () {
    Storage::fake(ShopSlide::DISK);
    ShopSlide::query()->delete();
    fakeSlide(['content' => '<h2 onclick="steal()">Safe line</h2><script>steal()</script>']);
    ShopSlide::flush();

    sliderShop()->assertSee('Safe line')->assertDontSeeHtml('steal()')->assertDontSeeHtml('max-sm:aspect-[2/1]');

    ShopSlide::query()->update(['is_active' => false]);
    ShopSlide::flush();
    sliderShop()->assertDontSeeHtml('aria-roledescription="carousel"');
});
