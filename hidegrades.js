document.querySelectorAll(".hidegrade").forEach(function(button2){
button2.addEventListener("click",function(){
    const container = button2.closest(".semester-container");
    container.querySelectorAll(".score").forEach(function(display){
        const content = display.textContent;
        const image = container.querySelector(".eyeimagegrade");
        if (content === "**"){
            display.textContent = display.dataset.value;
            image.src = "icons/eye.svg";
        } 
        else{
            display.textContent = "**";
            image.src = "icons/eye-off.svg";
        }
    });
});
})