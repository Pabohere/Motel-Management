<?php

namespace Tests\Feature;

use App\Models\Floor;
use App\Models\Room;
use App\Models\RoomType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HousekeepingTest extends TestCase
{
    use RefreshDatabase;

    public function test_finishing_cleaning_makes_room_available_and_is_tracked(): void
    {
        $staff = User::factory()->create();
        $room = Room::create(['number' => '101', 'floor_id' => Floor::create(['number' => 1])->id, 'room_type_id' => RoomType::create(['name' => 'Standard'])->id, 'rate' => 10000, 'status' => 'dirty']);
        $this->actingAs($staff);
        $url = route('rooms.status', $room);
        $this->patch($url, ['status' => 'available'])->assertSessionHasErrors('operation');
        $this->patch($url, ['status' => 'cleaned'])->assertSessionHasErrors('operation');
        $this->patch($url, ['status' => 'cleaning'])->assertSessionHasNoErrors();
        $this->assertSame($staff->id, $room->fresh()->housekeeping_by);
        $this->assertNotNull($room->fresh()->cleaning_started_at);
        $this->patch($url, ['status' => 'cleaned'])->assertSessionHasNoErrors();
        $this->assertNotNull($room->fresh()->cleaned_at);
        $this->assertSame('available', $room->fresh()->status);
        $this->assertDatabaseHas('audit_logs', ['action' => 'room.cleaned', 'user_id' => $staff->id]);
        $this->get(route('stays.create', ['room' => $room->id]))->assertOk()->assertSee('value="'.$room->id.'" data-rate', false);
        $this->get(route('rooms.show', $room))->assertOk()->assertSee($staff->name);
    }

    public function test_manager_can_finish_the_inspection_workflow_for_rooms_already_waiting(): void
    {
        $manager = User::factory()->create(['role' => 'manager']);
        $room = Room::create(['number' => '101', 'floor_id' => Floor::create(['number' => 1])->id, 'room_type_id' => RoomType::create(['name' => 'Standard'])->id, 'rate' => 10000, 'status' => 'cleaned']);
        $url = route('rooms.status', $room);

        $this->actingAs(User::factory()->create())->patch($url, ['status' => 'inspected'])->assertSessionHasErrors('operation');
        $this->actingAs($manager)->patch($url, ['status' => 'inspected'])->assertSessionHasNoErrors();
        $this->assertNotNull($room->fresh()->inspected_at);
        $this->patch($url, ['status' => 'available'])->assertSessionHasNoErrors();
        $this->assertSame('available', $room->fresh()->status);
        $this->assertDatabaseHas('audit_logs', ['action' => 'room.inspected', 'user_id' => $manager->id]);
    }
}
