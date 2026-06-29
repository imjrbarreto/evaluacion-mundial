<?php declare(strict_types=1);

require_once __DIR__ . '/src/utils.php';
require_once __DIR__ . '/src/data.php';


// item 1
$equipoConMasTiempoSinGanar = tiempoSinGanarMundial($equipos);
echo "Equipo con mas tiempo sin ganar un mundial: " . PHP_EOL;
echo $equipoConMasTiempoSinGanar . PHP_EOL . PHP_EOL;

// item 2
$equiposOrdenados = equiposConMundialesGanados($equipos);
echo "Lista de equipos con mundiales ganados: " . PHP_EOL;
foreach($equiposOrdenados as $equipo) {
  echo "Equipo: {$equipo->nombre} - Mundiales Ganados: {$equipo->mundialesGanados} - {$equipo->ultimoMundialGanado->getFecha()}". PHP_EOL;
}