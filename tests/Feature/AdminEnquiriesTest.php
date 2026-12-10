<?php

/* Admin → Customers → Enquiries: the hdweb_enquiry rows (website Contact Us form). */

use App\Filament\Resources\Enquiries\EnquiryResource;
use App\Filament\Resources\Enquiries\Pages\ManageEnquiries;
use App\Models\Enquiry;
use Filament\Actions\Testing\TestAction;
use Filament\Facades\Filament;
use Livewire\Livewire;

beforeEach(function () {
    seedApp();
    Filament::setCurrentPanel(Filament::getPanel('admin'));
    $this->new = Enquiry::query()->create(['name' => 'Ahmed Khan', 'email' => 'ahmed@garage.test', 'number' => '+971 50 123 4567',
        'enquiry_for' => 'Contact Us', 'message' => 'Do you have 205/45R17 in stock?', 'status' => 0, 'form_type' => 'contact_us']);
    $this->closed = Enquiry::query()->create(['name' => 'Sara Ali', 'email' => 'sara@fleet.test', 'enquiry_for' => 'Contact Us',
        'message' => 'Thanks, all sorted.', 'status' => 2, 'form_type' => 'contact_us']);
});

it('lists the enquiries for admins, newest first, with search and a status filter', function () {
    $this->actingAs(superAdmin())->get(EnquiryResource::getUrl('index'))->assertOk()->assertSee('Enquiries');

    Livewire::actingAs(superAdmin())->test(ManageEnquiries::class)
        ->assertCanSeeTableRecords([$this->closed, $this->new], inOrder: true)
        ->assertSee('Ahmed Khan')->assertSee('ahmed@garage.test')->assertSee('+971 50 123 4567')
        ->searchTable('205/45R17')->assertCanSeeTableRecords([$this->new])->assertCanNotSeeTableRecords([$this->closed])
        ->searchTable('')->filterTable('status', [2])->assertCanSeeTableRecords([$this->closed])->assertCanNotSeeTableRecords([$this->new]);
});

it('changes the status from the list and counts new enquiries on the menu badge', function () {
    expect(EnquiryResource::getNavigationBadge())->toBe('1');

    Livewire::actingAs(superAdmin())->test(ManageEnquiries::class)
        ->call('updateTableColumnState', 'status', (string) $this->new->getKey(), 1);

    expect($this->new->refresh()->status)->toBe(1)
        ->and(EnquiryResource::getNavigationBadge())->toBeNull();
});

it('opens an enquiry with its message, and cannot create or edit enquiries', function () {
    Livewire::actingAs(superAdmin())->test(ManageEnquiries::class)
        ->mountAction(TestAction::make('view')->table($this->new))
        ->assertActionMounted(TestAction::make('view')->table($this->new));

    expect(EnquiryResource::canCreate())->toBeFalse()
        ->and(EnquiryResource::canEdit($this->new))->toBeFalse();
});

it('shows the message without a blank gap above it, keeping its own line breaks', function () {
    expect(EnquiryResource::messageHtml("\r\n\ntest mail\nsecond line <b>x</b>\n"))->toBe("test mail<br>\nsecond line &lt;b&gt;x&lt;/b&gt;") // trimmed, escaped
        ->and(EnquiryResource::messageHtml(null))->toBe('');
    Livewire::actingAs(superAdmin())->test(ManageEnquiries::class)
        ->mountAction(TestAction::make('view')->table($this->new))->assertActionMounted(TestAction::make('view')->table($this->new));
    expect(file_get_contents(app_path('Filament/Resources/Enquiries/EnquiryResource.php')))->not->toContain("'class' => 'whitespace-pre-line'");
});
