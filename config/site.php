<?php

/*
| Look In Tyres public website: contact details shown in the footer and on the pages. Messages from
| the Contact Us form are saved in hdweb_enquiry and emailed to 'enquiry_email'.
*/
return [
    'contact' => [
        'address' => 'Look in Tyres Trading LLC Al Nahda , Sharjah - UAE',
        'phone' => '+971 6 539 5929',
        'email' => 'info@lookintyre.com',
    ],

    // Contact Us enquiries (saved in hdweb_enquiry) are emailed here. .env: ENQUIRY_ADMIN_EMAIL (several: comma-separated).
    'enquiry_email' => env('ENQUIRY_ADMIN_EMAIL') ?: 'info@lookintyre.com',
    // ...and copied (CC) here. .env: ENQUIRY_ADMIN_CC_EMAIL (comma-separated; empty = no CC).
    'enquiry_cc' => env('ENQUIRY_ADMIN_CC_EMAIL'),
];
