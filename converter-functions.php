<?php

require_once "converter-config.php";

//  FFMPEG function. 
// Handles Video and Audio file conversions
function ffmpegConvert($file, $path, $quality, $format, $codec, $qualityFlag){

    error_log($format);
                                                                            // error_log("ITS STARTING CONVERTING");

// Creates the new file name and path. 

$fileName = uniqid() . "." . $format;
$pathOut = __DIR__ . "/output/" . $fileName;

// Builds a string console command, using:
// $file, $codec, $qualityFlag, $quality.
// Output format is automatically detected from $pathOut and used by ffmpeg
// escapeshellarg() is used to safeguard against malicious file names trying to insert code.
$cmd = "ffmpeg -i " . escapeshellarg($file) . " " . $codec . " " . $qualityFlag . " " . $quality . " " . escapeshellarg($pathOut);
exec($cmd, $array_return, $errorCodes);


// Returns $fileName on successful conversion.
// Any $errorCodes return higher than 0 from exec() = failure.
// Failure = Returns false to be dealt with by function call 
if($errorCodes === 0){
    return $fileName;
} else{
    return false;
}

}


// Image file convert function
function iMagickConvert($file, $path, $quality, $format){

// Creates the new file name and path. 

    $fileName = uniqid() . "." . $format;
    $pathOut = __DIR__ . "/output/" . $fileName;


// Creates new object $tempImage from class Imagick, 
// uses methods to set $format and $quality with the parameters.

    $tempImage = new Imagick($file);
    $tempImage -> setImageFormat($format);
    $tempImage -> setImageCompressionQuality($quality);
    $tempImage -> writeImage($pathOut);
    $tempImage -> destroy();


// Function file_exists validates the file was correctly written to path,
// Returns the file name on success. 
// On failure returns false to be dealt with by the function call
    if(file_exists($pathOut)){
        return $fileName;
    } else{
        return false;
    
    }


}
// If I have time, a document converter will also be added here.




?>