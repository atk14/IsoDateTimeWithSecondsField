<?php
/**
 * Prijima datum a cas ve formatu 2011-01-22 21:22:33.
 * Pokud prijme jenom datum, vrati i cas: 2011-01-22 -> 2011-01-22 00:00:00
 */
class IsoDateTimeWithSecondsField extends CharField{
	function __construct($options = array()){
		$options = array_merge(array(
			"null_empty_output" => true,
		),$options);

		parent::__construct($options);
	}

	function clean($value){
		list($err,$value) = parent::clean($value);
		if(isset($err) || !isset($value)){ return array($err,$value); }

		$time = strtotime($value);
		if(
			$value!=date("Y-m-d",$time) &&
			$value!=date("Y-m-d H:i",$time) &&
			$value!=date("Y-m-d H:i:s",$time)
		){
			return array(_("Ensure that this value is a valid date and time in ISO format (YYYY-mm-dd HH:ii:ss)"),null);
		}

		$date = date("Y-m-d H:i:s",$time);

		return array(null,$date);
	}
}
