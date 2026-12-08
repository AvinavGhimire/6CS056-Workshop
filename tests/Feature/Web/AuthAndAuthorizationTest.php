<?php

namespace Tests\Feature\Web;

use App\Models\Course;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_successfully_with_default_user_role_and_hashed_password(): void
    {
        $response = $this->post('/register', [
            'name' => 'Avinav Ghimire',
            'email' => 'avinav@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'role' => 'admin', // Should be ignored
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertAuthenticated();

        $user = User::where('email', 'avinav@example.com')->first();
        $this->assertNotNull($user);
        $this->assertSame('user', $user->role);
        $this->assertNotSame('Password123', $user->password);
        $this->assertTrue(Hash::check('Password123', $user->password));
    }

    public function test_registration_validation_rejects_invalid_data(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);

        $this->post('/register', [
            'name' => '',
            'email' => 'not-an-email',
            'password' => 'short',
            'password_confirmation' => 'mismatch',
        ])->assertSessionHasErrors(['name', 'email', 'password']);

        $this->post('/register', [
            'name' => 'Duplicate',
            'email' => 'taken@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
        ])->assertSessionHasErrors(['email']);

        $this->assertGuest();
    }

    public function test_user_can_login_successfully_and_session_is_regenerated(): void
    {
        $user = User::factory()->create([
            'email' => 'staff@example.com',
            'password' => Hash::make('Secret123'),
        ]);

        $this->get('/login')->assertOk();
        $oldSessionId = session()->getId();

        $response = $this->post('/login', [
            'email' => 'staff@example.com',
            'password' => 'Secret123',
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($oldSessionId, session()->getId());
    }

    public function test_invalid_login_is_rejected_without_revealing_user_existence(): void
    {
        User::factory()->create([
            'email' => 'staff@example.com',
            'password' => Hash::make('Secret123'),
        ]);

        $this->post('/login', [
            'email' => 'staff@example.com',
            'password' => 'WrongPassword',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_protected_routes_redirect_unauthenticated_users_to_login(): void
    {
        $this->get('/courses')->assertRedirect(route('login'));
        $this->get('/courses/create')->assertRedirect(route('login'));
        $this->get('/students')->assertRedirect(route('login'));
        $this->get('/students/create')->assertRedirect(route('login'));
    }

    public function test_logout_invalidates_session_and_blocks_protected_pages(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();
        $this->get('/courses')->assertRedirect(route('login'));
    }

    public function test_creating_course_sets_authenticated_user_id_as_owner(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $this->actingAs($userA)->post('/courses', [
            'user_id' => $userB->id, // Should be ignored
            'name' => 'Laravel Security',
            'description' => 'Gates and Auth',
            'duration' => 6,
            'fee' => 12000,
            'difficulty' => 'Medium',
            'is_active' => '1',
        ])->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', [
            'name' => 'Laravel Security',
            'user_id' => $userA->id,
        ]);
    }

    public function test_owner_isolation_prevents_other_users_from_managing_courses(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $courseA = Course::factory()->create(['user_id' => $userA->id, 'name' => 'Course A']);

        $this->actingAs($userB)->get('/courses')->assertDontSee('Course A');
        $this->actingAs($userB)->get(route('courses.show', $courseA))->assertForbidden();
        $this->actingAs($userB)->get(route('courses.edit', $courseA))->assertForbidden();
        $this->actingAs($userB)->put(route('courses.update', $courseA), [
            'name' => 'Hacked',
            'duration' => 1,
            'fee' => 100,
            'difficulty' => 'Easy',
        ])->assertForbidden();
        $this->actingAs($userB)->delete(route('courses.destroy', $courseA))->assertForbidden();
    }

    public function test_admin_seeder_and_admin_full_access_to_all_courses(): void
    {
        $this->seed(AdminSeeder::class);
        $admin = User::where('email', 'admin@example.com')->first();
        $this->assertNotNull($admin);
        $this->assertSame('admin', $admin->role);

        $userA = User::factory()->create();
        $courseA = Course::factory()->create(['user_id' => $userA->id, 'name' => 'User A Course']);

        $this->actingAs($admin)->get('/courses')->assertOk()->assertSee('User A Course');
        $this->actingAs($admin)->get(route('courses.show', $courseA))->assertOk();
        $this->actingAs($admin)->get(route('courses.edit', $courseA))->assertOk();
        $this->actingAs($admin)->put(route('courses.update', $courseA), [
            'name' => 'Updated By Admin',
            'duration' => 12,
            'fee' => 20000,
            'difficulty' => 'Hard',
            'is_active' => '1',
        ])->assertRedirect(route('courses.show', $courseA));
        $this->actingAs($admin)->delete(route('courses.destroy', $courseA))->assertRedirect(route('courses.index'));
    }
}
