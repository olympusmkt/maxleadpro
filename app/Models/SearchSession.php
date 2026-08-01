<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SearchSession extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_id',
        'operator_id',
        'query',
        'location',
        'leads_found',
        'leads_ignored',
    ];

    public function operator()
    {
        return $this->belongsTo(User::class, 'operator_id');
    }

    public function leads()
    {
        return $this->hasMany(Lead::class, 'batch_id', 'batch_id');
    }
}
