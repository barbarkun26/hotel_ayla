<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['room_number', 'room_type_id', 'status', 'floor'])]
class Room extends Model
{
    /**
     * Get the room type of this room.
     *
     * @return BelongsTo<RoomType, $this>
     */
    public function roomType(): BelongsTo
    {
        return $this->belongsTo(RoomType::class);
    }

    /**
     * Get the bookings of this room.
     *
     * @return HasMany<Booking, $this>
     */
    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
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
