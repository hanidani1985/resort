<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'template_id',
        'rendered_html',
        'pdf_path',
        'status',
        'signer_name',
        'signer_email',
        'signed_at',
    ];

    protected $casts = [
        'signed_at' => 'datetime',
    ];

    public function booking()
    {
        return $this->belongsTo(ServiceBooking::class, 'booking_id');
    }

    public function template()
    {
        return $this->belongsTo(ContractTemplate::class, 'template_id');
    }
}
