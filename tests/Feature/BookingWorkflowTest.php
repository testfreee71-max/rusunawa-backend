<?php
namespace Tests\Feature;
use App\Models\{User, Booking};
use Database\Seeders\RusunawaSeeder;
use Illuminate\Support\Facades\Artisan;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;
class BookingWorkflowTest extends TestCase {
    protected function setUp(): void {
        parent::setUp();
        if (!app()->environment('testing') || config('database.default') !== 'sqlite' || config('database.connections.sqlite.database') !== ':memory:' || !empty(config('database.connections.sqlite.url'))) { throw new \RuntimeException('SQLite in-memory required'); }
        Artisan::call('migrate:fresh'); $this->seed(RusunawaSeeder::class);
    }
    private function student(): User { return User::where('email','student1@example.test')->firstOrFail(); }
    private function admin(): User { $u=User::factory()->create(); $u->forceFill(['role'=>'admin'])->save(); return $u; }
    private function payload(string $room='A101'): array { return ['room_id'=>$room,'start_date'=>now()->addYears(5)->toDateString(),'end_date'=>now()->addYears(5)->addMonth()->toDateString(),'purpose'=>'Kuliah']; }
    public function test_missing_gender_blocks_booking(): void { $u=$this->student(); $u->update(['gender'=>null]); Sanctum::actingAs($u); $this->postJson('/api/bookings',$this->payload())->assertUnprocessable()->assertJsonValidationErrors('room_id'); }
    public function test_wrong_gender_blocks_booking(): void { Sanctum::actingAs($this->student()); $this->postJson('/api/bookings',$this->payload('B201'))->assertUnprocessable()->assertJsonValidationErrors('room_id'); }
    public function test_new_booking_records_history(): void { $u=$this->student(); Sanctum::actingAs($u); $r=$this->postJson('/api/bookings',$this->payload())->assertCreated(); $this->assertDatabaseHas('booking_status_histories',['booking_id'=>$r->json('data.id'),'actor_id'=>$u->id,'to_status'=>'waiting']); }
    public function test_rejection_requires_reason(): void { $b=$this->student()->bookings()->firstOrFail(); $this->actingAs($this->admin())->patch('/admin/bookings/'.$b->id,['status'=>'cancelled'])->assertSessionHasErrors('rejection_reason'); $this->assertSame('waiting',$b->fresh()->status); }
    public function test_rejection_records_reviewer_and_reason(): void { $b=$this->student()->bookings()->firstOrFail(); $a=$this->admin(); $this->actingAs($a)->patch('/admin/bookings/'.$b->id,['status'=>'cancelled','rejection_reason'=>'Dokumen kurang'])->assertSessionHasNoErrors(); $this->assertDatabaseHas('bookings',['id'=>$b->id,'reviewed_by'=>$a->id,'rejection_reason'=>'Dokumen kurang']); $this->assertDatabaseHas('booking_status_histories',['booking_id'=>$b->id,'actor_id'=>$a->id,'from_status'=>'waiting','to_status'=>'cancelled']); }
    public function test_student_cancellation_records_history(): void { $u=$this->student(); $b=$u->bookings()->firstOrFail(); Sanctum::actingAs($u); $this->patchJson('/api/bookings/'.$b->id.'/cancel')->assertOk(); $this->assertDatabaseHas('booking_status_histories',['booking_id'=>$b->id,'actor_id'=>$u->id,'to_status'=>'cancelled']); }
}