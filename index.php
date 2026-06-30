<?php declare(strict_types=1);

require_once __DIR__ . '/src/data.php';
require_once __DIR__ . '/src/MundialPack.php';


$mundialPack = new MundialPack($equipos);
echo "Equipo con mas tiempo sin ganar un mundial: " . PHP_EOL;
echo $mundialPack->tiempoSinGanar() . PHP_EOL;
echo PHP_EOL;


echo "Lista de equipos con mundiales ganados: " . PHP_EOL;
foreach($mundialPack->listaDeCampeones() as $lista) {
  echo "Equipo: {$lista->nombre} - Mundiales Ganados: {$lista->mundialesGanados}". PHP_EOL;
}
