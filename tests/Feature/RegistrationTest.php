<?php
namespace Tests\Feature;
use Tests\TestCase;use Illuminate\Foundation\Testing\RefreshDatabase;use App\Models\User;
class RegistrationTest extends TestCase {
 use RefreshDatabase;
 public function test_customer_can_register():void {
  $this->post('/register',['nama'=>'Pelanggan Test','email'=>'test@example.com','no_hp'=>'08123456789','password'=>'password123','password_confirmation'=>'password123'])->assertRedirect('/');
  $this->assertDatabaseHas('pengguna',['email'=>'test@example.com','role'=>'pelanggan']);
 }
}
