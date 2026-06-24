<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['booking_code', 'guest_id', 'room_id', 'check_in_date', 'check_out_date', 'status', 'extra_beds', 'extra_bed_charge', 'total_price', 'deposit_type', 'deposit_amount', 'deposit_status'])]
class Booking extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'check_in_date' => 'date',
            'check_out_date' => 'date',
            'extra_beds' => 'integer',
            'extra_bed_charge' => 'decimal:2',
            'total_price' => 'decimal:2',
            'deposit_amount' => 'decimal:2',
        ];
    }

    /**
     * Get the guest who made this booking.
     *
     * @return BelongsTo<Guest, $this>
     */
    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    /**
     * Get the room booked.
     *
     * @return BelongsTo<Room, $this>
     */
    public function room(): BelongsTo
    {
        return $this->belongsTo(Room::class);
    }

    /**
     * Get the payment for this booking.
     *
     * @return HasOne<Payment, $this>
     */
    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Get the F&B food orders for this booking.
     *
     * @return HasMany<FoodOrder, $this>
     */
    public function foodOrders(): HasMany
    {
        return $this->hasMany(FoodOrder::class);
    }

    /**
     * Get the laundry requests for this booking.
     *
     * @return HasMany<LaundryRequest, $this>
     */
    public function laundryRequests(): HasMany
    {
        return $this->hasMany(LaundryRequest::class);
    }

    /**
     * Get the inspections of this room.
     *
     * @return HasMany<HousekeepingInspection, $this>
     */
    public function inspections(): HasMany
    {
        return $this->hasMany(HousekeepingInspection::class);
    }
}
