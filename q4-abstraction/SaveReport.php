<?php

# Name: Egyir, Samuela Akosua Twumwaa

# ID: 22480163

# Q4: Abstraction


declare(strict_types = 1);

require_once "Exportable.php";

function saveReport (Exportable $e, array $rows, string $basename): string {

    #Output Folder
    $folder = __DIR__ . "/output";

    # To create a folder if there is none
    if(!is_dir($folder)) {
        mkdir($folder, 0777, true);
    }

    # Getting the file extension
    $extension = $e->getFileExtension();

    # Creating a file path
    $filename = basename($basename) . "." . $extension;
    $fullPath = $folder . "/" . $filename;

    # Saving a report
    file_put_contents($fullPath, $e->export($rows));

    return "output/" . $filename;
}
