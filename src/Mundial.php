<?php declare(strict_types=1);

class Mundial {
  protected ?string $lugar = null;
  protected ?int $fecha = null;

  function __construct(?string $lugar, ?int $fecha) {
    $this->lugar = $lugar;
    $this->fecha = $fecha;
  }

  function getLugar() {
    return $this->lugar;
  }

  function getFecha() {
    return $this->fecha;
  }
}