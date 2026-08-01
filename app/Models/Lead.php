<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;
class Lead extends Model {
    use SoftDeletes;
    protected $fillable = [
        "agency_id", "funnel_id", "name", "email", "phone", 
        "document", "domain", "latitude", "longitude", "score", "status"
    ];
    public function agency(): BelongsTo { return $this->belongsTo(Agency::class); }
    public function funnel(): BelongsTo { return $this->belongsTo(Funnel::class); }
    public function history(): HasMany { return $this->hasMany(LeadHistory::class); }
    public function tags(): MorphToMany { return $this->morphToMany(Tag::class, "taggable"); }
}
