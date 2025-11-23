<?php

// PHP readfile() Function
// The readfile() function reads a file and writes it to the output buffer.

$filename = 'webdictionary.txt';
if (file_exists($filename)) {
    echo readfile($filename);
} else {
    echo "File does not exist.";
}

// PHP File Open/Read/Close
// The fopen() function opens a file or URL.
// The fread() function reads a file.
// The fclose() function closes an open file pointer.

$filename = 'webdictionary.txt';
$file = fopen($filename, 'r') or die("Unable to open file!");
$content = fread($file, filesize($filename));
fclose($file);
echo $content;

// PHP Read Single Line - fgets()
// The fgets() function reads a single line from a file.
$filename = 'webdictionary.txt';
$file = fopen($filename, 'r') or die("Unable to open file!");
echo
fclose($file);

// PHP Check End-Of-File - feof()
// The feof() function checks if the "end-of-file" (EOF) has been reached.
$filename = 'webdictionary.txt';
$file = fopen($filename, 'r') or die("Unable to open file!");
while (!feof($file)) {
    echo fgets($file) . "<br>";
}
fclose($file);

// PHP Read Single Character - fgetc()
// The fgetc() function reads a single character from a file.
$filename = 'webdictionary.txt';
$file = fopen($filename, 'r') or die("Unable to open file!");
while (!feof($file)) {
    echo fgetc($file);
}
fclose($file);

// PHP Create File - fopen()
// The fopen() function creates a file if it does not exist.
$filename = 'newfile.txt';
$file = fopen($filename, 'w') or die("Unable to open file!");
fclose($file);

// PHP Write to File - fwrite()
// The fwrite() function writes to a file.
$filename = 'newfile.txt';
$file = fopen($filename, 'w') or die("Unable to open file!");
$txt = "Hello, World!\n";
fwrite($file, $txt);
$txt = "Welcome to PHP file handling.\n";
fwrite($file, $txt);
fclose($file);

// PHP Overwriting a File
// By default, the fopen() function with "w" mode will overwrite the file.
$filename = 'newfile.txt';
$file = fopen($filename, 'w') or die("Unable to open file!");
$txt = "This will overwrite the existing content.\n";
fwrite($file, $txt);
fclose($file);

// PHP Append to a File - append mode
// The "a" mode in fopen() function appends data to the end of the file.
$filename = 'newfile.txt';
$file = fopen($filename, 'a') or die("Unable to open file!");
$txt = "This will be appended to the file.\n";
fwrite($file, $txt);
fclose($file);

// Reading data from a file – fscanf()
// The fscanf() function parses input from a file according to a format.
$filename = 'newfile.txt';
$file = fopen($filename, 'r') or die("Unable to open file!");
while (!feof($file)) {
    fscanf($file, "%s %s", $word1, $word2);
    echo "$word1 $word2<br>";
}
fclose($file);

// Existence Check - file_exists()
// The file_exists() function checks whether a file or directory exists.
$filename = 'newfile.txt';
if (file_exists($filename)) {
    echo "The file $filename exists.";
} else {
    echo "The file $filename does not exist.";
}

// PHP Rename a File - rename()
// The rename() function renames a file.
$oldname = 'newfile.txt';
$newname = 'renamedfile.txt';
if (file_exists($oldname)) {
    rename($oldname, $newname);
    echo "File renamed.";
} else {
    echo "File does not exist.";
}

// PHP Delete a File - unlink()
// The unlink() function deletes a file.
$filename = 'newfile.txt';
if (file_exists($filename)) {
    unlink($filename);
    echo "File deleted.";
} else {
    echo "File does not exist.";
}
