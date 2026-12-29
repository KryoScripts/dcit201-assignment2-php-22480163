<?php

# Name: Egyir, Samuela Akosua Twumwaa

# ID: 22480163

# Q4: Abstraction

declare(strict_types = 1);

interface Exportable {
    public function export(array $rows): string;

    public function getFileExtension(): string;
}
