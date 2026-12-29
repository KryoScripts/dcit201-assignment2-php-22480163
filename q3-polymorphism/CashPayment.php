<?php

# Name: Egyir, Samuela Akosua Twumwaa

# ID: 22480163

# Q3: Polymorphism

declare(strict_types = 1);

require_once "PaymentMethod.php";

class CashPayment implements PaymentMethod {

    public function getName(): string {
        return "Cash Payment";
    }

    public function getFee(float $amount): float {
        return 0.0;
    }
}