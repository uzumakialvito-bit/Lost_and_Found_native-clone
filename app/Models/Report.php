<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    use HasFactory;

    protected $fillable = [
        'reporter_id',
        'item_id',
        'reason',
    ];

    /**
     * Get the user who submitted this report.
     */
    public function reporter()
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    /**
     * Get the item being reported.
     */
    public function item()
    {
        return $this->belongsTo(Item::class);
    }
}
