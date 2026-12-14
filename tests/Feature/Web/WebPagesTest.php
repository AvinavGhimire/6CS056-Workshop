<?php

namespace Tests\Feature\Web;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_student_list_page_loads_without_server_rendered_students(): void
    {
        $user = User::factory()->create();
        $student = Student::factory()->create();

        $this->actingAs($user)
            ->get('/students')
            ->assertOk()
            ->assertSee('student-table-body', false)
            ->assertDontSee($student->name);
    }

    public function test_the_course_list_page_shows_courses(): void
    {
        $user = User::factory()->create();
        $course = Course::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user)
            ->get('/courses')
            ->assertOk()
            ->assertSee($course->name);
    }

    public function test_a_student_can_still_be_created_from_the_web(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post('/students', [
                'name' => 'Web Student',
                'email' => 'web@example.com',
                'phone' => '9800000002',
            ])
            ->assertRedirect(route('students.index'));

        $this->assertDatabaseHas('students', ['email' => 'web@example.com']);
    }
}
