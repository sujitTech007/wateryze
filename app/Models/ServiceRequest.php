<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServiceRequest extends Model
{
    public const SERVICE_OPTIONS = [
        'wastewater_treatment' => 'Wastewater treatment',
        'water_monitoring' => 'Water quality monitoring',
        'treatment_kits' => 'Chemical treatment kits',
        'compliance_reporting' => 'Compliance reporting',
        'equipment_support' => 'Equipment and sensor support',
        'sustainability' => 'ESG and sustainability tracking',
    ];

    public const REQUEST_TYPE_OPTIONS = [
        'quote' => 'Request a quote',
        'consultation' => 'Book a consultation',
        'more_information' => 'Get more information',
    ];

    protected $fillable = [
        'name',
        'business_name',
        'email',
        'phone',
        'service_interest',
        'request_type',
        'location',
        'message',
        'consented_at',
        'confirmation_sent_at',
    ];

    protected function casts(): array
    {
        return [
            'consented_at' => 'datetime',
            'confirmation_sent_at' => 'datetime',
        ];
    }
}
