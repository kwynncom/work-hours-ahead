<?php

require_once(__DIR__ . '/../utils/arr.php');
require_once('utilsw.php');

class odsDo10Cl {

    public readonly string $ht;

    private function __construct() {
	$o = new odsFirstSheetCl();
	$this->do10($o->hours);
    }

    private function getUnsuppressed(array $ain) : array {


	$supa = $this->getSupLow();
	if (!$supa) return $ain;

	$ret = [];
	foreach($ain as $r) {
	    if (!in_array(kw_hours_privateProjectName(strtolower($r['project'])), $supa)) $ret[$r['project']] = $r;
	} unset($ain);

	return $ret;
    }

    private function getSupLow() : array {
	$ret = [];

	if (!defined('KW_HOURS_SUPPRESS')) return $ret;
	$supa = KW_HOURS_SUPPRESS;
	if (!$supa || !is_array($supa)) return $ret;

	foreach($supa as $name) {
	    $ret[] = strtolower(kw_hours_privateProjectName($name));
	}

	return $ret;
    }

    private function do10(array $ain) {

	$af = $this->getUnsuppressed($ain); unset($ain);

	kwnull();
	
	uasort($af, function($a, $b) { 
	    return $a['earnedTo'] <=> $b['earnedTo']; 
	});

	$a = $af; unset($af);
	ob_start();
	require_once('T10.php');
	$ht = ob_get_clean();
	return $this->ht = $ht;
    }

    public static function getHT() : string {
	$o = new self();
	return $o->ht;
    }
}

