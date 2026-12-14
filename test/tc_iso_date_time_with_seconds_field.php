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
}
