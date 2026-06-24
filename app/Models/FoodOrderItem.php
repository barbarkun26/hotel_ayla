<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['food_order_id', 'menu_id', 'qty', 'price'])]
class FoodOrderItem extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'qty' => 'integer',
            'price' => 'decimal:2',
        ];
    }

    /**
     * Get the food order associated with this item.
     *
     * @return BelongsTo<FoodOrder, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(FoodOrder::class, 'food_order_id');
    }

    /**
     * Get the menu item ordered.
     *
     * @return BelongsTo<FoodMenu, $this>
     */
    public function menu(): BelongsTo
    {
        return $this->belongsTo(FoodMenu::class, 'menu_id');
    }
}
