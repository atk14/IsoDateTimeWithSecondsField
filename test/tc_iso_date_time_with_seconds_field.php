<?php
class TcIsoDateTimeWithSecondsField extends TcBase {

	function test(){
		$this->field = new IsoDateTimeWithSecondsField();

		$value = $this->assertValid("2026-12-14");
		$this->assertEquals("2026-12-14 00:00:00",$value);

		$value = $this->assertValid("2026-12-14 21:22");
		$this->assertEquals("2026-12-14 21:22:00",$value);

		$value = $this->assertValid("2026-12-14 21:22:33");
		$this->assertEquals("2026-12-14 21:22:33",$value);

		$err_message = $this->assertInvalid("NONSENCE");
		$this->assertEquals("Ensure that this value is a valid date and time in ISO format (YYYY-mm-dd HH:ii:ss)",$err_message);
	}

	function test_accepts_t_separator(){
		$this->field = new IsoDateTimeWithSecondsField();

		$value = $this->assertValid("2026-12-14T21:22");
		$this->assertEquals("2026-12-14 21:22:00",$value);

		$value = $this->assertValid("2026-12-14T21:22:33");
		$this->assertEquals("2026-12-14 21:22:33",$value);
	}

	function test_min_date_and_max_date(){
		$this->field = new IsoDateTimeWithSecondsField(array(
			"min_date" => "2026-01-01",
			"max_date" => "2026-12-31 23:59:59",
		));

		$value = $this->assertValid("2026-06-15");
		$this->assertEquals("2026-06-15 00:00:00",$value);

		$value = $this->assertValid("2026-12-31 23:59:59");
		$this->assertEquals("2026-12-31 23:59:59",$value);

		$err_message = $this->assertInvalid("2025-12-31");
		$this->assertEquals("Date must not be older than 2026-01-01",$err_message);

		$err_message = $this->assertInvalid("2027-01-01");
		$this->assertEquals("Date must not be newer than 2026-12-31 23:59:59",$err_message);
	}

	function test_min_date_and_max_date_with_exact_time(){
		$this->field = new IsoDateTimeWithSecondsField(array(
			"min_date" => "2026-12-14 20:00:00",
			"max_date" => "2026-12-14 22:00:00",
		));

		$value = $this->assertValid("2026-12-14 20:00:00");
		$this->assertEquals("2026-12-14 20:00:00",$value);

		$value = $this->assertValid("2026-12-14 22:00:00");
		$this->assertEquals("2026-12-14 22:00:00",$value);

		$err_message = $this->assertInvalid("2026-12-14 19:59:59");
		$this->assertEquals("Date must not be older than 2026-12-14 20:00:00",$err_message);

		$err_message = $this->assertInvalid("2026-12-14 22:00:01");
		$this->assertEquals("Date must not be newer than 2026-12-14 22:00:00",$err_message);
	}
}
