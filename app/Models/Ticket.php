<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Ticket extends Model implements HasMedia
{
    use InteractsWithMedia, HasFactory;

    protected $fillable = ['customer_id', 'subject', 'message', 'status', 'responded_at'];

    protected $casts = [
        'responded_at' => 'datetime',
        'status' => 'string',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function scopeCreatedBetween($query, $from, $to)
    {
        return $query->whereBetween('created_at', [$from, $to]);
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('ticket_files')
             ->acceptsMimeTypes(['image/jpeg', 'image/png', 'application/pdf']);
    }
}
