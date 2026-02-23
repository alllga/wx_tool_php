<?php

echo "Starting WC Tool \n \n";

$textFile = end(array: $argv);
$textCommand = $argv[1];

function readBytes($fileName): void
{
    try {
        echo "Reading File: {$fileName} \n";
        $fileSize = filesize(filename: $fileName);

        echo "File size: {$fileSize} bytes \n";
    } catch (\Exception $e) {
        echo "Unknown file {$fileName}. Verify if input was correct.";
    }

}

function readLines($fileName): void
{
    try {
        $lines = file(filename: $fileName);
        echo "Reading File: {$fileName} \n";
        $lineCount = count(value: $lines);

        echo "Line count: {$lineCount} \n";
    } catch (\Exception $e) {
        echo "Unknown file {$fileName}. Verify if input was correct.";
    }

}

function readWords($fileName): void
{
    try {
        $lines = file(filename: $fileName);
        echo "Reading File: {$fileName} \n";

        $words = 0;
        foreach ($lines as $line) {
            $words += str_word_count(string: $line);
        }
        echo "Word count: {$words} \n";
    } catch (\Exception $e) {
        echo "Unknown file {$fileName}. Verify if input was correct.";
    }

}


try {
    $text = match ($textCommand) {
        "-c" => readBytes(fileName: $textFile),
        "-l" => readLines(fileName: $textFile),
        "-w" => readWords(fileName: $textFile),

    };
} catch (\UnhandledMatchError $e) {
    if ($textCommand == null || $textCommand == $textFile) {
        echo "No command given! \n";
    } else {
        echo "Unknown command {$textCommand} \n";
    }
} finally {
    echo "Done! \n";
}

