<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TicketCategory extends Model
{
    protected $table = 'ticket_categories';

    protected $fillable = ['name', 'description', 'sort_order', 'is_active'];

    protected $casts = [
        'is_active'  => 'boolean',
        'sort_order' => 'integer',
    ];

    protected static function booted()
    {
        static::saved(fn () => Tickets::forgetCategoryCache());
        static::deleted(fn () => Tickets::forgetCategoryCache());
    }

    public function subCategories(): HasMany
    {
        return $this->hasMany(TicketSubCategory::class)->orderBy('sort_order')->orderBy('name');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    // Jumlah tiket yang memakai kategori ini (disimpan sebagai teks di ticket_tables)
    public function ticketCount(): int
    {
        return Tickets::where('category', $this->name)->count();
    }
}
