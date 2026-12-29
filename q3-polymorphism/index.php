<?php

# Name: Egyir, Samuela Akosua Twumwaa

# ID: 22480163

# Q3: Polymorphism


declare(strict_types = 1);

require_once "Network.php";
require_once "PaymentMethod.php";
require_once "MobileMoney.php";
require_once "CardPayment.php";
require_once "CashPayment.php";
require_once "BankTransfer.php";


# Checkout Function
function checkout(PaymentMethod $method, float $amount): string {
    $fee = $method->getFee($amount);
    $total = $amount + $fee;

    return sprintf("Amount: GHS %.2f | Method: %s | Fee: GHS %.2f | Total: GHS %.2f", $amount, $method->getName(), $fee, $total);
}


# Creating payment methods
$payments = [new MobileMoney(Network::MTN, "024123765"), new CardPayment("GC25436749876"), new CashPayment(), new BankTransfer("GCB Bank")];

echo "=== CHECKOUT TESTS ===\n";

$totalFees = 0.0;
foreach ($payments as $payment) {
    echo checkout($payment, 200.00) . "\n";
    $totalFees += $payment->getFee(200.00);
}

 echo "\nTotal Fees: " . number_format($totalFees, 2) . "\n";


# Invalid mobile money phone number
echo "\n=== INVALID MOBILE MONEY NUMBER TEST ===\n";

try {
    $invalidPayment = new MobileMoney(Network::MTN, "0241");
}
catch (InvalidArgumentException $e) {
    echo "Invalid number provided: " . $e->getMessage() . "\n";
}