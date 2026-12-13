<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class Workshop5SearchAndPaginationTest extends TestCase
{
    use RefreshDatabase;

    private function coursePayload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Laravel Fundamentals',
            'description' => 'Workshop 5 course description',
            'duration' => 6,
            'fee' => 299.00,
            'difficulty' => 'Medium',
            'is_active' => '1',
        ], $overrides);
    }

    public function test_unauthenticated_users_cannot_access_course_search_or_student_data(): void
    {
        $this->get(route('courses.search'))->assertRedirect(route('login'));
        $this->get(route('students.data'))->assertRedirect(route('login'));

        $this->getJson(route('courses.search'))->assertUnauthorized();
        $this->getJson(route('students.data'))->assertUnauthorized();
    }

    public function test_course_listing_renders_workshop5_search_elements(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('courses.index'));

        $response->assertStatus(200);
        $response->assertSee('id="course-search"', false);
        $response->assertSee('id="course-results"', false);
        $response->assertSee('searchCourses(', false);
        $response->assertSee('buildTableRow(', false);
        $response->assertSee('AbortController', false);
    }

    public function test_regular_user_can_search_only_their_own_courses(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $userA->courses()->create($this->coursePayload(['name' => 'Laravel Mastery']));
        $userA->courses()->create($this->coursePayload(['name' => 'Docker Basics']));
        $userB->courses()->create($this->coursePayload(['name' => 'Laravel Secret Admin Track']));

        $response = $this->actingAs($userA)
            ->getJson(route('courses.search', ['search' => 'laravel']));

        $response->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'Laravel Mastery'])
            ->assertJsonMissing(['name' => 'Docker Basics'])
            ->assertJsonMissing(['name' => 'Laravel Secret Admin Track']);
    }

    public function test_clearing_course_search_returns_all_permitted_courses(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        $userA->courses()->create($this->coursePayload(['name' => 'Course One']));
        $userA->courses()->create($this->coursePayload(['name' => 'Course Two']));
        $userB->courses()->create($this->coursePayload(['name' => 'Other User Course']));

        $response = $this->actingAs($userA)
            ->getJson(route('courses.search', ['search' => '']));

        $response->assertStatus(200)
            ->assertJsonCount(2)
            ->assertJsonFragment(['name' => 'Course One'])
            ->assertJsonFragment(['name' => 'Course Two'])
            ->assertJsonMissing(['name' => 'Other User Course']);
    }

    public function test_non_matching_course_search_returns_empty_json_array(): void
    {
        $user = User::factory()->create();
        $user->courses()->create($this->coursePayload(['name' => 'PHP Testing']));

        $response = $this->actingAs($user)
            ->getJson(route('courses.search', ['search' => 'nonexistent']));

        $response->assertStatus(200)
            ->assertExactJson([]);
    }

    public function test_admin_can_search_across_all_users_courses(): void
    {
        $admin = User::factory()->admin()->create();
        $userA = User::factory()->create(['name' => 'Alice Owner']);
        $userB = User::factory()->create(['name' => 'Bob Owner']);

        $userA->courses()->create($this->coursePayload(['name' => 'Laravel APIs']));
        $userB->courses()->create($this->coursePayload(['name' => 'Laravel Security']));
        $userB->courses()->create($this->coursePayload(['name' => 'Python Intro']));

        $response = $this->actingAs($admin)
            ->getJson(route('courses.search', ['search' => 'Laravel']));

        $response->assertStatus(200)
            ->assertJsonCount(2)
            ->assertJsonFragment(['name' => 'Laravel APIs'])
            ->assertJsonFragment(['name' => 'Laravel Security'])
            ->assertJsonFragment(['name' => 'Alice Owner'])
            ->assertJsonFragment(['name' => 'Bob Owner'])
            ->assertJsonMissing(['name' => 'Python Intro']);
    }

    public function test_course_search_validates_query_parameter(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->getJson(route('courses.search', ['search' => ['invalid']]))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['search']);
    }

    public function test_student_index_returns_view_only_without_loading_students(): void
    {
        $user = User::factory()->create();
        $student = Student::create([
            'name' => 'Zara Hidden From Blade',
            'email' => 'zara.hidden@example.com',
            'phone' => '+44 7700 900111',
        ]);

        $response = $this->actingAs($user)->get(route('students.index'));

        $response->assertStatus(200);
        $response->assertDontSee($student->name);
        $response->assertDontSee($student->email);
        $response->assertSee('id="student-search"', false);
        $response->assertSee('id="student-table-body"', false);
        $response->assertSee('id="student-previous"', false);
        $response->assertSee('id="student-next"', false);
        $response->assertSee('id="student-page"', false);
        $response->assertSee('loadStudents(', false);
        $response->assertSee('renderStudents(', false);
        $response->assertSee('updateStudentPagination(', false);
        $response->assertSee('AbortController', false);
    }

    public function test_student_data_endpoint_paginates_with_take_and_skip(): void
    {
        $user = User::factory()->create();

        for ($i = 1; $i <= 25; $i++) {
            Student::create([
                'name' => sprintf('Student %02d', $i),
                'email' => sprintf('student%02d@example.com', $i),
            ]);
        }

        $page1 = $this->actingAs($user)->getJson(route('students.data', ['page' => 1]));
        $page1->assertStatus(200)
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 3)
            ->assertJsonCount(10, 'students');

        $page2 = $this->actingAs($user)->getJson(route('students.data', ['page' => 2]));
        $page2->assertStatus(200)
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 3)
            ->assertJsonCount(10, 'students');

        $page3 = $this->actingAs($user)->getJson(route('students.data', ['page' => 3]));
        $page3->assertStatus(200)
            ->assertJsonPath('current_page', 3)
            ->assertJsonPath('last_page', 3)
            ->assertJsonCount(5, 'students');

        $page1Ids = collect($page1->json('students'))->pluck('id')->all();
        $page2Ids = collect($page2->json('students'))->pluck('id')->all();
        $page3Ids = collect($page3->json('students'))->pluck('id')->all();

        $this->assertEmpty(array_intersect($page1Ids, $page2Ids));
        $this->assertEmpty(array_intersect($page2Ids, $page3Ids));
        $this->assertCount(25, array_unique(array_merge($page1Ids, $page2Ids, $page3Ids)));
    }

    public function test_student_data_endpoint_searches_by_name_and_email_and_recalculates_pagination(): void
    {
        $user = User::factory()->create();

        for ($i = 1; $i <= 12; $i++) {
            Student::create([
                'name' => "John Learner {$i}",
                'email' => "john.learner{$i}@academy.test",
            ]);
        }

        Student::create([
            'name' => 'Mary Watson',
            'email' => 'john.alias@example.com',
        ]);

        Student::create([
            'name' => 'Unrelated Person',
            'email' => 'unrelated@example.com',
        ]);

        $searchPage1 = $this->actingAs($user)
            ->getJson(route('students.data', ['search' => 'john', 'page' => 1]));

        $searchPage1->assertStatus(200)
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2)
            ->assertJsonCount(10, 'students');

        $searchPage2 = $this->actingAs($user)
            ->getJson(route('students.data', ['search' => 'john', 'page' => 2]));

        $searchPage2->assertStatus(200)
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 2)
            ->assertJsonCount(3, 'students')
            ->assertJsonMissing(['name' => 'Unrelated Person']);
    }

    public function test_student_data_endpoint_handles_empty_results_and_validates_inputs(): void
    {
        $user = User::factory()->create();

        Student::create([
            'name' => 'Existing Student',
            'email' => 'existing@example.com',
        ]);

        $this->actingAs($user)
            ->getJson(route('students.data', ['search' => 'nobody', 'page' => 5]))
            ->assertStatus(200)
            ->assertJsonPath('students', [])
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1);

        $this->actingAs($user)
            ->getJson(route('students.data', ['page' => 0]))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['page']);

        $this->actingAs($user)
            ->getJson(route('students.data', ['search' => ['bad']]))
            ->assertStatus(422)
            ->assertJsonValidationErrors(['search']);
    }
}
