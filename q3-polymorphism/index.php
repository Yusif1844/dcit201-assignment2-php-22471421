<?php
declare(strict_types=1);

// Name: Abdul Samed Yusif
// Student ID: 22471421
// Question 3: Polymorphism - Test Program

require_once 'Network.php';
require_once 'PaymentMethod.php';
require_once 'MobileMoney.php';
require_once 'CardPayment.php';
require_once 'CashPayment.php';
require_once 'BankTransfer.php';

// Checkout function
function checkout(PaymentMethod $method, float $amount): string
{
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf(
        "Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f",
        $amount,
        $method->getName(),
        $fee,
        $total
    );
}

// Create payment methods
$payments = [
    new MobileMoney(Network::MTN, "0241234567"),
    new CardPayment("1234567890123456"),
    new CashPayment(),
    new BankTransfer("GCB Bank")
];

// Process payments
echo "===== CHECKOUT PAYMENTS =====\n";

$totalFees = 0.0;

foreach ($payments as $payment) {
    echo checkout($payment, 200.00) . "\n";
    $totalFees += $payment->getFee(200.00);
}

// Display total fees
echo "\n===== TOTAL FEES =====\n";
echo "Total fees collected: GHS " . number_format($totalFees, 2) . "\n";

// Test invalid mobile money number
echo "\n===== TESTING INVALID PHONE NUMBER =====\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, "12345");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\n===== END OF TESTING =====\n";
