document.addEventListener('scroll', () => {
    var scroll_position = window.scrollY;
    if(scroll_position > 70) {
        nav.style.backgroundColor = 'black';
    }
    else {
        nav.style.backgroundColor = 'transparent';
    }
})


function readFormData() {
    var formData={};
    formData["name"]=document.getElementById("name").value;
    formData["dob"]=document.getElementById("dob").value;
    formData["email"]=document.getElementById("email").value;
    formData["password"]=document.getElementById("password").value;
    formData["confirm-password"]=document.getElementById("confirm-password").value;

    return formData;
}
function onFormSubmit(){
    var formData = readFormData();
    resetForm();
}

function resetForm(){
    document.getElementById("name").value = '';
}
