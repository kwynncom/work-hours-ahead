<?php

require_once('/opt/kwynn/kwutils.php');

interface hoursIntf {
    const host = 'localhost';
    const port = 8000;
    const PRIVATEdir = '/var/kwynn/hours/';
    const glob     = self::PRIVATEdir . '*.ods';
}