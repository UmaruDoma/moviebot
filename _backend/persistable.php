<?php

class persistable {

	protected static $link ;
	public static function openDatabase ()
	{
		persistable::$link = mysql_connect("localhost","movierobot","movierobot") or die ("keine verbindung");
		mysql_select_db("movierobot") or die ("keine db");
	}

	public static function closeDatabase ($link)
	{
		mysql_close(persistable::$link);
	}
	public static function washNameForDB_ ($text)
	{
		$erg = str_replace("'", " ", $text);
		$erg = str_replace("'\"", " ", $erg);
		return $erg;
	}

}

?>