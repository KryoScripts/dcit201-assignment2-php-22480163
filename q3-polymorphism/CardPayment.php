<?php

# Name: Egyir, Samuela Akosua Twumwaa

# ID: 22480163

# Q3: Polymorphism

declare(strict_types = 1);

require_once "PaymentMethod.php";

class CardPayment implements PaymentMethod {
    private string $cardNumber;

    public function __construct( string $cardNumber ) {
        $this->cardNumber = $cardNumber;
    }

    public function getName(): string {
        return "Card Payment (****" . substr($this->cardNumber, -4) . "****)";
    }

    public function getFee(float $amount): float {
        return $amount * 0.025;
    }
}