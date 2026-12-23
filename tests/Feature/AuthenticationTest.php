<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_is_publicly_accessible_and_shows_guest_navbar(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Register');
        $response->assertSee('Login');
        $response->assertDontSee('Logout');
    }

    public function test_user_can_register_successfully_and_is_logged_in_with_user_role(): void
    {
        $response = $this->post('/register', [
            'name' => 'Alice Learner',
            'email' => 'alice@example.com',
            'password' => 'SecretPass123!',
            'password_confirmation' => 'SecretPass123!',
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertAuthenticated();

        $user = User::where('email', 'alice@example.com')->firstOrFail();
        $this->assertSame('Alice Learner', $user->name);
        $this->assertSame('user', $user->role);
        $this->assertNotSame('SecretPass123!', $user->password);
        $this->assertTrue(Hash::check('SecretPass123!', $user->password));
    }

    public function test_registration_validates_required_and_confirmed_fields(): void
    {
        $response = $this->from(route('register'))->post('/register', [
            'name' => '',
            'email' => 'not-an-email',
            'password' => 'short',
            'password_confirmation' => 'different',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors(['name', 'email', 'password']);
        $this->assertGuest();
    }

    public function test_duplicate_email_registration_is_rejected(): void
    {
        User::factory()->create(['email' => 'duplicate@example.com']);

        $response = $this->from(route('register'))->post('/register', [
            'name' => 'Second User',
            'email' => 'duplicate@example.com',
            'password' => 'SecretPass123!',
            'password_confirmation' => 'SecretPass123!',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHasErrors(['email']);
        $this->assertSame(1, User::where('email', 'duplicate@example.com')->count());
        $this->assertGuest();
    }

    public function test_user_cannot_assign_admin_role_during_registration(): void
    {
        $response = $this->post('/register', [
            'name' => 'Sneaky User',
            'email' => 'sneaky@example.com',
            'password' => 'SecretPass123!',
            'password_confirmation' => 'SecretPass123!',
            'role' => 'admin',
        ]);

        $response->assertRedirect(route('courses.index'));

        $user = User::where('email', 'sneaky@example.com')->firstOrFail();
        $this->assertSame('user', $user->role);
    }

    public function test_user_can_login_and_session_id_is_regenerated(): void
    {
        $user = User::factory()->create([
            'email' => 'bob@example.com',
            'password' => Hash::make('SecretPass123!'),
            'role' => 'user',
        ]);

        $this->get(route('login'))->assertStatus(200);
        $previousSessionId = session()->getId();

        $response = $this->post('/login', [
            'email' => 'bob@example.com',
            'password' => 'SecretPass123!',
        ]);

        $response->assertRedirect(route('courses.index'));
        $this->assertAuthenticatedAs($user);
        $this->assertNotSame($previousSessionId, session()->getId());
    }

    public function test_invalid_login_credentials_are_rejected(): void
    {
        User::factory()->create([
            'email' => 'bob@example.com',
            'password' => Hash::make('SecretPass123!'),
        ]);

        $response = $this->from(route('login'))->post('/login', [
            'email' => 'bob@example.com',
            'password' => 'WrongPassword!',
        ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHasErrors(['email']);
        $this->assertGuest();
    }

    public function test_protected_routes_are_inaccessible_without_authentication(): void
    {
        $owner = User::factory()->create();
        $course = $owner->courses()->create([
            'name' => 'Laravel Security',
            'description' => 'Gates and auth',
            'duration' => 4,
            'fee' => 199.99,
            'difficulty' => 'Medium',
            'is_active' => true,
        ]);
        $student = Student::create([
            'name' => 'Jane Student',
            'email' => 'jane.student@example.com',
        ]);

        $this->get(route('courses.index'))->assertRedirect(route('login'));
        $this->get(route('courses.create'))->assertRedirect(route('login'));
        $this->post(route('courses.store'), [])->assertRedirect(route('login'));
        $this->get(route('courses.show', $course))->assertRedirect(route('login'));
        $this->get(route('courses.edit', $course))->assertRedirect(route('login'));
        $this->put(route('courses.update', $course), [])->assertRedirect(route('login'));
        $this->delete(route('courses.destroy', $course))->assertRedirect(route('login'));

        $this->get(route('students.index'))->assertRedirect(route('login'));
        $this->get(route('students.create'))->assertRedirect(route('login'));
        $this->post(route('students.store'), [])->assertRedirect(route('login'));
        $this->get(route('students.show', $student))->assertRedirect(route('login'));
        $this->get(route('students.edit', $student))->assertRedirect(route('login'));
        $this->put(route('students.update', $student), [])->assertRedirect(route('login'));
        $this->delete(route('students.destroy', $student))->assertRedirect(route('login'));

        $this->post(route('logout'))->assertRedirect(route('login'));
    }

    public function test_authenticated_user_sees_authenticated_navbar_and_can_logout(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $homeResponse = $this->get('/');
        $homeResponse->assertStatus(200);
        $homeResponse->assertSee('Courses');
        $homeResponse->assertSee('Students');
        $homeResponse->assertSee('Logout');
        $homeResponse->assertDontSee('>Login<', false);

        // Guest middleware should redirect authenticated users away from login/register
        $this->get(route('login'))->assertRedirect(route('home'));
        $this->get(route('register'))->assertRedirect(route('home'));

        $oldToken = session()->token();
        $oldSessionId = session()->getId();

        $logoutResponse = $this->post(route('logout'));

        $logoutResponse->assertRedirect(route('login'));
        $this->assertGuest();
        $this->assertNotSame($oldSessionId, session()->getId());
        $this->assertNotSame($oldToken, session()->token());
    }

    public function test_admin_seeder_creates_single_admin_account_with_hashed_password(): void
    {
        $this->seed(AdminSeeder::class);
        $this->seed(AdminSeeder::class);

        $this->assertSame(1, User::where('email', 'admin@example.com')->count());

        $admin = User::where('email', 'admin@example.com')->firstOrFail();
        $this->assertSame('Admin', $admin->name);
        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('Admin@123', $admin->password));

        $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'Admin@123',
        ])->assertRedirect(route('courses.index'));

        $this->assertAuthenticatedAs($admin);
    }
}
