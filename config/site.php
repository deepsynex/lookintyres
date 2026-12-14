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

    // Social links in the website footer and on Contact Us (only these three are shown).
    'social' => [
        'facebook' => 'https://www.facebook.com/p/Look-In-Tyres-Auto-Accessories-TrLLC-100063500014893/',
        'instagram' => 'https://www.instagram.com/look_intyre/',
        'linkedin' => 'https://www.linkedin.com/company/lookintyre/',
    ],

    // "Sales enquiry" card on the customer dashboard: [label, number shown, WhatsApp number]
    'sales_enquiry' => [
        'phones' => [
            ['DXB', '04-2263333', '97142263333'],
            ['SHJ', '06-5505045', '97165505045'],
        ],
        'email' => 'info@lookintyre.com',
    ],

    // Admin emails (Contact Us enquiries, new dealer registrations) go to .env TO_MAIL (several:
    // comma-separated). The older name ENQUIRY_ADMIN_EMAIL still works. Empty = info@lookintyre.com.
    'enquiry_email' => env('TO_MAIL') ?: (env('ENQUIRY_ADMIN_EMAIL') ?: 'info@lookintyre.com'),
    // ...and copied (CC) to .env MAIL_CC (comma-separated; empty = no CC). Older name: ENQUIRY_ADMIN_CC_EMAIL.
    'enquiry_cc' => env('MAIL_CC') ?: env('ENQUIRY_ADMIN_CC_EMAIL'),

    // "Order placed" email (App\Mail\OrderPlacedMail): it goes to the customer, and the admin addresses in
    // .env ORDER_MAIL_BCC get a hidden copy (BCC; several: comma-separated). Empty = TO_MAIL and MAIL_CC.
    'order_bcc' => env('ORDER_MAIL_BCC'),
    // Admin address(es) the email goes "To" when the order has no customer email. .env ORDER_MAIL_TO; empty = TO_MAIL.
    'order_to' => env('ORDER_MAIL_TO'),
];
