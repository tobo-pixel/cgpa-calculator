function updateCGPA(){
    const units = document.querySelectorAll(".units");
    const scores = document.querySelectorAll(".score");
    let totalUnits = 0;
    let totalGP = 0;
    let gradePoint = 0;
    for(let i = 0;i<scores.length;i++){
        let score = parseFloat(scores[i].value);
        let unit = parseFloat(units[i].value);
        if(isNaN(unit) || isNaN(score) || score<0 || unit<0 || score>100){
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
        let origcgpa = Number((db_totalGP/db_totalUnits).toFixed(2));
        if (Number.isNaN(origcgpa)){
            origcgpa = 0.00;
        }
        const finalorigCgpa = origcgpa;
        totalUnits += db_totalUnits;
        totalGP += db_totalGP;
        let cgpa = Number(totalGP/totalUnits);
        if (Number.isNaN(cgpa)){cgpa = 0.00;}
        cgpa = cgpa.toFixed(2);
        let arrow = "";
        let styling = "";
        let diff = Math.abs(cgpa - finalorigCgpa).toFixed(2);
        if (cgpa > finalorigCgpa){arrow = "chevron-up.svg";
            styling = "increase";
        }
        else if(cgpa < finalorigCgpa){arrow = "chevron-down.svg"
            styling = "decrease";
        }
        else{arrow = "minus.svg"
            styling = "same";
        }
        fetch(`icons/${arrow}`)
        .then(response => response.text())
        .then(svg => {
        document.getElementById("displayCGPA").innerHTML = `<div>CGPA:  ${cgpa}<span class="${styling}"><sub>${svg}${diff}</sub></span></div>`;
    })
})
}
const form = document.getElementById("course_form");
form.addEventListener("input", updateCGPA);
