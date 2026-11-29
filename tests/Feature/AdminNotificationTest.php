<?php
namespace Tests\Feature;
use App\Models\User;
use App\Models\Room;
use App\Models\Booking;
use App\Models\AppNotification;
use Database\Seeders\RusunawaSeeder;
use Illuminate\Support\Facades\Artisan;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;
class AdminNotificationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        if (!app()->environment('testing') || config('database.default') !== 'sqlite' || config('database.connections.sqlite.database') !== ':memory:' || !empty(config('database.connections.sqlite.url'))) {
            throw new \RuntimeException('Testing requires SQLite in-memory.');
        }
        Artisan::call('migrate:fresh');
        $this->seed(RusunawaSeeder::class);
    }
    private function student(int $id = 1): User
    {
        return User::where('email', "student$id@example.test")->firstOrFail();
    }
    private function admin(): User
    {
        $user = User::factory()->create();
        $user->forceFill(['role' => 'admin'])->save();
        return $user;
    }
    public function test_registration_notifies_each_admin(): void {
        $a=$this->admin(); $b=$this->admin();
        $this->postJson('/api/register',['name'=>'New Student','email'=>'new@example.test','nim'=>'NEW001','study_program'=>'IT','password'=>'Password123!','password_confirmation'=>'Password123!'])->assertCreated();
        foreach ([$a,$b] as $admin) {
            $this->assertDatabaseHas('app_notifications',['user_id'=>$admin->id,'type'=>'registration','is_read'=>false]);
        }
    }
    public function test_cancellation_notifies_admin(): void {
        $admin=$this->admin(); $student=$this->student();
        $booking=$student->bookings()->where('status','waiting')->firstOrFail();
        Sanctum::actingAs($student);
        $this->patchJson('/api/bookings/'.$booking->id.'/cancel')->assertOk();
        $this->assertDatabaseHas('app_notifications',['user_id'=>$admin->id,'title'=>'Booking dibatalkan','is_read'=>false]);
    }
    public function test_booking_creation_notifies_admin(): void {
        $admin=$this->admin(); $student=$this->student();
        $room=Room::findOrFail('A101');
        $start=now()->addYears(5)->toDateString(); $end=now()->addYears(5)->addMonths(3)->toDateString();
        Sanctum::actingAs($student);
        $this->postJson('/api/bookings',['room_id'=>$room->id,'start_date'=>$start,'end_date'=>$end,'purpose'=>'Kuliah','note'=>'Test'])->assertCreated();
        $this->assertDatabaseHas('app_notifications',['user_id'=>$admin->id,'title'=>'Booking baru','is_read'=>false]);
    }
    public function test_admin_can_only_read_own_notifications(): void {
        $admin=$this->admin(); $other=$this->admin();
        $data=['title'=>'Test','message'=>'Test','type'=>'booking','is_read'=>false];
        $own=$admin->appNotifications()->create($data); $foreign=$other->appNotifications()->create($data);
        $this->actingAs($admin)->get('/admin/notifications')->assertOk();
        $this->patch('/admin/notifications/'.$foreign->id.'/read')->assertNotFound();
        $this->from('/admin/notifications')->patch('/admin/notifications/'.$own->id.'/read')->assertRedirect('/admin/notifications');
        $this->assertTrue($own->fresh()->is_read);
        $own->update(['is_read'=>false]);
        $this->patch('/admin/notifications/read-all')->assertRedirect();
        $this->assertTrue($own->fresh()->is_read);
        $this->assertFalse($foreign->fresh()->is_read);
    }
    public function test_student_cannot_access_admin_notifications(): void {
        $this->actingAs($this->student())->get('/admin/notifications')->assertForbidden();
        $this->patch('/admin/notifications/read-all')->assertForbidden();
    }
}