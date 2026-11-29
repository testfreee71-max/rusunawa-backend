<?php
namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
class NotificationController extends Controller {
    public function index(Request $request) {
        $notifications=$request->user()->appNotifications()->latest('id')->paginate(15);
        $unread=$request->user()->appNotifications()->where('is_read',false)->count();
        return view('admin.notifications.index',compact('notifications','unread'));
    }
    public function read(Request $request, string $id) {
        $n=$request->user()->appNotifications()->findOrFail($id);
        $n->update(['is_read'=>true]);
        if ($request->boolean('open') && preg_match('~^/admin/(bookings|students)/[0-9]+$~D', $n->action_url ?? '')) {
            return redirect($n->action_url);
        }
        return back();
    }
    public function readAll(Request $request) {
        $request->user()->appNotifications()->where('is_read',false)->update(['is_read'=>true]);
        return back();
    }
}