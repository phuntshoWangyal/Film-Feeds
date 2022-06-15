function emailValidate() {
    var form = document.getElementById("cnt-login");
    var email = document.getElementById("email").value;
    var text = document.getElementById("text");
    var pattern = /^(([^<>()[\]\\.,;:\s@"]+(\.[^<>()[\]\\.,;:\s@"]+)*)|(".+"))@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\])|(([a-zA-Z\-0-9]+\.)+[a-zA-Z]{2,}))$/;
    if (email.match(pattern)) {
        form.classList.add("valid");
        form.classList.remove("invalid");
        text.innerHTML = "Valid email found";
        text.style.color = "white";
    } else {
        form.classList.remove("valid");
        form.classList.add("invalid");
        text.innerHTML = "InValid email found";
        text.innerHTML = "match the format"
        text.style.color = "red";
    }
    if (email == "") {
        form.classList.remove("valid");
        form.classList.remove("invalid");
        text.innerHTML = "";
        text.style.color = "red";
    }
}
function passwordValidated() {
    var form = document.getElementById("cnt-login1");
    var password = document.getElementById("password").value;
    var text = document.getElementById("text2");
    // var pattern =/^(?=.*[A-Za-z])(?=.*\d)[A-Za-z\d]{7,16}/;
    if (password.match(/[a-z]{1,}/) && password.match(/[A-Z]{1,}/) && password.match(/[0-9]{1,}/) && password.match(/[^a-zA-Z\d]{1,}/) && password.length >= 7) {
        // if(password.match(/[\#\@\%\$\>\<\*\!]/)){
            form.classList.add("valid");
            form.classList.remove("invalid");
            text.innerHTML = "Valid password found";
            text.style.color = "white";
        // }else {
        //     form.classList.remove("valid");
        //     form.classList.add("invalid");
        //     text.innerHTML = "The password must contain special character";
        //     text.style.color = "red";
        // }
    } else {
        form.classList.remove("valid");
        form.classList.add("invalid");
        text.innerHTML = "require more than 7 characters";
        text.style.color = "red";
    }
    
    if (password == "") {
        form.classList.remove("valid");
        form.classList.remove("invalid");
        text.innerHTML = "please enter password";
        text.style.color = "red";
    }
}

// function passwordvalidation(){
// 	var form = document.getElementById("cnt-login1");
// 	var password = document.getElementById("password").value;
//     var text = document.getElementById("text2");
//     // checking for a specific password pattern
// 	if (password.match(/[a-z]/g) && password.match(/[A-Z]/g) && password.match(/[0-9]/g) && password.match(/[^a-zA-Z\d]/g) && password.length >= 8){
//         form.classList.add("valid");
//         form.classList.remove("invalid");
//         text.innerHTML = "Valid password";
//         text.style.color = "white";
        
//     }
// 	else{
       
//         form.classList.remove("valid");
//         form.classList.add("invalid");
//         text.innerHTML = "password invalid";
//         text.style.color = "red";
//     }

// 		document.getElementById("text2").value = form;
// }