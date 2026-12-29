<?php

# Name: Egyir, Samuela Akosua Twumwaa

# ID: 22480163

# Q4: Abstraction


declare(strict_types = 1);

trait Timestampable {
    public function stamp(string $date): string {
        return "Generated on" . $date;
    }
}
