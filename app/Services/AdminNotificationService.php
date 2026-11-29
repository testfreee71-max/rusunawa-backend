<?php
namespace App\Services;
use App\Models\{User, Booking};
class AdminNotificationService {
    private static function send(string $title, string $message, string $type, string $url): void {
        foreach (User::where('role','admin')->cursor() as $admin) {
            $admin->appNotifications()->create(['title'=>$title,'message'=>$message,'type'=>$type,'is_read'=>false,'action_url'=>$url]);
        }
    }
    public static function registered(User $user): void {
        self::send('Mahasiswa baru', $user->name.' telah mendaftar.', 'registration', route('admin.students.show',$user,false));
    }
    public static function booking(Booking $booking, bool $cancelled): void {
        self::send($cancelled?'Booking dibatalkan':'Booking baru', 'Pengajuan #'.$booking->id.' untuk kamar '.$booking->room_id.($cancelled?' dibatalkan.':' menunggu pemeriksaan.'), 'booking', route('admin.bookings.show',$booking,false));
    }
}