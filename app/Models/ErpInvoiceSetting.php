<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ErpInvoiceSetting extends Model
{
    protected $fillable = [
        'company_name',
        'company_tagline',
        'header_logo',
        'declaration_text',
        'vat_note',
        'footer_col1',
        'footer_col2',
        'footer_col3',
        'partner_logos',
        'warranty_conditions',
    ];

    protected $casts = [
        'partner_logos' => 'array',
    ];

    /**
     * Retrieve or initialize the singleton invoice/pad settings record.
     */
    public static function current(): self
    {
        $setting = static::first();
        if ($setting) {
            return $setting;
        }

        return static::create([
            'company_name' => 'Biomedical Trade',
            'company_tagline' => 'Surgical, Medical & Laboratory Equipments Sales & Repair',
            'header_logo' => '/images/biomedical-trade-logo.png',
            'declaration_text' => "Please inspect and verify the items before purchasing. Sold items cannot be returned. If an engineer's visit is required, the hospital authorities must pay a service fee, which includes the engineer's travel expenses",
            'vat_note' => 'Excluding Vat & Tax',
            'footer_col1' => "Dhaka Office: 31, Tophana, Purana Paltan, Dhaka-1000\nBarisal Office: 8/4 Housing State, Rupatoli, Barishal-8207\nWhatsApp +88 01911-113162 (24X7 Hotline)",
            'footer_col2' => "info.biomedicaltrade@gmail.com\nFacebook Page: biomedicaltrade\nWww. biomedicaltrade.net",
            'footer_col3' => "Info.diarax@gmail.com\nFacebook Page: diarax\nWww. diarax.com",
            'partner_logos' => [
                ['label' => 'DIARAX', 'image' => '/images/logo.png'],
            ],
            'warranty_conditions' => implode("\n", [
                'The Machine cannot be opened in any way without permission.',
                'The warranty will be void if any type of animal excrement enters the machine including cockroaches, rats.',
                'If any type of liquid enters the machine, the warranty will be canceled.',
                'In case of any accidental cause including electrical burns, fault, breaks & cracks, it will not be valid within the warranty.',
                'If the machine is damaged by the user while running, warranty will be canceled.',
                'Online UPS & electric ground cable connection must be used with the machine.',
                'You must present the warranty certificate to claim the warranty, otherwise, the warranty will be considered void.',
            ]),
        ]);
    }
}
