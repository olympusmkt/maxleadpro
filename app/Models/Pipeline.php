<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Pipeline extends Model {
    use SoftDeletes;
    protected $fillable = ["agency_id", "name", "is_default"];
    protected $casts = ["is_default" => "boolean"];
    public function agency(): BelongsTo { return $this->belongsTo(Agency::class); }
    public function funnels(): HasMany { return $this->hasMany(Funnel::class)->orderBy("order"); }
}
