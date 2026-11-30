<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\{Booking,Room,User,Occupancy};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
class OccupancyController extends Controller {
    public function index() {
        $occupancies = Occupancy::with('booking.user','booking.room')->latest('id')->paginate(15);
        $eligible = Booking::with('user','room')->where('status','approved')->whereDate('start_date','<=',today())->whereDate('end_date','>',today())->whereNotIn('id',Occupancy::select('booking_id'))->orderBy('id')->paginate(15,['*'],'eligible_page');
        return view('admin.occupancies.index',compact('occupancies','eligible'));
    }
    public function checkIn(Request $request, Booking $booking) {
        DB::transaction(function () use ($request,$booking) {
            User::lockForUpdate()->findOrFail($booking->user_id);
            $room = Room::lockForUpdate()->findOrFail($booking->room_id);
            $b = Booking::lockForUpdate()->findOrFail($booking->id);
            $fail = fn($message) => throw ValidationException::withMessages(['occupancy'=>$message]);
            if ($b->status !== 'approved' || $b->start_date->gt(today()) || $b->end_date->lte(today())) $fail('Booking belum memenuhi syarat check-in.');
            if (!$room->available) $fail('Kamar tidak tersedia.');
            if (Occupancy::where('booking_id',$b->id)->exists()) $fail('Booking sudah pernah check-in.');
            $active = Occupancy::whereNull('checked_out_at');
            if ((clone $active)->whereHas('booking',fn($q)=>$q->where('user_id',$b->user_id))->exists()) $fail('Mahasiswa masih memiliki hunian aktif.');
            if ((clone $active)->whereHas('booking',fn($q)=>$q->where('room_id',$room->id))->count() >= $room->capacity) $fail('Kapasitas hunian penuh.');
            Occupancy::create(['booking_id'=>$b->id,'checked_in_at'=>now(),'checked_in_by'=>$request->user()->id]);
        });
        return back()->with('success','Check-in berhasil.');
    }
    public function checkOut(Request $request, Occupancy $occupancy) {
        DB::transaction(function () use ($request,$occupancy) {
            $o = Occupancy::lockForUpdate()->findOrFail($occupancy->id);
            if ($o->checked_out_at !== null) throw ValidationException::withMessages(['occupancy'=>'Penghuni sudah check-out.']);
            $o->update(['checked_out_at'=>now(),'checked_out_by'=>$request->user()->id]);
        });
        return back()->with('success','Check-out berhasil.');
    }
}