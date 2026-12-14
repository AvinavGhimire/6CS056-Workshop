<?php

namespace Tests\Feature\Web;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop5SearchAndPaginationTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_search_requires_authentication(): void
    {
        $this->get('/courses/search?search=Laravel')
            ->assertRedirect(route('login'));
    }

    public function test_normal_user_can_only_search_their_own_courses(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $other = User::factory()->create(['role' => 'user']);

        $ownMatch = Course::factory()->create([
            'user_id' => $owner->id,
            'name' => 'Laravel Fundamentals',
        ]);
        Course::factory()->create([
            'user_id' => $owner->id,
            'name' => 'Python Basics',
        ]);
        Course::factory()->create([
            'user_id' => $other->id,
            'name' => 'Laravel Advanced',
        ]);

        $response = $this->actingAs($owner)
            ->getJson('/courses/search?search=Laravel');

        $response->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['id' => $ownMatch->id, 'name' => 'Laravel Fundamentals']);
    }

    public function test_admin_user_can_search_all_courses(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user1 = User::factory()->create(['role' => 'user']);
        $user2 = User::factory()->create(['role' => 'user']);

        Course::factory()->create(['user_id' => $user1->id, 'name' => 'Laravel Basics']);
        Course::factory()->create(['user_id' => $user2->id, 'name' => 'Laravel API']);
        Course::factory()->create(['user_id' => $user2->id, 'name' => 'React Intro']);

        $response = $this->actingAs($admin)
            ->getJson('/courses/search?search=Laravel');

        $response->assertOk()
            ->assertJsonCount(2);
    }

    public function test_course_search_returns_empty_array_when_no_matches(): void
    {
        $user = User::factory()->create(['role' => 'user']);
        Course::factory()->create(['user_id' => $user->id, 'name' => 'Laravel Basics']);

        $this->actingAs($user)
            ->getJson('/courses/search?search=NonExistentCourse')
            ->assertOk()
            ->assertExactJson([]);
    }

    public function test_student_data_endpoint_requires_authentication(): void
    {
        $this->get('/students/data?page=1')
            ->assertRedirect(route('login'));
    }

    public function test_student_data_endpoint_paginates_students(): void
    {
        $user = User::factory()->create();
        Student::factory()->count(15)->create();

        $page1 = $this->actingAs($user)
            ->getJson('/students/data?page=1');

        $page1->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2)
            ->assertJsonCount(10, 'students');

        $page2 = $this->actingAs($user)
            ->getJson('/students/data?page=2');

        $page2->assertOk()
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 2)
            ->assertJsonCount(5, 'students');
    }

    public function test_student_data_endpoint_filters_by_search_and_resets_pagination(): void
    {
        $user = User::factory()->create();
        Student::factory()->create(['name' => 'John Doe']);
        Student::factory()->create(['name' => 'Johnny Appleseed']);
        Student::factory()->count(12)->create(['name' => 'Alice Smith']);

        $response = $this->actingAs($user)
            ->getJson('/students/data?search=John&page=1');

        $response->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1)
            ->assertJsonCount(2, 'students');
    }

    public function test_student_data_endpoint_returns_empty_for_non_matching_search(): void
    {
        $user = User::factory()->create();
        Student::factory()->create(['name' => 'Alice Smith']);

        $this->actingAs($user)
            ->getJson('/students/data?search=NobodyHere&page=1')
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1)
            ->assertJsonCount(0, 'students');
    }
}
