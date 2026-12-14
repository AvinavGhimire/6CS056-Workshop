<?php

namespace Tests\Feature\Web;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Tutorial5AjaxTest extends TestCase
{
    use RefreshDatabase;

    public function test_course_delete_confirmation_partial_respects_authorization(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $other = User::factory()->create(['role' => 'user']);
        $course = Course::factory()->create(['user_id' => $owner->id, 'name' => 'Laravel Course']);

        $this->actingAs($owner)
            ->get("/courses/{$course->id}/delete")
            ->assertOk()
            ->assertSee('delete-confirmation', false)
            ->assertSee('Laravel Course');

        $this->actingAs($other)
            ->get("/courses/{$course->id}/delete")
            ->assertForbidden();
    }

    public function test_course_ajax_destroy_returns_no_content(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $course = Course::factory()->create(['user_id' => $owner->id]);

        $this->actingAs($owner)
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->deleteJson("/courses/{$course->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_course_ajax_search_filters_and_respects_roles(): void
    {
        $owner = User::factory()->create(['role' => 'user']);
        $other = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);

        Course::factory()->create(['user_id' => $owner->id, 'name' => 'Laravel Basics']);
        Course::factory()->create(['user_id' => $other->id, 'name' => 'Laravel Pro']);
        Course::factory()->create(['user_id' => $owner->id, 'name' => 'Python Basics']);

        $this->actingAs($owner)
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->getJson('/courses?search=Laravel')
            ->assertOk()
            ->assertJsonCount(1);

        $this->actingAs($admin)
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->getJson('/courses?search=Laravel')
            ->assertOk()
            ->assertJsonCount(2);
    }

    public function test_student_delete_confirmation_and_ajax_destroy(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create(['name' => 'Jane Doe']);

        $this->actingAs($user)
            ->get("/students/{$student->id}/delete")
            ->assertOk()
            ->assertSee('delete-confirmation', false)
            ->assertSee('Jane Doe');

        $this->actingAs($user)
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->deleteJson("/students/{$student->id}")
            ->assertNoContent();

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_student_ajax_search_filters_by_name(): void
    {
        $user = User::factory()->create();
        Student::factory()->create(['name' => 'John Smith']);
        Student::factory()->create(['name' => 'Alice Brown']);

        $this->actingAs($user)
            ->withHeaders(['X-Requested-With' => 'XMLHttpRequest'])
            ->getJson('/students?search=John')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'John Smith']);
    }
}
