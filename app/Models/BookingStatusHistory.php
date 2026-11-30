<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class BookingStatusHistory extends Model {
    protected $fillable=['booking_id','actor_id','from_status','to_status','reason'];
    public function actor() { return $this->belongsTo(User::class,'actor_id'); }
    public static function record(Booking $booking, ?string $previous, int $actor, ?string $reason=null): void {
        self::create(['booking_id'=>$booking->id,'actor_id'=>$actor,'from_status'=>$previous,'to_status'=>$booking->status,'reason'=>$reason]);
    }
}