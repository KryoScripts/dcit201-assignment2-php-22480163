<?php

# Name: Egyir, Samuela Akosua Twumwaa

# ID: 22480163

# Q2: Inheritance

declare(strict_types = 1);

require_once "Product.php";

class FoodItem extends Product {
    private string $expiryDate;

    public function __construct(string $name, float $price, string $sku, string $expiryDate) {
        parent::__construct($name, $price, $sku);

        $date = DateTime::createFromFormat('Y-m-d', $expiryDate);

        if(!$date || $date->format('Y-m-d') !== $expiryDate) {
            throw new InvalidArgumentException('Expiry date must be in Y-m-d format!');
        }
        $this->expiryDate = $expiryDate;
    }

    # To check for expired food
    public function isExpired(string $today): bool {
        return $this->expiryDate < $today;
    }


    # Getting summary with expiry date included
    public function getSummary(): string {
        return parent::getSummary()
            . " | Expiry Date: " . $this->expiryDate;
    }
}


