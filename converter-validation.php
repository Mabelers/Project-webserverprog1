<?php
require_once "converter-config.php";


/* 
Main validation function.

@param: The actual file that needs to be converted @param = $file["tmp_name"].
@return:  Returns array where key "success" defines validation failure or success.
Success: True
Failure: False
On success, "format" =>  MIME_format, key "extension" => .EXT 
On failure, "errors" => [$errormessages_array] || "error string"

*/
function fileValidation($file){

    // Assign variables
    $fileTruth = $file["tmp_name"];
    $fileSize = $file["size"];
    $errorCode = $file["error"];
    $fileName = $file["name"];

    // Define empty array for error messages
    $failedUpload = [];

// Check for upload errors during frontend to backend upload.
// Compare $file error code value to PHP error constants
// If errorcode is good = 0, ignore completely and continue next validation step
if ($errorCode !== UPLOAD_ERR_OK){

    // If upload error is found, run switch containing case individual error messages, 
    // On case hit, append error message to array and break out of the switch.
    switch ($errorCode){
        case UPLOAD_ERR_INI_SIZE:
            $failedUpload[] = "File too large";
            break;
        case UPLOAD_ERR_PARTIAL:
            $failedUpload[] = "Upload cancelled midway, retry";
            break;
        case UPLOAD_ERR_NO_FILE:
            $failedUpload[] = "File is missing";
            break;
        default:
            $failedUpload[] = "Unknown upload error, retry";
            break;
    }

    // Return: "success" = false, and appended error message
    return ["success" => false, "errors" => $failedUpload];
} 

// Checks for uploads authenticity
// Checks for malicious intent, and makes sure file was uploaded via HTTP POST.
// On failure follows same pattern
if (!is_uploaded_file($fileTruth)){
    $failedUpload[] = "Upload is fake";
    return ["success" => false, "errors" => $failedUpload];
}

// Validates $fileSize !== 0
// On failure follows same pattern
if($fileSize === 0){
    $failedUpload[] = "File is empty";
    return ["success" => false, "errors" => $failedUpload];
} 
// Validates $fileSize is less than the maximum allowed
// ALLOWED_FILE_SIZE value.
// On failure follows same pattern
elseif($fileSize > ALLOWED_FILE_SIZE){
    $failedUpload[] = "File too large";
    return ["success" => false, "errors" => $failedUpload];
}

/*
    Creates new object $finfo with a MIME configuration using
    FILEINFO_MIME_TYPE. Object is then used to run method file($file["tmp_name"])
    Method return is files actual MIME type.
*/

$finfo = new finfo(FILEINFO_MIME_TYPE);
$fileType = $finfo->file($fileTruth);

// Using true MIME, validates is in_array of ALLOWED_FILE_MIME.
// If not in array, follow return false pattern.
if(!in_array($fileType, ALLOWED_FILE_MIME)){
        $failedUpload[] = "File type is not supported"; 


    // Compare files actual MIME, and the MIME_format the file declares itself to have.
    if($fileType !== $file["type"]){
            $failedUpload[] = "Given file format differs from real file format";
    }

    return ["success" => false, "errors" => $failedUpload];
}

// Compare file extension and validated MIME format
// If not aligned, terminate


// Seperate the .ext part of the files full name.
$extension = pathinfo($fileName,PATHINFO_EXTENSION);

// Based on the true MIME = $fileType. Picks a key in MIME_EXTENSION_MAP.
// Where MIME = key. That unique array consists of all allowed file extensions for said MIME.
// Extension must exist in this array.
// If not in array, follow return false pattern.
if(!in_array($extension, MIME_EXTENSION_MAP[$fileType])){

        $failedUpload[] = "File extension did not match the file";
    return ["success" => false, "errors" => $failedUpload];
}

// If all validation until this point succeeds, file is validated, return "sess" = true.
// "format" => $fileType, "extension" => $extension returns for metadata only. uccNo usage for this yet.
return ["success" => true, "format" => $fileType, "extension" => $extension];
}

/**
 * Summary of formFormatValidation
 * @param string $path = Path consists of a single unique string. This decides path
 * in validation, and which array is used to compare against.
 * @param string $fileFormat = $fileFormat is the form input file format, this is target 
 * format for conversion. It is compared against a preset array of allowed extensions. 
 * This to ensure the format output, is a supported output format in the converter tool.
 */
function formFormatValidation($path, $fileFormat){

    if($path === "audio"){
        if(in_array($fileFormat, AUDIO_EXT)){
            return $fileFormat;}} 

    elseif ($path === "video") {
        if(in_array($fileFormat, VIDEO_EXT)){
            return $fileFormat;}}

    elseif ($path === "image") {
        if(in_array($fileFormat, IMAGE_EXT)){
            return $fileFormat;}}   

    // On failure, return false, this gets caught before function call
    return false;


}
/**
 * Summary of formQualityValidation
 * @param string $path = Path consists of a single unique string. This decides path
 * in validation, and which array is used to compare against.
 * @param string $fileQuality = $fileQuality is the form input quality, this is target 
 * quality for conversion. It is compared against an array of quality presets.
 * Afterwards, each $path has a different type_QUALITY_MAP array. The valid preset, 
 * then grabs the equivilent value for that quality preset.
 * This ensures quality configuration works across the different conversion types,
 * whether audio, video or images.
 */
function formQualityValidation($path, $fileQuality){

    if($path === "audio"){
        if(in_array($fileQuality, ALLOWED_FILE_QUALITY)){
            return AUDIO_QUALITY_MAP[$fileQuality];
            }}

    elseif ($path === "video") {
        if(in_array($fileQuality, ALLOWED_FILE_QUALITY)){
            return VIDEO_QUALITY_MAP[$fileQuality];
            }}

    elseif ($path === "image") {
        if(in_array($fileQuality, ALLOWED_FILE_QUALITY)){
            return IMAGE_QUALITY_MAP[$fileQuality];
            }}

    // On failure, return false, this gets caught before function call
    return false;
    
    
}


?>
