<?php
// Name: Sachey Valikem Selorm, Student ID: 22474073, Question 3

declare(strict_types=1);

require_once 'Network.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';
require_once 'checkout.php';

$methods = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("4111111111111234"),
    new CashPayment(),
    new BankTransfer("GCB Bank"),
];

$totalFees = 0.0;

foreach ($methods as $method) {
    echo checkout($method, 200) . PHP_EOL;

    $totalFees += $method->getFee(200);
}

echo "Total fees: GHS " . number_format($totalFees, 2) . PHP_EOL;

try {
    new MobileMoney(Network::Telecel, "12345");
} catch (InvalidArgumentException $e) {
    echo "Caught: " . $e->getMessage() . PHP_EOL;
}
