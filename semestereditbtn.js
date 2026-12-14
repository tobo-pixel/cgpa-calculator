const  orig_code2 = Array.from(document.querySelectorAll(".semesterCode")).map(el => el.value);
const orig_units2 = Array.from(document.querySelectorAll(".semesterUnit")).map(el => el.value);
const orig_score2 = Array.from(document.querySelectorAll(".semesterScore")).map(el => el.value);

function checkSemesterChange(){
    let new_code2 = Array.from(document.querySelectorAll(".semesterCode")).map(el => el.value);
    let new_units2 = Array.from(document.querySelectorAll(".semesterUnit")).map(el => el.value);
    let new_score2 = Array.from(document.querySelectorAll(".semesterScore")).map(el => el.value);
    let btn = document.getElementById("semestereditbtn");
    let change = 0;
    for(let i = 0;i<orig_code2.length;i++){
    if(new_code2[i] !== orig_code2[i] || new_score2[i] !== orig_score2[i] || new_units2[i] !== orig_units2[i]){
        change += 1;
    }
}
    if(change > 0){
        btn.disabled = false;
    }
    else{
        btn.disabled = true;
    }
}