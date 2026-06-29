<?php declare(strict_types=1);

// item 1:
function tiempoSinGanarMundial(array $equipos): string {
  $tiempoSinGanar = 2026;
  $equipoConMasTiempoSinGanar = '';
  
  foreach ($equipos as $equipo) {
    if($equipo->ultimoMundialGanado <= $tiempoSinGanar) {
      $equipoConMasTiempoSinGanar = $equipo->nombre;
    }
  }
  // echo "Equipo con mas tiempo sin ganar un mundial: " . PHP_EOL;
  return $equipoConMasTiempoSinGanar;
}

// item 2:
function equiposConMundialesGanados(array $equipos) {  
  usort($equipos, function ($a, $b) {
    return $b->mundialesGanados <=> $a->mundialesGanados;
  });

  // echo "Lista de equipos con mundiales ganados: " . PHP_EOL;
  
  // foreach($equipos as $equipo) {
  //   echo "Equipo: {$equipo->nombre} - Mundiales Ganados: {$equipo->mundialesGanados} ". PHP_EOL;
  // }
  return $equipos;
}