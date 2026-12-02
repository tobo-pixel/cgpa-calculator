function addcourse(){
let n = document.querySelectorAll(".units").length + 1;
if(n <= 20){
let form = document.querySelector("#course_form .loopform").insertAdjacentHTML('beforeend',`<div class="addcourseform">
        <h2 class="purpletext">${n}</h2>
        <div class="formrow"><label for="units" class="formlabel">Units</label> 
        <input type="number" id="units" class="units" name="units[]" min="0" required></div>  
        <div class="formrow"><label for="score" class="formlabel">Score(over 100)</label> 
        <input type="number" id="score" class="score" name="score[]" min="0" max="100"></input></div></div>`);
}
else{
        document.getElementById("errmessage").textContent = "Maximum of 20 courses allowed"
}
        }