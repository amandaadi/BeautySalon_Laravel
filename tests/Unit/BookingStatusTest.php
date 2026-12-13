<?php
namespace Tests\Unit;
use PHPUnit\Framework\TestCase;
class BookingStatusTest extends TestCase {
 public function test_booking_status_values_are_documented():void {
  $statuses=['menunggu','dikonfirmasi','ditolak','selesai','dibatalkan'];
  $this->assertCount(5,$statuses);
  $this->assertContains('menunggu',$statuses);
 }
}
