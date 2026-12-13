<?php
namespace Tests\Feature;
use Tests\TestCase;
class HomePageTest extends TestCase {
 public function test_home_page_is_accessible():void {$this->get('/')->assertOk()->assertSee('BeautySalon');}
 public function test_service_page_is_accessible():void {$this->get('/layanan')->assertOk()->assertSee('Daftar Layanan');}
}
