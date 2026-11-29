<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;
class AppNotification extends Model
{
    protected $fillable = ['user_id', 'title', 'message', 'type', 'is_read', 'action_url'];
    protected function casts(): array { return ['is_read' => 'boolean']; }
    public function user() { return $this->belongsTo(User::class); }
}
