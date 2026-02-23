<?php

echo "Starting WC Tool \n";
echo "... \n";

$textFile = $argv[1];

if (is_file(filename: $textFile) && is_readable(filename: $textFile)) {
    echo "Reading File: {$textFile} \n";

    $fileSize = filesize(filename: $textFile);

    echo "File size: {$fileSize} bytes \n";
} else {
    echo "Unable to access the file. \n Verify if input was correct.";
}

