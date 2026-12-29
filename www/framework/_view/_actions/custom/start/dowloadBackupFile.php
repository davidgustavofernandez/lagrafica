<?php

// require_once(dirname(__FILE__) . '/../../../../_lib/crypt/Class.Crypt.php');
// $_crypter = new Crypt();
require_once(dirname(__FILE__) . '/../../../../_lib/download/Class.Download.php');
require_once(dirname(__FILE__) . '/../../../../_lib/browser/Class.Browser.php');

$setExtPermitidas = array('.sql');
$setPathsPermitidos = array("../database_backups/");

if (empty($dfile) && empty($dpath)) {
    echo '---';
    exit();
}

$b = new Browser();
$retorno = $b->getBrowser();

$d = new Download();
$d->setFile($dfile);
$d->setFilePathRelated('');
$d->setFilePath($dpath);
$d->setBrowserType($retorno['browsertype']);
$d->setMimeType();
$d->setDownloadName($dfile);
$d->setExtPermitidas($setExtPermitidas);
$d->setPathsPermitidos($setPathsPermitidos);

echo $d->download();
