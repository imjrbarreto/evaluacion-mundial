<?php declare(strict_types=1);

require_once __DIR__ . '/Equipo.php';

$espana = new Equipo('Espana', 1, 2010, 'Iniesta', Continente::Europa);
$argentina = new Equipo('Argentina', 3, 2022, 'Messi', Continente::America);
$italia = new Equipo('Italia', 3, 2006, 'Buffon', Continente::Europa);
$alemania = new Equipo('Alemania', 4, 2014, 'Klose', Continente::Europa);
$sudafrica = new Equipo('Sudafrica', 0, null, 'Kalel', Continente::Africa);

$equipos = [$espana, $argentina, $italia, $alemania, $sudafrica];