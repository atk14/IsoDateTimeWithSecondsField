<?php
/**
 * Accepts a date and time in the format 2011-01-22 21:22:33.
 * If only a date is given, fills in the time as well: 2011-01-22 -> 2011-01-22 00:00:00
 */
class IsoDateTimeWithSecondsField extends CharField{

	public $min_date;
	public $max_date;

	function __construct($options = array()){
		$options = array_merge(array(
			"null_empty_output" => true,
			"min_date" => null, // 2012-01-01
			"max_date" => null, // 2060-01-01
		),$options);

		$this->min_date = $options["min_date"];
		$this->max_date = $options["max_date"];

		parent::__construct($options);

		$this->update_messages(array(
			"min_date" => _("Date must not be older than %s"),
			"max_date" => _("Date must not be newer than %s"),
		));
	}

	function clean($value){
		list($err,$value) = parent::clean($value);
		if(isset($err) || !isset($value)){ return array($err,$value); }

		$time = strtotime($value);
		if(
			$value!=date("Y-m-d",$time) &&
			$value!=date("Y-m-d H:i",$time) &&
			$value!=date("Y-m-d H:i:s",$time) &&
			$value!=date("Y-m-d\TH:i",$time) &&
			$value!=date("Y-m-d\TH:i:s",$time)
		){
			return array(_("Ensure that this value is a valid date and time in ISO format (YYYY-mm-dd HH:ii:ss)"),null);
		}

		if($this->min_date && $time<strtotime($this->min_date)){
			return array(sprintf($this->messages["min_date"],$this->min_date),null);
		}

		if($this->max_date && $time>strtotime($this->max_date)){
			return array(sprintf($this->messages["max_date"],$this->max_date),null);
		}

		$date = date("Y-m-d H:i:s",$time);

		return array(null,$date);
	}
}
