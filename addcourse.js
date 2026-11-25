function addcourse(){
let n = document.querySelectorAll(".units").length + 1;
let form = document.getElementById("course_form").insertAdjacentHTML('beforeend',`<br><label for="units">${n}. Units</label> <input type="number" id="units" class="units" name="units[]" min="0" required>  <label for="score">Score(over 100)</label> <input type="number" id="score" class="score" name="score[]" min="0" max="100"></input>`);
        }