<?php
namespace Tests\Feature;
use App\Models\{User,Room,Booking,Occupancy};
use Database\Seeders\RusunawaSeeder;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;
class OccupancyTest extends TestCase {
    private User $admin;
    private Booking $booking;
    protected function setUp(): void {
        parent::setUp();
        if (!app()->environment('testing') || config('database.default') !== 'sqlite' || config('database.connections.sqlite.database') !== ':memory:' || !empty(config('database.connections.sqlite.url'))) throw new \RuntimeException('SQLite in-memory required.');
        Artisan::call('migrate:fresh');
        $this->seed(RusunawaSeeder::class);
        $this->admin = User::factory()->create();
        $this->admin->forceFill(['role'=>'admin'])->save();
        $this->booking = Booking::where('room_id','A101')->firstOrFail();
        $this->booking->update(['status'=>'approved','start_date'=>today(),'end_date'=>today()->addDays(10)]);
    }
    private function url(): string { return '/admin/occupancies/'.$this->booking->id.'/check-in'; }
    public function test_check_in_and_out(): void {
        $this->actingAs($this->admin)->post($this->url())->assertSessionHasNoErrors();
        $o=Occupancy::firstOrFail();
        $this->assertNull($o->checked_out_at);
        $this->patch('/admin/occupancies/'.$o->id.'/check-out')->assertSessionHasNoErrors();
        $this->assertNotNull($o->fresh()->checked_out_at);
    }
    public function test_duplicate_check_in_blocked(): void {
        $this->actingAs($this->admin)->post($this->url())->assertSessionHasNoErrors();
        $this->post($this->url())->assertSessionHasErrors('occupancy');
        $this->assertDatabaseCount('occupancies',1);
    }
    public function test_unapproved_booking_blocked(): void {
        $this->booking->update(['status'=>'waiting']);
        $this->actingAs($this->admin)->post($this->url())->assertSessionHasErrors('occupancy');
        $this->assertDatabaseCount('occupancies',0);
    }
    public function test_future_booking_blocked(): void {
        $this->booking->update(['start_date'=>today()->addDay()]);
        $this->actingAs($this->admin)->post($this->url())->assertSessionHasErrors('occupancy');
    }
    public function test_student_blocked(): void {
        $this->actingAs($this->booking->user)->post($this->url())->assertForbidden();
        $this->get('/admin/occupancies')->assertForbidden();
    }
    public function test_room_capacity_enforced(): void {
        Room::findOrFail('A101')->update(['capacity'=>1]);
        $this->actingAs($this->admin)->post($this->url())->assertSessionHasNoErrors();
        $b=$this->booking->replicate();
        $b->user_id=User::where('email','student2@example.test')->firstOrFail()->id;
        $b->save();
        $this->post('/admin/occupancies/'.$b->id.'/check-in')->assertSessionHasErrors('occupancy');
        $this->assertDatabaseCount('occupancies',1);
    }
}