<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseAuthorizationAndStudentSharingTest extends TestCase
{
    use RefreshDatabase;

    private function coursePayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Full-Stack Laravel',
            'description' => 'Workshop 4 course description',
            'duration' => 8,
            'fee' => 350.00,
            'difficulty' => 'Medium',
            'is_active' => '1',
        ], $overrides);
    }

    public function test_creating_course_assigns_authenticated_user_and_ignores_spoofed_user_id(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $response = $this->actingAs($userA)->post(
            route('courses.store'),
            $this->coursePayload(['user_id' => $userB->id])
        );

        $response->assertRedirect(route('courses.index'));

        $course = Course::where('name', 'Full-Stack Laravel')->firstOrFail();
        $this->assertSame($userA->id, $course->user_id);
        $this->assertTrue($course->user->is($userA));
        $this->assertTrue($userA->courses->contains($course));
    }

    public function test_regular_user_only_sees_own_courses_in_listing(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $userA->courses()->create($this->coursePayload(['name' => 'User A Course']));
        $userB->courses()->create($this->coursePayload(['name' => 'User B Secret Course']));

        $response = $this->actingAs($userA)->get(route('courses.index'));

        $response->assertStatus(200);
        $response->assertSee('User A Course');
        $response->assertDontSee('User B Secret Course');
    }

    public function test_user_a_can_manage_own_course_but_cannot_change_ownership(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $course = $userA->courses()->create($this->coursePayload(['name' => 'Original Title']));

        $this->actingAs($userA)->get(route('courses.show', $course))->assertStatus(200);
        $this->actingAs($userA)->get(route('courses.edit', $course))->assertStatus(200);

        $this->actingAs($userA)->put(
            route('courses.update', $course),
            $this->coursePayload(['name' => 'Updated Title', 'user_id' => $userB->id])
        )->assertRedirect(route('courses.index'));

        $course->refresh();
        $this->assertSame('Updated Title', $course->name);
        $this->assertSame($userA->id, $course->user_id);

        $this->actingAs($userA)->delete(route('courses.destroy', $course))
            ->assertRedirect(route('courses.index'));
        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_user_a_cannot_view_edit_update_or_delete_user_bs_course(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $courseB = $userB->courses()->create($this->coursePayload(['name' => 'User B Course']));

        $this->actingAs($userA)->get(route('courses.show', $courseB))->assertForbidden();
        $this->actingAs($userA)->get(route('courses.edit', $courseB))->assertForbidden();
        $this->actingAs($userA)->put(
            route('courses.update', $courseB),
            $this->coursePayload(['name' => 'Tampered'])
        )->assertForbidden();
        $this->actingAs($userA)->delete(route('courses.destroy', $courseB))->assertForbidden();

        $this->assertDatabaseHas('courses', [
            'id' => $courseB->id,
            'name' => 'User B Course',
            'user_id' => $userB->id,
        ]);
    }

    public function test_admin_can_view_all_courses_and_manage_any_users_course(): void
    {
        $admin = User::factory()->admin()->create();
        $userA = User::factory()->create(['name' => 'Owner One']);
        $userB = User::factory()->create(['name' => 'Owner Two']);

        $courseA = $userA->courses()->create($this->coursePayload(['name' => 'Course Alpha']));
        $courseB = $userB->courses()->create($this->coursePayload(['name' => 'Course Beta']));

        $indexResponse = $this->actingAs($admin)->get(route('courses.index'));
        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Course Alpha');
        $indexResponse->assertSee('Course Beta');
        $indexResponse->assertSee('Owner One');
        $indexResponse->assertSee('Owner Two');

        $this->actingAs($admin)->get(route('courses.show', $courseB))->assertStatus(200);
        $this->actingAs($admin)->get(route('courses.edit', $courseB))->assertStatus(200);

        $this->actingAs($admin)->put(
            route('courses.update', $courseB),
            $this->coursePayload(['name' => 'Admin Updated Beta'])
        )->assertRedirect(route('courses.index'));

        $this->assertDatabaseHas('courses', [
            'id' => $courseB->id,
            'name' => 'Admin Updated Beta',
        ]);

        $this->actingAs($admin)->delete(route('courses.destroy', $courseA))
            ->assertRedirect(route('courses.index'));
        $this->assertDatabaseMissing('courses', ['id' => $courseA->id]);
    }

    public function test_students_remain_shared_resources_across_authenticated_users(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $this->actingAs($userA)->post(route('students.store'), [
            'name' => 'Shared Student',
            'email' => 'shared.student@example.com',
            'phone' => '+44 7700 900123',
            'address' => '10 Downing Street',
            'date_of_birth' => '2001-05-14',
        ])->assertRedirect(route('students.index'));

        $student = Student::where('email', 'shared.student@example.com')->firstOrFail();

        // User B can access the students listing and load/view/edit/delete the shared student
        $this->actingAs($userB)->get(route('students.index'))
            ->assertStatus(200)
            ->assertDontSee('Shared Student');

        $this->actingAs($userB)->getJson(route('students.data'))
            ->assertStatus(200)
            ->assertJsonFragment(['email' => 'shared.student@example.com']);

        $this->actingAs($userB)->get(route('students.show', $student))->assertStatus(200);
        $this->actingAs($userB)->get(route('students.edit', $student))->assertStatus(200);

        $this->actingAs($userB)->put(route('students.update', $student), [
            'name' => 'Updated Shared Student',
            'email' => 'shared.student@example.com',
            'phone' => '+44 7700 900999',
            'address' => '20 Baker Street',
            'date_of_birth' => '2001-05-14',
        ])->assertRedirect(route('students.index'));

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Updated Shared Student',
        ]);

        $this->actingAs($userB)->delete(route('students.destroy', $student))
            ->assertRedirect(route('students.index'));
        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }
}
