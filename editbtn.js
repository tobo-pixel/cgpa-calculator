const  orig_code = document.getElementById("courseCode").value;
const orig_units = document.getElementById("units").value;
const orig_score = document.getElementById("score").value;

function checkChange(){
    let new_code = document.getElementById("courseCode").value;
    let new_units = document.getElementById("units").value;
    let new_score = document.getElementById("score").value;
    let btn = document.getElementById("editbtn");
    if(new_code !== orig_code || new_score !== orig_score || new_units !== orig_units){
        btn.disabled = false;
    }
    else{
        btn.disabled = true;
    }
}