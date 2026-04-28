<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'service_id',
        'customer_name',
        'customer_contact_information',
        'appointment_date_time'
    ];

    public function service() {
        return $this->belongsTo(Service::class);
    }

    public function payment() {
        return $this->hasOne(Payment::class);
    }
}
