<?php

# Name: Egyir, Samuela Akosua Twumwaa

# ID: 22480163

# Q4: Abstraction


declare(strict_types = 1);

require_once "Exporter.php";
require_once "Timestampable.php";

abstract class ReportExporter implements Exportable {
    use Timestampable;

    protected string $title;
    protected string $date;

    public function __construct(string $title, string $date) {
        $this->title = $title;
        $this->date = $date;
    }

    # Abstract methods
    abstract protected function formatHeader(array $columns): string;
    abstract protected function formatRow(array $row): string;
    abstract protected function formatFooter(int $count): string {
        return "Records: " . $count . " | " . $this->stamp($this->date);
    }

    final public function export(array $rows): string {
        $output = [];
        $columns = [];

        if(count($rows) > 0) {
            $columns = array_keys($rows[0]);
        }
        $output[] = $this->formatHeader($columns);

        foreach($rows as $row) {
            $output[] = $this->formatRow($row);
        }

        $output[] = $this->formatFooter(count($rows));

        return implode("\n", $output);
    }
}