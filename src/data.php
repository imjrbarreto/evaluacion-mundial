<?php declare(strict_types=1);

require_once __DIR__ . '/Equipo.php';

$mundial2006 = new Mundial('Alemania', 2006);
$mundial2010 = new Mundial('Sudafrica', 2010);
$mundial2014 = new Mundial('Brasil', 2014);
$mundial2022 = new Mundial('Qatar', 2022);

$espana = new Equipo('Espana', 1, $mundial2010, 'Iniesta', Continente::EUROPA);
$argentina = new Equipo('Argentina', 3, $mundial2022, 'Messi', Continente::AMERICA);
$sudafrica = new Equipo('Sudafrica', 0, new Mundial(null, null), 'Kalel', Continente::AFRICA);
$italia = new Equipo('Italia', 3, $mundial2006, 'Buffon', Continente::EUROPA);
$alemania = new Equipo('Alemania', 4, $mundial2014, 'Klose', Continente::EUROPA);

$equipos = [$espana, $argentina, $sudafrica, $italia, $alemania];