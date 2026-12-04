<?php

namespace App\Models;

use App\Models\Concerns\TracksActor;
use Illuminate\Database\Eloquent\Model;

/**
 * A website enquiry (table hdweb_enquiry). The Contact Us form saves form_type "contact_us";
 * the vehicle / tyre columns are for other enquiry forms. status: 0 = new.
 */
class Enquiry extends Model
{
    use TracksActor;

    public const STATUS_NEW = 0;

    public const FORM_CONTACT_US = 'contact_us';

    protected $table = 'hdweb_enquiry';

    protected $primaryKey = 'enquiry_id';

    protected $fillable = [
        'name', 'email', 'number', 'enquiry_for', 'message', 'status', 'form_type',
        'model', 'make', 'year', 'spec', 'current_insurance', 'vehicle', 'tyre_size', 'city',
    ];

    protected function casts(): array
    {
        return ['status' => 'integer'];
    }
}
