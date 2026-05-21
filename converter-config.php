<?php

/* 
Config file for converter tool.

To add more format types, insert correct MIME, CODEC and EXTENSION data in arrays below.
Also update frontend #video-format/#audio-format/#image-format select menus to include new format.
For adding format. Crucial arrays to update include:

NEW AUDIO FORMAT:

ALLOWED_FILE_MIME
MIME_EXTENSION_MAP
AUDIO_EXT
AUDIO_PATH
AUDIO_CODEC_MAP

NEW VIDEO FORMAT:

ALLOWED_FILE_MIME
MIME_EXTENSION_MAP
VIDEO_EXT
VIDEO_PATH
VIDEO_CODEC_MAP

NEW IMAGE FORMAT:

ALLOWED_FILE_MIME
MIME_EXTENSION_MAP
IMAGE_EXT
IMAGE_PATH

*/


/* 
ALLOWED_FILE_MIME: 
In validation, this array validates the true MIME type of the input 
file is part of the overall whitelist of allowed MIME formats.
Any new formats added, must be added to this whitelist to pass validation.
*/

const ALLOWED_FILE_MIME = [
    # Image
    'image/jpeg',
    'image/png',
    'image/webp',
    'image/gif',
    'image/bmp',
    'image/tiff',

    # Video
    'video/mp4',
    'video/quicktime',
    'video/x-matroska',
    'video/x-msvideo',
    'video/avi',
    'video/webm',

    # Audio
    'audio/mpeg',
    'audio/wav',
    'audio/aac',
    'audio/ogg',
    'audio/flac'
    ];  

/*
MIME_EXTENSION_MAP:
In validation, this array verifies that the given extension on the file, 
and the true MIME format of the internal file, are consistant with eachother.

Any new formats added, must be mapped out where MIME = key, and .EXT = value.
EXT is an array in case multiple EXT belong to same MIME key.
*/
const MIME_EXTENSION_MAP = [
    # Image
    'image/jpeg'        => ["jpg","jpeg"],
    'image/png'         => ['png'],
    'image/webp'        => ['webp'],
    'image/gif'         => ['gif'],
    'image/bmp'         => ['bmp'],
    'image/tiff'        => ['tiff', 'tif'],
    # Video
    'video/mp4'         => ['mp4'],
    'video/quicktime'   => ['mov'],
    'video/x-matroska'  => ['mkv'],
    'video/x-msvideo'   => ['avi'],
    'video/avi'         => ['avi'],
    'video/webm'        => ['webm'],
    # Audio
    'audio/mpeg'        => ['mp3'],
    'audio/wav'         => ['wav'],
    'audio/aac'         => ['aac'],
    'audio/ogg'         => ['ogg'],
    'audio/flac'        => ['flac'],
];

/*
ALLOWED_EXT:
Early input validation, input file EXT is validated later. 
Could be removed, is redundant.
*/

const ALLOWED_EXT = [
    'jpg', 'jpeg', 'png', 'webp', 'gif', 'bmp', 'tiff', 'tif',
    'mp4', 'mov', 'mkv', 'avi', 'webm',
    'mp3', 'wav', 'aac', 'ogg', 'flac'
];
/*
type_EXT:
In validation, array is used to compare the form input value for target .EXT format.
Makes sure the value from POST is among the whitelisted types the 
selected conversion type allows.
For any new formats added, array must be updated along with frontend select element, 
to allow valid user inputs.
*/
const AUDIO_EXT = [ 'mp3', 'wav', 'aac', 'ogg', 'flac'];
const VIDEO_EXT = [ 'mp4', 'mov', 'mkv', 'avi', 'webm'];
const IMAGE_EXT = [ 'jpg', 'jpeg', 'png', 'webp', 'gif', 'bmp', 'tiff', 'tif'];


/*
type_PATH:
In selecting converter type between image/audio/video.
Arrays decide program path using elseif conditions.
Checks if $file["type"] is in arrays.
If in array: true: Run the conversion
If in array: false: Skip and run next elseif

*/
const AUDIO_PATH = [    
     # Audio
    'audio/mpeg',
    'audio/wav',
    'audio/aac',
    'audio/ogg',
    'audio/flac'
    ];

const VIDEO_PATH = [    
    # Video
    'video/mp4',
    'video/quicktime',
    'video/x-matroska',
    'video/x-msvideo',
    'video/avi',
    'video/webm'
    ];

const IMAGE_PATH = [
    # Image
    'image/jpeg',
    'image/png',
    'image/webp',
    'image/gif',
    'image/bmp',
    'image/tiff'
    ];




      
/*
ALLOWED_FILE_QUALITY: Quality presets
In validation, validated the form input value recieved through POST, is a whitelisted value.

To add a new Quality preset.
Match frontend select #quality-preset element with the arrays values. 
To allow for valid user inputs.

*/
const ALLOWED_FILE_QUALITY = ["low", "medium", "high"];


/*
type_QUALITY_MAP:
In validation, if POST value is in_array: ALLOWED_FILE_QUALITY.
Return a quality value depending on the converter type.
This allows for a key = value relationship, where the POST input value means
different things depending on path context.
*/
const AUDIO_QUALITY_MAP = [
"low"       =>  "96k", 
"medium"     =>  "192k", 
"high"       =>  "320k"   ];

const VIDEO_QUALITY_MAP = [
"low"       =>  "28", 
"medium"     =>  "23", 
"high"       =>  "18"   ];

const IMAGE_QUALITY_MAP = [
"low"       =>  "50", 
"medium"     =>  "75", 
"high"       =>  "92"   ];



/*
type_CODEC_MAP:
Uses target EXT value, grabbed after type_EXT validation, to map out a
preset CODEC value, to be used in converting.
Without this, FFMPEG does not work properly.
When adding a new format, map out the codec value
needed to convert to that type.
*/
const VIDEO_CODEC_MAP = [
    "mp4"  => "-c:v libx264 -c:a aac",
    "mkv"  => "-c:v libx264 -c:a aac",
    "mov"  => "-c:v libx264 -c:a aac",
    "avi"  => "-c:v mpeg4 -c:a mp3",
    "webm" => "-c:v libvpx-vp9 -c:a libopus",
];
const AUDIO_CODEC_MAP = [
    'mp3'  => '-c:a libmp3lame',
    'wav'  => '-c:a pcm_s16le',
    'aac'  => '-c:a aac',
    'ogg'  => '-c:a libvorbis',
    'flac' => '-c:a flac',
];



/*
ALLOWED_FILE_SIZE:
In validation, constant is used to validate the file size
is under the allowed limit.
Update this constant to change allowed file size for uploaded files.
*/

const ALLOWED_FILE_SIZE = 50 * 1024 * 1024; # 50MB





?>
