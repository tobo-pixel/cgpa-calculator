function updateCGPA(){
    const units = document.querySelectorAll(".units");
    const scores = document.querySelectorAll(".score");
    let totalUnits = 0;
    let totalGP = 0;
    let gradePoint = 0;
    for(let i = 0;i<units.length;i++){
        let score = parseFloat(scores[i].value);
        let unit = parseFloat(units[i].value);
        if(isNaN(unit) || isNaN(score)){
            continue;
        }
        if(score >= 70){gradePoint = 5;}
        else if(score >= 60) {gradePoint = 4;}
        else if(score >= 50) {gradePoint = 3;}
        else if(score >= 45) {gradePoint = 2;}
        else if(score >= 40) {gradePoint = 1;}
        else{gradePoint = 0;}
        totalUnits += unit;
        totalGP += unit * gradePoint;
    }
    fetch('get_cgpa.php')
    .then(res => res.text())
    .then(text => {
        let parts = text.split(",");
        let db_totalUnits = parseFloat(parts[0]);
        let db_totalGP = parseFloat(parts[1]);
        totalUnits += db_totalUnits;
        totalGP += db_totalGP;
        let cgpa = totalGP/totalUnits;
        cgpa = cgpa.toFixed(2);
        document.getElementById("displayCGPA").textContent = "CGPA: " + cgpa;
    })
}
const boxes = document.querySelectorAll(".units, .score");
boxes.forEach(function (box){
box.addEventListener("input", updateCGPA);
});
