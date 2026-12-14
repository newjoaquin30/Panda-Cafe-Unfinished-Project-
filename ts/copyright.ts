// Date Getting
let now = new Date();

// Year
let year = now.getFullYear();

let copyright = document.getElementById("copyright");
if(copyright){
    copyright.innerHTML = `Copyright ©${year} Panda Cafe. All Rights Reserved.`;
}