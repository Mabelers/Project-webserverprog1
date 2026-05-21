// Define a hash value to each file extension.

const fileTypes = {
    "mp4": "#Video",
    "mov": "#Video",
    "avi": "#Video",
    "mkv": "#Video",
    "webm": "#Video",
    

    "mp3": "#Audio",
    "wav": "#Audio",
    "aac": "#Audio",
    "flac": "#Audio",
    "ogg": "#Audio",

    "jpg": "#Image",
    "jpeg": "#Image",
    "png": "#Image",
    "webp": "#Image",
    "gif": "#Image",
    "tiff": "#Image",
    "tif": "#Image",
    "bmp": "#Image",

}

// Define seperate states depending on hash value.
const contextState = {
    "#Homepage": {
        displayedTrue: ["intro-h1","intro-p"],
        displayedFalse: ["main-combine","leftSide","rightSide","quality-preset","video-format","audio-format","image-format"]
    },
    "#MainTool": {
        displayedTrue: ["main-combine","leftSide","rightSide"],
        displayedFalse: ["quality-preset","video-format","audio-format","image-format","intro-h1","intro-p"]
    },
    "#Video": {
        displayedTrue: ["main-combine","leftSide","rightSide","quality-preset","video-format"],
        displayedFalse: ["audio-format","image-format","intro-h1","intro-p"]
    },
    "#Audio": {
        displayedTrue: ["main-combine","leftSide","rightSide","quality-preset","audio-format"],
        displayedFalse: ["video-format","image-format","intro-h1","intro-p"]
    },
    "#Image": {
        displayedTrue: ["main-combine","leftSide","rightSide","quality-preset","image-format"],
        displayedFalse: ["video-format","audio-format","intro-h1","intro-p"]
    },
    "#Documents": {
        displayedTrue: ["main-combine","leftSide","rightSide",],
        displayedFalse: ["video-format","audio-format","image-format","quality-preset","intro-h1","intro-p"]
    },
}



// Setstate to current URL hash or #Homepage as fallback
window.addEventListener("load",() =>{    
    const context = window.location.hash || "#Homepage";

    // Run changestate function
    changeState(context);
});

// let hashFlag = false;

// Define compareEXT
    let compareEXT = null;

// Event listener for hashchange, on hashchange, run changeState with new current hash.
window.addEventListener("hashchange",() =>{

    const context = window.location.hash;
    changeState(context);

// Set compareEXT to the state current compareEXT value on hashchange.
// compareEXT is set on event handler "addedfile" when a file is added. 
// compareEXT = current file extension.
    compareEXT = fileTypes[compareEXT];


    // Unique homepage reset condition, if there are files in queue, and hash is context. Removeallfiles.
    // Removeallfiles triggers removedFile event handler and handles all style.display changes.
    if(myDrop.files.length >= 1 && context === "#Homepage"){
        myDrop.removeAllFiles();

    // On hashchange, if current compareEXT is not the same as current hash. Trigger myDrop.removeAllFiles()
    // Removeallfiles triggers removedfile event handler and handles all style.display changes.
    } else if(compareEXT !== context){
        myDrop.removeAllFiles();

    // The above conditions allow for dynamic usage of the fronend UI, if you mid upload decide to click
    // homepage, the upload is terminated, and the context is changed to
    // remove the unique UI elements provided while uploading a file.
    }
    

    
    
});


/*
function changeState:
@param: hashstate: value fetched from current browser URL hash state. 
Runs all unique data-container specificators, which are located in array contextState,
through an iterator against,
Adding the .displayed class to each and every one.
This is used together with CSS and media queries to design the individual states.
*/
function changeState(hashState){
    const currentState = contextState[hashState];
    currentState.displayedTrue.forEach(toggle => {
        document.querySelector(`[data-container="${toggle}"]`)?.classList.add('displayed');
    });
    currentState.displayedFalse.forEach(toggle => {
        document.querySelector(`[data-container="${toggle}"]`)?.classList.remove('displayed');
    });
    
}


// Turns off auto upload for my dropzone, I decide when to upload later via button.
// Also specify the config settings.
Dropzone.autoDiscover = false;
const myDrop = new Dropzone('.dropzone',{
autoProcessQueue: false,
maxFiles: 1,
addRemoveLinks: true,
dictRemoveFile: "Cancel",
maxFilesize: 50,
dictFileTooBig: "File too large : ({{filesize}}MB). Limit : {{maxFilesize}}MB.",
});


// Event listener for dropzone "addedfile" event, on added file
// change hash to initiate frontend design change based on file extension.
myDrop.on("addedfile", function(file) {

    // Set compareEXT, based on the added file extension.
    compareEXT = file.name.split(".").pop().toLowerCase();

    // On addedfile, set variables for type and name. This goes into the 
    // UI to show file name and its extension.
    const fileName = file.name.length > 30 ? file.name.slice(0, 30) + "..." : file.name;
    const filetype = file.name.split(".").pop().toLowerCase();

    // Use the filetype value, using array fileTypes grab the matching hash.
    // Set hash to the current file type.
    // If array check fails(extension does not exist in the array). that means setHash = false.
    // Else is ran, and error messages are typed out, state is not changed. 
    const setHash = fileTypes[filetype];
    if (setHash){
        window.location.hash = setHash;
    } else{
        // INSERT ERROR MESSAGE ON PARAGRAPH CONTAINER LATER      REMINDER  "Invalid file type" example shit
    }

    // Automatic file queue removal if files exceed 1
    if(myDrop.files.length > 1){
        myDrop.removeFile(myDrop.files[0])
                console.log("remove queued file")
    };


    /*
    Toggles the addedfile UI.
    Makes sure there is exactly 1 file in the queue. 
    */
  if(myDrop.files.length === 1){
        document.querySelector("#metadata-dump-ctr").style.display = "flex";
        document.querySelector("#convert-btn-ctr").style.display = "flex";
        document.querySelector(".format-rowcontain").style.display = "flex";
        document.querySelector("#right-text-h2").style.display = "none";
        document.querySelector("#right-text-p").style.display = "none";
        document.querySelector("#right-text-spcr").style.display = "none";
        document.querySelector(".left-text").style.display = "none";
        document.querySelector(".right-container").classList.add("mobile")
        document.querySelector(".left-container").classList.add("mobile")
        document.querySelector("#fim1").classList.add("mobile")
        document.querySelector("#fim2").classList.add("mobile")
        document.querySelector("#fim3").classList.add("mobile")
        document.querySelector("#fim4").classList.add("mobile")
        document.querySelector("#fileim2").classList.add("mobile")
        document.querySelector("#left-metadata").classList.add("metadata")
        document.querySelector("#left-metadata2").classList.add("metadata")
        // document.querySelector("#left-metadata").style.display = "flex";
        }


    


        // Dynamically updates the UI text showcasing current file name and type.
        document.querySelector("#form-ext-from-1").innerText = compareEXT;
        document.querySelector("#form-ext-from-2").innerText = compareEXT;
        document.querySelector("#form-name-1").innerText = fileName;
        document.querySelector("#form-name-2").innerText = fileName;


// Satt i över en timme att försöka få denna del att funka,
// förstår inte varför den funkar nu, men vågar inte röra
// NVM IT BROKE AGAIN
// tog 4 timmar, funkar typ

});

// Event listeners for all individual select menus, dynamically updates the UI text 
// showcasing current quality and target extension value
let formatSend = null;
let qualitySend = null;

document.querySelector("#quality-preset").addEventListener("change", function(){

        qualitySend = document.querySelector("#quality-preset").value;
        document.querySelector("#form-qual-1").innerText = qualitySend;
        document.querySelector("#form-qual-2").innerText = qualitySend;
});
document.querySelector("#video-format").addEventListener("change", function(){

        formatSend = document.querySelector("#video-format").value;
        document.querySelector("#form-ext-to-1").innerText = formatSend;
        document.querySelector("#form-ext-to-2").innerText = formatSend;
});
document.querySelector("#audio-format").addEventListener("change", function(){

        formatSend = document.querySelector("#audio-format").value;
        document.querySelector("#form-ext-to-1").innerText = formatSend;
        document.querySelector("#form-ext-to-2").innerText = formatSend;
});
document.querySelector("#image-format").addEventListener("change", function(){

        formatSend = document.querySelector("#image-format").value;
        document.querySelector("#form-ext-to-1").innerText = formatSend;
        document.querySelector("#form-ext-to-2").innerText = formatSend;
});


/*
Removedfile event handler, fires on every file removal. 
Removes all addedfile unique UI elements, using a mix of classes 
added using classList, and style.display.

Naming on classes is not perfect.
Good luck anyone trying to change anything, I barely even know how this works, and I made it.
*/
myDrop.on("removedfile", function(file) {

        document.querySelector("#metadata-dump-ctr").style.display = "none";
        document.querySelector("#convert-btn-ctr").style.display = "none";
        document.querySelector(".format-rowcontain").style.display = "none";
        document.querySelector("#right-text-h2").style.display = "block";
        document.querySelector("#right-text-p").style.display = "block";
        document.querySelector("#right-text-spcr").style.display = "block";
        document.querySelector(".left-text").style.display = "block";
        document.querySelector(".right-container").classList.remove("mobile")
        document.querySelector(".left-container").classList.remove("mobile")
        document.querySelector("#fim1").classList.remove("mobile")
        document.querySelector("#fim2").classList.remove("mobile")
        document.querySelector("#fim3").classList.remove("mobile")
        document.querySelector("#fim4").classList.remove("mobile")
        document.querySelector("#fileim2").classList.remove("mobile")
        document.querySelector("#left-metadata").classList.remove("metadata")
        document.querySelector("#left-metadata2").classList.remove("metadata")

        // document.querySelector("#left-metadata").style.display = "none";


        // On every file removal, resets the select elements values, and updates the text UI to empty string.
        document.querySelector("#form-ext-to-1").innerText = "";
        document.querySelector("#form-ext-to-2").innerText = "";
        document.querySelector("#form-qual-1").innerText = "";
        document.querySelector("#form-qual-2").innerText = "";
        document.querySelector("#quality-preset").selectedIndex = 0;
        document.querySelector("#video-format").selectedIndex = 0;
        document.querySelector("#audio-format").selectedIndex = 0;
        document.querySelector("#image-format").selectedIndex = 0;
});


// Event handler success fires on PHP response.
myDrop.on("success", function(file, response){

    // Parses the response, assign it to var= parsed/unparsed.
    let parsed
    if(typeof response === "string"){
        parsed = JSON.parse(response)
    } else{
        let unparsed = response
    }

    // Checks for response success.
    if(parsed.success){

        // If success = true. Create a temporary anchor element, not in the dom. 
        // Assigns it the downloadUrl link and then presses it.
        // This is done, otherwise .mp4 files will open in browser in same tab.
        const $finalFile = parsed.downloadUrl.split("/").pop();

        const a = document.createElement("a");
        a.href = parsed.downloadUrl;
        a.download = $finalFile;
        a.click();

        document.getElementById("textifconverted").innerText = "File converted successfully";
    } else{
    
        document.getElementById("textifconverted").innerText = "File conversion failed, try agian.";
    }
});

// Event listener on convert button, starts the file upload to the backend.php files.
document.querySelector("#convert-button").addEventListener("click", function(){
    myDrop.processQueue();
});

// Appends my input select values to the POST request, otherwise they are left behind when uploading via dropzone.
myDrop.on("sending", function(file, xhr, formData){
    formData.append("format", formatSend);
    formData.append("quality", qualitySend);
});


