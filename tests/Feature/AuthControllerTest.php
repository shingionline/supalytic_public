<?php

namespace Tests\Feature;

use Faker\Factory;
use Tests\TestCase;
use App\Models\User;

class AuthControllerTest extends TestCase
{
    public function test_view_login_page()
    {
        $response = $this->withCookie('human', 'true')->get('/login');

        $response->assertSee('ajax-login');
    }

    public function test_incorrect_login()
    {
        $response = $this->post('/login-post', [
            'email' => 'fake@email.com',
        ]);

        $response->assertJson([
            'success' => false,
            'message' => 'Email not registered'
        ]);
    }

    public function test_correct_login()
    {
        $email = 'everardo48@yahoo.com';

        $response = $this->post('/login-post', [
            'email' => $email,
        ]);

        $response->assertJson([
            'success' => true,
            'message' => "<b>$email</b><br>Please check your email for login link"
        ]);
    }

    public function test_view_register_page()
    {
        $response = $this->withCookie('human', 'true')->get('/register');
        $response->assertSee('ajax-register');
    }

    public function test_register_with_invalid_email()
    {
        $response = $this->post('/register-post', [
            'name' => 'Shingirai',
            'surname' => 'Matsika',
            'email' => 'invalid-email'
        ]);

        $response->assertJson([
            'success' => false,
            'message' => 'Please enter a valid email address'
        ]);
    }

    public function test_register_with_existing_email()
    {
        $response = $this->post('/register-post', [
            'name' => 'Ali',
            'surname' => 'Wilderman',
            'email' => 'everardo48@yahoo.com'
        ]);

        $response->assertJson([
            'success' => false,
            'message' => 'Account already exists with this email'
        ]);
    }

    public function test_successful_register()
    {
        $number_of_users = User::count();

        $faker = Factory::create();
        $name = $faker->firstName;
        $surname = $faker->lastName;
        $email = $faker->email;

        $response = $this->post('/register-post', [
            'name' => $name,
            'surname' => $surname,
            'email' => $email
        ]);

        $response->assertJson([
            'success' => true,
            'message' => "<b>$email</b><br>Please check your email for login link"
        ]);

        $this->assertEquals($number_of_users + 1, User::count());
    }
}
