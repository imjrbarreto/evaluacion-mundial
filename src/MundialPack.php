<?php declare(strict_types=1);

require_once __DIR__ . '/Equipo.php';

class MundialPack {
  private array $equipos;

  public function __construct(array $equipos) {
    $this->equipos = $equipos;
  }

  public function tiempoSinGanar(): string {
    $tiempo = 2026;
    $equipoSinGanar = '';
    
    foreach ($this->equipos as $equipo) {
      if($equipo->ultimoMundialGanado <= $tiempo) {
        $tiempo = $equipo->ultimoMundialGanado;
        $equipoSinGanar = $equipo->nombre;
      }
    }

    return $equipoSinGanar;
  }

  public function listaDeCampeones() {
    usort($this->equipos, function($a, $b) {
      return $b->mundialesGanados <=> $a->mundialesGanados;
    });
    return $this->equipos;
  }
}

function equiposConMundialesGanados(array $equipos) {  
  usort($equipos, function ($a, $b) {
    return $b->mundialesGanados <=> $a->mundialesGanados;
  });
  return $equipos;
}
