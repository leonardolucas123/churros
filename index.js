const podrutosd = document.querySelectorAll('.productd');
const podrutoss = document.querySelectorAll('.products');
const sal = document.getElementById("sal");
const doc = document.getElementById("doc");

function removerd() {
    podrutosd.forEach(function(element) {
        element.style.display = "none";
    });
    podrutoss.forEach(function(element) {
        element.style.display = "block";
    });

    sal.style.backgroundColor = "#ae1f1b";
    sal.style.color = "yellow"
    sal.style.fontweight = "bold";
    sal.style.borderRadius = "15px";
    sal.style.border = "solid black 2px";

    doc.style.backgroundColor = "orange";
    doc.style.color = "white"
    doc.style.fontweight = "normal";
    doc.style.borderRadius = "15px"
    doc.style.border = "none";
}

function removers() {
    podrutosd.forEach(function(element) {
        element.style.display = "block";
    });
    podrutoss.forEach(function(element) {
        element.style.display = "none";
    });

    doc.style.backgroundColor = "#ae1f1b";
    doc.style.color = "yellow"
    doc.style.fontweight = "bold";
    doc.style.borderRadius = "15px"
    doc.style.border = "solid black 2px";

    sal.style.backgroundColor = "orange";
    sal.style.color = "white"
    sal.style.fontweight = "normal";
    sal.style.borderRadius = "15px"
    sal.style.border = "none";
}