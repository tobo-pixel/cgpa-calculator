<?php
function grade($score){
    if($score >= 70){return "A";}
        elseif($score >= 60){return "B";}
        elseif($score >= 50){return "C";}
        elseif($score >= 45){return "D";}
        elseif($score >= 40){return "E";}
        elseif($score === null || $score === ""){return "";}
        else{return "F";}
}