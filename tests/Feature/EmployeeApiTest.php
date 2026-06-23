<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;


class EmployeeApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_check(): void
    {
        $response = $this->get('/up');

        $response->assertStatus(200);
    }

    public function test_authenticated_user_can_get_employees(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->getJson('/api/employees');

        $response->assertStatus(200);
    }
    public function test_authenticated_user_can_create_employee(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/employees', [
                'employee_code' => 'EMP001',
                'name' => '山田太郎',
                'email' => 'yamada@example.com',
                'position' => 'エンジニア',
            ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('employees', [
            'employee_code' => 'EMP001',
            'name' => '山田太郎',
            'email' => 'yamada@example.com',
            'position' => 'エンジニア',
        ]);
    }
    public function test_employee_validation_error(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->postJson('/api/employees', [
                'employee_code' => '',
                'name' => '',
                'email' => 'invalid-email',
                'position' => '',
            ]);

        $response->assertStatus(422)
         ->assertJsonValidationErrors([
             'employee_code',
             'name',
             'email',
             'position',
         ]);

        $this->assertDatabaseMissing('employees', [
            'email' => 'invalid-email',
        ]);
    }

    public function test_employee_not_found(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->getJson('/api/employees/999');

        $response->assertStatus(404);
    }

    public function test_guest_cannot_access_employees(): void
    {
        $response = $this->getJson('/api/employees');

        $response->assertStatus(401);
    }

    public function test_authenticated_user_can_update_employee(): void
    {
        $user = User::factory()->create();

        $employee = Employee::create([
            'employee_code' => 'EMP001',
            'name' => '山田太郎',
            'email' => 'yamada@example.com',
            'position' => 'エンジニア',
        ]);

        $response = $this->actingAs($user)
            ->putJson('/api/employees/' . $employee->id, [
                'employee_code' => 'EMP001',
                'name' => '山田太郎 更新',
                'email' => 'yamada@example.com',
                'position' => '主任エンジニア',
            ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('employees', [
            'id' => $employee->id,
            'name' => '山田太郎 更新',
            'position' => '主任エンジニア',
        ]);
    }

    public function test_authenticated_user_can_delete_employee(): void
    {
        $user = User::factory()->create();

        $employee = Employee::create([
            'employee_code' => 'EMP002',
            'name' => '佐藤花子',
            'email' => 'sato@example.com',
            'position' => '営業',
        ]);

        $response = $this->actingAs($user)
            ->deleteJson('/api/employees/' . $employee->id);

        $response->assertStatus(200);

        $this->assertDatabaseMissing('employees', [
            'id' => $employee->id,
        ]);
    }
    }