// var selectedRow = null;

// function onFormSubmit() {
//     if (validate()) {
//         var formData = readFromData();
//         if (selectedRow == null)
//             insertNewRecord(formData);
//         else
//             updateFormData(formData);
//         resetform();
//     }
// }
function myfun(){
    var correct_way= /^[A-Za-z]+$/;

    var a=document.getElementById("name1").value
    if (a==""){

        document.getElementById("message").innerHTML="Please Fill the username "
    }
    if (a.match(correct_way))
        true;
        else{
            document.getElementById("message").innerHTML="only alphabets are allowed";
        }

}
   

    
        


// function readFromData() {
//     var formData = {};
//     formData["id"] = document.getElementById("id").value;
//     formData["name"] = document.getElementById("name").value;
//     formData["email"] = document.getElementById("email").value;
//     return formData;
// }

// function insertNewRecord(data) {
//     var table = document.getElementById("stdList").getElementsByTagName('tbody')[0];
//     var newRow = table.insertRow(table.length);
//     cell1 = newRow.insertCell(0);
//     cell1.innerHTML = data.id;
//     cell2 = newRow.insertCell(1);
//     cell2.innerHTML = data.name;
//     cell3 = newRow.insertCell(2);
//     cell3.innerHTML = data.email;
//     cell4 = newRow.insertCell(3);
//     cell4.innerHTML = '<a onClick="onEdit(this)">Edit</a>';
//     cell5 = newRow.insertCell(4);
//     cell5.innerHTML = '<a onClick="onDelete(this)">Delete</a>';
// }

// function resetform() {
//     document.getElementById("id").value = "";
//     document.getElementById("name").value = "";
//     document.getElementById("email").value = "";
//     selectedRow = null;

// }

// function onEdit(td) {
//     selectedRow = td.parentElement.parentElement;
//     document.getElementById("id").value = selectedRow.cells[0].innerHTML;
//     document.getElementById("name").value = selectedRow.cells[1].innerHTML;
//     document.getElementById("email").value = selectedRow.cells[2].innerHTML;
// }

// function updateFormData(formData) {
//     selectedRow.cells[0].innerHTML = formData.id;
//     selectedRow.cells[1].innerHTML = formData.name;
//     selectedRow.cells[2].innerHTML = formData.email;
// }

// function onDelete(td) {
//     if (confirm("Are you sure to delete this list?")) {
//         row = td.parentElement.parentElement;
//         document.getElementById("stdList").deleteRow(row.rowIndex);
//         resetform();
//     }
// }

function validate() {
    isValid = true;
    if (document.getElementById("name").value == "[1") {
        isValid = false;
        document.getElementById("nameValidationError").classList.remove("hide");
    } else {
        isvalid = true;
        if (document.getElementById("nameValidationError").classList.contains("hide"));
        document.getElementById("nameValidationError").classList.add("hide");
    }
    return isValid;
}

function emailValidation() {
    var form = document.getElementById("form");
    var email = document.getElementById("email").value;
    var text = document.getElementById("text");
    var pattern = /^[^ ]+@[^ ]+\.[a-z]{2,3}$/;
    if (email.match(pattern)) {
        form.classList.add("valid");
        form.classList.remove("invalid");
        text.innerHTML ="";
        text.style.color = "#000000";
    } else {
        form.classList.remove("valid");
        form.classList.add("invalid");
        text.innerHTML = "invalid email address";
        text.style.color = " #040136";
    }
    if (email == "") {
        form.classList.remove("valid");
        form.classList.remove("invalid");
        text.innerHTML = "";
        text.style.color = "#040136";
    }
}

function userIdValidation() {
    var form = document.getElementById("form");
    var user = document.getElementById("id").value;
    var text = document.getElementById("text1");
    var total = user.length;
    var pattern = /[0-9]/;
    if (user.match(pattern)) {
        if (user.length == 7) {
            form.classList.add("valid");
            form.classList.remove("invalid");
            text.innerHTML ="";
            text.style.color = " #040136"
        } else {
            form.classList.remove("valid");
            form.classList.add("invalid");
            text.innerHTML = "invalid StdID";
            text.style.color = " #040136";
        }

    } else {
        form.classList.remove("valid");
        form.classList.add("invalid");
        text.innerHTML = "invalid user identity";
        text.style.color = " #040136";
    }
    if (user == "") {
        form.classList.remove("valid");
        form.classList.remove("invalid");
        text.innerHTML = "";
        text.style.color = " #040136";
    }
}

