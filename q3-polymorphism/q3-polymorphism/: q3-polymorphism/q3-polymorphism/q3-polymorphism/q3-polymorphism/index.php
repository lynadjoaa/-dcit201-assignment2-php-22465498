<?php
declare(strict_types=1);

// Name: Marilyn Dziedzorm Ayitey
// Student ID: 22465498
// Question 3: Polymorphism

require_once __DIR__ . '/Network.php';
require_once __DIR__ . '/PaymentMethod.php';
require_once __DIR__ . '/MobileMoney.php';
require_once __DIR__ . '/CardPayment.php';
require_once __DIR__ . '/CashPayment.php';
require_once __DIR__ . '/BankTransfer.php';

function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "%s | Amount: GHS %.2f | Fee: GHS %.2f | Total: GHS %.2f",
        $method->getName(),
        $amount,
        $fee,
        $total
    );
}

echo "===== PAYMENT METHODS =====" . PHP_EOL;

$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567812345678"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, 200.00) . PHP_EOL;
    $totalFees += $payment->getFee(200.00);
}

echo PHP_EOL . "Total fees: GHS ";
echo number_format($totalFees, 2) . PHP_EOL;

echo PHP_EOL . "===== INVALID PHONE NUMBER TEST =====" . PHP_EOL;

try {
    $invalidPayment = new MobileMoney(
        Network::MTN,
        "12345"
    );
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}

echo PHP_EOL . "===== TEST COMPLETE =====" . PHP_EOL;
