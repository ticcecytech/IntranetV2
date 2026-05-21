checkType(document.getElementById("job_position_Type").value);

function checkType(type) {
    if (type === 'Docente') {
        document.getElementById("stallsDiv").style.display = "none";
        document.getElementById("job_position_NumberOfStalls").value = '';
        document.getElementById("hoursDiv").style.display = "block";
    } else {
        document.getElementById("hoursDiv").style.display = "none";
        document.getElementById("job_position_Hours").value = '';
        document.getElementById("stallsDiv").style.display = "block";
    }
}