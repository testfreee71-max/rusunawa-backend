<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Occupancy extends Model {
    protected $fillable = ['booking_id','checked_in_at','checked_out_at','checked_in_by','checked_out_by'];
    protected function casts(): array { return ['checked_in_at'=>'datetime','checked_out_at'=>'datetime']; }
    public function booking() { return $this->belongsTo(Booking::class); }
}