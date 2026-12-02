document.querySelectorAll(".eye").forEach(function(button){
    button.addEventListener("click",function(){
        const input = this.parentElement.querySelector("input");
        const eye = this.querySelector("img");
        const showing = input.type === "password";
        input.type = showing ? "text" : "password";
        eye.src = showing ? "icons/eye.svg" : "icons/eye-off.svg";
    })
})