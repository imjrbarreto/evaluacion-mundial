<?php declare(strict_types=1);

require_once __DIR__ . '/Continente.php';
require_once __DIR__ . '/Mundial.php';

class Equipo {
  public string $nombre;
  public int $mundialesGanados;
  public ?Mundial $ultimoMundialGanado;
  public string $jugadorEstrella;
  public Continente $continente;

  public function __construct(string $nombre, int $mundialesGanados, ?Mundial $ultimoMundialGanado, string $jugadorEstrella, Continente $continente) {
    $this->nombre = $nombre;
    $this->mundialesGanados = $mundialesGanados;
    $this->ultimoMundialGanado = $ultimoMundialGanado;
    $this->jugadorEstrella = $jugadorEstrella;
    $this->continente = $continente;
  }
}