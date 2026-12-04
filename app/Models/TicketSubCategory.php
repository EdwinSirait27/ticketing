<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TicketSubCategory extends Model
{
    protected $table = 'ticket_sub_categories';

    protected $fillable = ['ticket_category_id', 'name', 'description', 'sort_order', 'is_active'];

    protected $casts = [
        'is_active'  => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted()
    {
        static::saved(fn () => Tickets::forgetCategoryCache());
        static::deleted(fn () => Tickets::forgetCategoryCache());
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(TicketCategory::class, 'ticket_category_id');
    }

    public function ticketCount(): int
    {
        return Tickets::where('category', $this->category->name)
            ->where('sub_category', $this->name)
            ->count();
    }
}
