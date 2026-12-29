<?php

# Name: Egyir, Samuela Akosua Twumwaa

# ID: 22480163

# Q3: Polymorphism

declare(strict_types = 1);

interface PaymentMethod {
    public function getName(): string;

    public function getFee(float $amount): float;
}
