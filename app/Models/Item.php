<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Item extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'description',
        'category',
        'location',
        'status',
    ];

    /**
     * Get the user who posted this item.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all photos for this item.
     */
    public function photos()
    {
        return $this->hasMany(ItemPhoto::class);
    }

    /**
     * Get the first photo (used as thumbnail).
     */
    public function getFirstPhotoUrlAttribute(): string
    {
        $photo = $this->photos->first();
        if ($photo) {
            return asset('storage/' . $photo->path);
        }
        return 'https://placehold.co/600x400/eef2ff/6366f1?text=Tanpa+Foto';
    }

    /**
     * Get all reports for this item.
     */
    public function reports()
    {
        return $this->hasMany(Report::class);
    }

    /**
     * Get type label in Indonesian.
     */
    public function getTypeLabelAttribute(): string
    {
        return $this->type === 'lost' ? 'Hilang' : 'Ditemukan';
    }

    /**
     * Get status label in Indonesian.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'active' => 'Aktif',
            'resolved' => 'Selesai',
            'closed' => 'Ditutup',
            default => 'Aktif',
        };
    }
}
