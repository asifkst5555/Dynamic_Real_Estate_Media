<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'created_by',
        'name',
        'email',
        'phone',
        'company',
        'address',
        'status',
        'notes',
        'notify_portal',
        'notify_invoice_email',
    ];

    protected $casts = [
        'notify_portal' => 'boolean',
        'notify_invoice_email' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function projects(): HasMany
    {
        return $this->hasMany(ClientProject::class);
    }

    public function invoices(): HasMany
    {
        return $this->hasMany(ClientInvoice::class);
    }

    public function messages(): HasMany
    {
        return $this->hasMany(ClientMessage::class);
    }

    public function serviceRequests(): HasMany
    {
        return $this->hasMany(ClientServiceRequest::class);
    }

    public function bookingRequests(): HasMany
    {
        return $this->hasMany(BookingRequest::class);
    }

    public function isProtectedDemoClient(): bool
    {
        $email = strtolower(trim((string) $this->email));
        if ($email !== '' && in_array($email, User::protectedDemoEmails(), true)) {
            return true;
        }

        return $this->user !== null && $this->user->isProtectedDemoUser();
    }
}
