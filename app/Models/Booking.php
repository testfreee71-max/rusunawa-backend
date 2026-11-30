<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class Booking extends Model
{
    protected $fillable = ['user_id', 'room_id', 'status', 'submitted_at', 'start_date', 'end_date', 'purpose', 'note', 'reviewed_by', 'reviewed_at', 'rejection_reason'];
    protected function casts(): array { return ['reviewed_at' => 'datetime', 'submitted_at' => 'datetime', 'start_date' => 'date', 'end_date' => 'date']; }
    public function statusHistories() { return $this->hasMany(BookingStatusHistory::class)->orderBy('id'); }
    public function reviewer() { return $this->belongsTo(User::class, 'reviewed_by'); }
    public function user() { return $this->belongsTo(User::class); }
    public function room() { return $this->belongsTo(Room::class); }
}
