<?php

# Name: Egyir, Samuela Akosua Twumwaa

# ID: 22480163

# Q4: Polymorphism


declare(strict_types = 1);

require_once "ReportExporter.php";

class CsvExporter extends ReportExporter {

    public function getFileExtension(): string {
        return "csv";
    }

    protected function formatHeader(array $columns): string {
        return implode(",", $columns);
    }

    protected function formatRow(array $row): string {
        return implode(",", array_values($row));
    }

    protected function formatFooter(int $count): string {
        return "Records: " . $count . "," . $this->stamp($this->date);
    }
}