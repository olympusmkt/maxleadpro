<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
class Tag extends Model {
    protected $fillable = ["agency_id", "name", "color"];
    public function agency(): BelongsTo { return $this->belongsTo(Agency::class); }
}
