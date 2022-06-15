var selectedRow=null;

function validate() {
    isValid = true;
    if(document.getElementById("FName").value == ""){
        isValid = false;
        document.getElementById("FNameValidationError").classList.remove("d-none");
    }else if(document.getElementById("LName").value == ""){
        isValid = false;
        document.getElementById("LNameValidationError").classList.remove("d-none");
    }else if(document.getElementById("Email").value == ""){
        isValid = false;
        document.getElementById("EmailValidationError").classList.remove("d-none");
    }else if(document.getElementById("Title").value == ""){
        isValid = false;
        document.getElementById("TitleValidationError").classList.remove("d-none");
    }
    return isValid;
}

function onFormSubmit(){
    if (validate()) {
        var formData = readFormData();
        if (selectedRow == null){
            insertNewRecord(formData);
        }else{
            updateRecord(formData);
        }
        resetForm();
    }        
}