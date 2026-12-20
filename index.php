<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\CarRental;
use App\Delivery;

$rental = new CarRental('2026-12-20', '2026-12-23', 2500.0);
echo "Итого за аренду: " . $rental->getTotalPrice() . PHP_EOL;

$delivery = new Delivery('2026-12-20 10:00:00', '2026-12-20 12:00:00', '2026-12-20 12:30:00');
echo "Опоздание (мин): " . $delivery->getDelayMinutes() . PHP_EOL;
