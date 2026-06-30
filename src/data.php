<?php declare(strict_types=1);

require_once __DIR__ . '/Equipo.php';

$espana = new Equipo('Espana', 1, 2010, 'Iniesta', Continente::EUROPA);
$argentina = new Equipo('Argentina', 3, 2022, 'Messi', Continente::AMERICA);
$sudafrica = new Equipo('Sudafrica', 0, null, 'Kalel', Continente::AFRICA);
$italia = new Equipo('Italia', 3, 2006, 'Buffon', Continente::EUROPA);
$alemania = new Equipo('Alemania', 4, 2014, 'Klose', Continente::EUROPA);

$equipos = [$espana, $argentina, $sudafrica, $italia, $alemania];