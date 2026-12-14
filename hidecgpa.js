let button = document.getElementById("showcgpa");
button.addEventListener("click",function(){
    document.querySelectorAll(".showcgpaclass").forEach(function(display){
        const content = display.textContent;
        const image = document.querySelector(".eyeimage");
        if (content === "****"){
            display.textContent = display.dataset.value;
            image.src = "icons/eye.svg";
        } 
        else{
            display.textContent = "****";
            image.src = "icons/eye-off.svg";
        }
    });
});