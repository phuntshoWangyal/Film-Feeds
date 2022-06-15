document.addEventListener('scroll', () => {
    var scroll_position = window.scrollY;
    if(scroll_position > 70) {
        nav.style.backgroundColor = 'black';
    }
    else {
        nav.style.backgroundColor = 'transparent';
    }
})
// function nameValidate(){
//     var form= document.getElementById("cnt-signup");
//     var name= document.getElementById("name").value;
//     var text= document.getElementById("text");
//     var pattern = /^[A-Za-z]+$/;
//     if (name.match(pattern)){
//         form.classList.add("valid");
//         form.classList.remove("invalid");
//         text.innerHTML= "valid name";
//         text.style.color="white";
//     }
//     else {
//         form.classList.remove("valid");
//         form.classList.add("invalid");
//         text.innerHTML="invalid name";
//         text.style.color="red";
//     }
//     if (name == " "){
//         form.classList.remove("valid");
//         form.classList.remove("invalid");
//         text.innerHTML= " ";
//         text.style.color= "red";
//     }
// }

var FullName= document.getElementById("name");

var nameValidation=function(){
    fullNameValue=fullName.value.trim();
    validFullName=/^[A-Za-z]+$/;
    fullNameErr=document.getElementById("name-err");
    if(fullNameValue=="")
   {
    fullNameErr.innerHTML= alert("Name is required");
   }else if(!validFullName.test(fullNameValue)){
     fullNameErr.innerHTML="Name must be only string without white spaces";
   }else{
     fullNameErr.innerHTML="";
     return true;
    
   }
}
fullName.oninput=function(){
   
    nameValidation();
 }



function emailValidate() {
    var form = document.getElementById("cnt-signup1");
    var email = document.getElementById("email").value;
    var text = document.getElementById("text1");
    var pattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
    if (email.match(pattern)) {
        form.classList.add("valid");
        form.classList.remove("invalid");
        text.innerHTML = "Valid email found";
        text.style.color = "white";
    } else {
        form.classList.remove("valid");
        form.classList.add("invalid");
        text.innerHTML = "InValid email found";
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
    var form = document.getElementById("cnt-signup2");
    var password = document.getElementById("password").value;
    var text = document.getElementById("text2");
    if (password.match(/[a-z]{1,}/) && password.match(/[A-Z]{1,}/) && password.match(/[0-9]{1,}/) && password.length >= 7) {
            form.classList.add("valid");
            form.classList.remove("invalid");
            text.innerHTML = "Valid password found";
            text.style.color = "white";
        
    } else {
        form.classList.remove("valid");
        form.classList.add("invalid");
        text.innerHTML = "require atleast 1 special character, 1 capital letter, 1 number along with more than 7 characters";
        text.style.color = "red";
    }
    
    if (password == "") {
        form.classList.remove("valid");
        form.classList.remove("invalid");
        text.innerHTML = "please enter password";
        text.style.color = "red";
    }
}


