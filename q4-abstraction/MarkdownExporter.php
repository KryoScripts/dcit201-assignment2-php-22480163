<?php

# Name: Egyir, Samuela Akosua Twumwaa

# ID: 22480163

# Q4: Abstraction


declare(strict_types = 1);

require_once "ReportExporter.php";

class MarkdownExporter extends ReportExporter {

    public function getFileExtension(): string {
        return "md";
    }

    protected function formatHeader(array $columns): string {
        $header = "# " . $this->title . "\n\n";
        $header .= "| " . implode(" | ", $columns) . "|\n";
        $header .= "|";

        foreach ($columns as $column) {
            $header .= " --- |";
        }
        return $header;
    }

    protected function formatRow(array $row): string {
        return "| " . implode(" | ", array_values($row)) . "|";
    }

    protected function formatFooter(int $count): string {
        return "\n\n**Records:** " . $count . " | " . $this->stamp($this->date);
    }
}