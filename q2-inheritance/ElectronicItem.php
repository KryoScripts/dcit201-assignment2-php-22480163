<?php

# Name: Egyir, Samuela Akosua Twumwaa

# ID: 22480163

# Q2: Inheritance

declare(strict_types=1);

require_once 'Product.php';

class ElectronicItem extends Product {
    protected int $warrantyMonths;

    public function __construct(string $name, float $price, string $sku, int $warrantyMonths) {
        parent::__construct($name, $price, $sku);
        $this->warrantyMonths = $warrantyMonths;
    }


    # Getting the summary with warranty included
    public function getSummary(): string {
        return parent::getSummary()
            . " | Warranty: " . $this->warrantyMonths;

    }
}


