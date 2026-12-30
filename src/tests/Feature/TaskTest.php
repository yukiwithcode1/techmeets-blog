<?php

namespace Tests\Feature;

use App\Models\Task;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
    }

    // 追加 → 見る → 完了 → 消す を、順番に全部
    public function test_user_can_manage_own_task(): void
    {
        $this->actingAs(User::factory()->create());

        $this->post('/tasks', ['title' => '大掃除'])->assertRedirect('/tasks');
        $id = Task::firstOrFail()->id;
        $this->get('/tasks')->assertStatus(200)->assertSee('大掃除');

        $this->patch('/tasks/' . $id);
        $this->assertDatabaseHas('tasks', ['id' => $id, 'is_done' => true]);

        $this->delete('/tasks/' . $id)->assertRedirect('/tasks');
        $this->assertDatabaseCount('tasks', 0);
    }

    // 他人のタスクは「見つかりません(404)」になる
    public function test_other_user_cannot_delete_task(): void
    {
        $this->actingAs(User::factory()->create())->post('/tasks', ['title' => '大掃除']);

        $this->actingAs(User::factory()->create())
            ->delete('/tasks/' . Task::firstOrFail()->id)
            ->assertStatus(404);

        $this->assertDatabaseCount('tasks', 1);
    }
}
