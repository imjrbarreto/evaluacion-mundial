<?php declare(strict_types=1);

require_once('./src/Equipo.php');

$espana = new Equipo('Espana', 1, 2010, 'Iniesta', Continente::Europa);
$argentina = new Equipo('Argentina', 3, 2022, 'Messi', Continente::America);
$italia = new Equipo('Italia', 3, 2006, 'Buffon', Continente::Europa);
$alemania = new Equipo('Alemania', 4, 2014, 'Klose', Continente::Europa);
$sudafrica = new Equipo('Sudafrica', null, null, 'Kalel', Continente::Africa);

$equipos = [$espana, $argentina, $italia, $alemania, $sudafrica];

// var_dump($equipos);

// item 1:
$tiempoSinGanar = 2026;
$equipoConMasTiempoSinGanar = '';

foreach ($equipos as $key => $equipo) {
  if($equipo->ultimoMundialGanado <= $tiempoSinGanar) {
    $equipoConMasTiempoSinGanar = $equipo->nombre;
  }
}

echo "Equipo con mas tiempo sin ganar un mundial: " . PHP_EOL;
echo $equipoConMasTiempoSinGanar . PHP_EOL;

// item 2:
usort($equipos, function ($a, $b) {
  return $b->mundialesGanados <=> $a->mundialesGanados;
});

echo "Lista de equipos con mundiales ganados: " . PHP_EOL;

foreach($equipos as $equipo) {
  echo "Equipo: {$equipo->nombre} - Mundiales Ganados: {$equipo->mundialesGanados} ". PHP_EOL;
}


