<?php declare(strict_types=1);

// item 1:
function tiempoSinGanarMundial(array $equipos): string {
  $tiempoSinGanar = 2026;
  $equipoConMasTiempoSinGanar = '';
  
  foreach ($equipos as $equipo) {
    if($equipo->ultimoMundialGanado->getFecha() <= $tiempoSinGanar) {
      $tiempoSinGanar = $equipo->ultimoMundialGanado->getFecha();
      $equipoConMasTiempoSinGanar = $equipo->nombre;
    }
  }

  return $equipoConMasTiempoSinGanar;
}

// item 2:
function equiposConMundialesGanados(array $equipos) {  
  usort($equipos, function ($a, $b) {
    return $b->mundialesGanados <=> $a->mundialesGanados;
  });
  
  return $equipos;
}