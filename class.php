<?php
function degree($cgpa){
    if($cgpa>= 4.50) return "First Class";
    elseif($cgpa>= 3.50) return "Second Class Upper";
    elseif($cgpa>= 2.40) return "Second Class Lower";
    elseif($cgpa>= 1.50) return "Third Class";
    elseif($cgpa>= 1.00) return "Pass";
    else return "Fail";
}