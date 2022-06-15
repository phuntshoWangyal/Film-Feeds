function emailValidate() {
    var form = document.getElementById("cnt-login");
    var email = document.getElementById("email").value;
    var text = document.getElementById("text");
    var pattern = /^[^ ]+@[^ ]+\.[gmail]{2,3}+\.[com]$/;
    if (email.match(pattern)) {
        form.classList.add("valid");
        form.classList.remove("invalid");
        text.innerHTML = "Valid email found";
        text.style.color = "white";
    }else if (email == "") {
        form.classList.remove("valid");
        form.classList.remove("invalid");
        text.innerHTML = "";
        text.style.color = "red";
    }else {
        form.classList.remove("valid");
        form.classList.add("invalid");
        text.innerHTML = "InValid email found";
        text.style.color = "red";
    }
    
}
function fnameValidated() {

}

