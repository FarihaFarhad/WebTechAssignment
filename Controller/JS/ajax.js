function submitForm(){
    document.getElementById("successMessage").innerHTML = "";
    document.getElementById("errorMessage").innerHTML = "";
    document.getElementById("err_emp_name").innerHTML = "";
    document.getElementById("err_emp_id").innerHTML = "";
    document.getElementById("err_att_date").innerHTML = "";
    document.getElementById("err_att_status").innerHTML = "";

    var emp_name = document.getElementById("emp_name").value;
    var emp_id = document.getElementById("emp_id").value;
    var att_date = document.getElementById("att_date").value;
    var att_status = document.getElementById("att_status").value;

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(){
        if(this.readyState==4 && this.status==200){
            var response = JSON.parse(this.responseText);

            if(response.errors){
                if(response.errors.emp_name){ document.getElementById("err_emp_name").innerHTML = response.errors.emp_name; }
                if(response.errors.emp_id){ document.getElementById("err_emp_id").innerHTML = response.errors.emp_id; }
                if(response.errors.att_date){ document.getElementById("err_att_date").innerHTML = response.errors.att_date; }
                if(response.errors.att_status){ document.getElementById("err_att_status").innerHTML = response.errors.att_status; }
            }

            if(response.success){
                document.getElementById("successMessage").innerHTML = response.success;
            }

            if(response.error){
                document.getElementById("errorMessage").innerHTML = response.error;
            }

            if(response.records){
                var tbody = document.getElementById("attendanceBody");
                tbody.innerHTML = "";
                for(var i=0; i<response.records.length; i++){
                    var row = response.records[i];
                    tbody.innerHTML += "<tr><td>"+row.id+"</td><td>"+row.emp_name+"</td><td>"+row.emp_id+"</td><td>"+row.att_date+"</td><td>"+row.att_status+"</td><td><button onclick='deleteRecord("+row.id+")'>Delete</button></td></tr>";
                }
            }
        }
    }
    xhttp.open("POST","attendanceController.php",true);
    xhttp.setRequestHeader("content-type","application/x-www-form-urlencoded");
    xhttp.send("action=add&emp_name="+emp_name+"&emp_id="+emp_id+"&att_date="+att_date+"&att_status="+att_status);
}

function deleteRecord(id){
    document.getElementById("successMessage").innerHTML = "";
    document.getElementById("errorMessage").innerHTML = "";

    var xhttp = new XMLHttpRequest();
    xhttp.onreadystatechange = function(){
        if(this.readyState==4 && this.status==200){
            var response = JSON.parse(this.responseText);

            if(response.success){ document.getElementById("successMessage").innerHTML = response.success; }
            if(response.error){ document.getElementById("errorMessage").innerHTML = response.error; }

            if(response.records){
                var tbody = document.getElementById("attendanceBody");
                tbody.innerHTML = "";
                for(var i=0; i<response.records.length; i++){
                    var row = response.records[i];
                    tbody.innerHTML += "<tr><td>"+row.id+"</td><td>"+row.emp_name+"</td><td>"+row.emp_id+"</td><td>"+row.att_date+"</td><td>"+row.att_status+"</td><td><button onclick='deleteRecord("+row.id+")'>Delete</button></td></tr>";
                }
            }
        }
    }
    xhttp.open("POST","attendanceController.php",true);
    xhttp.setRequestHeader("content-type","application/x-www-form-urlencoded");
    xhttp.send("action=delete&id="+id);
}