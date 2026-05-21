<?php
// REMINDER SET PHP.INI FILESIZELIMIT on live server

// Bootstrap Wordpress.
// This allows for the usage of plugins_url() when generating downloadUrl.

require_once(__DIR__ . "/../../../wp-load.php");

// Import functions, config and validation files.

require_once "converter-config.php";
require_once "converter-validation.php";
require_once "converter-functions.php";


// At every new conversion request, reads outputfolder.
// Any objects in folder older than 4 minutes are deleted.
foreach(glob(__DIR__ . "/output/*") as $file){
    if(filemtime($file) < time() - 240){
        unlink($file);
    }
};




// Grab file and input values into variables.
$file = $_FILES["file"];

$fileQuality = $_POST["quality"];
$fileFormat = $_POST["format"];


/*
Function calls fileValidation(var) and stores $result as a variable.
"success" = true
Results are appended with metadata from the file before program continues.
"success" = false 
$result["errors"] contains relevant error messages from 
validation return. Can be returned via echo json_encode to the browser for
informing the user.
*/
$result = fileValidation($file);
 
if($result['success'] === true){
    $result['size'] = $file['size'];
    $result['name'] = $file['name'];
} else{
    echo json_encode($result);
    exit;
}



// Redundant Early Form Input Validation
if(!in_array($fileFormat, ALLOWED_EXT)){
    echo("Select a valid extension type");
    exit;
}




// Decide program PATH depending on validated MIME format.
if(in_array($file["type"], AUDIO_PATH)){

    // Call validation functions for input format/quality validation with unique path param = "audio".
    // On failure, return false.
    $fileQualityValid = formQualityValidation("audio", $fileQuality);
    $fileFormatValid = formFormatValidation("audio", $fileFormat);




    // Confirms validation value for input, if either fails, condition is false  
    // $convertedName never gets set. Therefore we skip directly to else and echo failure.
    if($fileQualityValid && $fileFormatValid){

        // Set codec value, based on array presets, using valid input format as key.
        $codec = AUDIO_CODEC_MAP[$fileFormatValid];

        // Run the main converter function call, 
        // Convert Success return: converted files name as string.
        // Convert Failure return: false
        $convertedName = ffmpegConvert($file["tmp_name"], "audio", $fileQualityValid, $fileFormatValid, $codec, "-b:a"); 
    }

    // Decides path on conversion success/failure.
    if($convertedName){

        // On success: Builds a working downloadUrl link. 
        // plugins_url($path,converter.php path)
        // Takes the path for converter.php, and appends output/custom_filename.ext
        // Using this, a working downloadUrl is generated. 
        // If server has a domain, it creates the new URL based on that.
        $convertToURL = plugins_url("output/" . $convertedName, __FILE__);

        // Converts finished downloadUrl to json format and sends a response 
        // to the browser which is waiting for a response.
        echo json_encode(["success" => true, "downloadUrl" => $convertToURL]);

        // On conversion failure respond with custom error.
    }else{
        echo json_encode(["success" => false, "errors" => ["Audio Conversion Failure"]]);
    }
}
// Video converter PATH
// Follows same pattern as AUDIO, comments uneccessary.
elseif (in_array($file["type"], VIDEO_PATH)) {

    $fileQualityValid = formQualityValidation("video", $fileQuality);
    $fileFormatValid = formFormatValidation("video", $fileFormat);

    
    if($fileQualityValid && $fileFormatValid){
        $codec = VIDEO_CODEC_MAP[$fileFormatValid];
        $convertedName = ffmpegConvert($file["tmp_name"], "video", $fileQualityValid, $fileFormatValid, $codec , "-crf"); 
   }

    if($convertedName){
        $convertToURL = plugins_url("output/" . $convertedName, __FILE__);
        echo json_encode(["success" => true, "downloadUrl" => $convertToURL]);
    }else{
        echo json_encode(["success" => false, "errors" => ["Video Conversion Failure"]]);
    }
}
// Image converter PATH
// Follows almost identical pattern as AUDIO, but this time.
// No codec needed.
// Uses new converter function call iMagickConvert()
elseif (in_array($file["type"], IMAGE_PATH)) {

    $fileQualityValid = formQualityValidation("image", $fileQuality);
    $fileFormatValid = formFormatValidation("image", $fileFormat);

    if($fileQualityValid && $fileFormatValid){
        $convertedName = iMagickConvert($file["tmp_name"], "image", $fileQualityValid, $fileFormatValid ); 
    }
    if($convertedName){
        $convertToURL = plugins_url("output/" . $convertedName, __FILE__);
        echo json_encode(["success" => true, "downloadUrl" => $convertToURL]);
    }else{
        echo json_encode(["success" => false, "errors" => ["Image Conversion Failure"]]);
    }
}
// On conversion MIME not fitting any allowed formats somehow. 
// Respond with main condition filetype error and log as an error.
else{
    error_log("file type: " . $file["type"]);
    echo "main condition filetype error";
    exit;
}















?>