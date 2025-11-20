// login
document.addEventListener("DOMContentLoaded", function () {
    const loginForm = document.getElementById("loginForm");

    if (loginForm) {
        loginForm.addEventListener("submit", function () {
            let user = document.getElementById("username").value.trim();
            let pass = document.getElementById("password").value.trim();

            if (user === "" || pass === "") {
                alert("Please enter both username and password.");
                return false;
            }
            return true;
        });
    }
});

//confirm attendance
document.addEventListener("DOMContentLoaded", function () {
    const attendanceForm = document.getElementById("attendanceForm");

    if (attendanceForm) {
        attendanceForm.addEventListener("submit", function () {
            return confirm("Are you sure you want to submit attendance?");
        });
    }
});

//confim add student
document.addEventListener("DOMContentLoaded", function () {
    const studentForm = document.getElementById("studentForm");

    if (studentForm) {
        studentForm.addEventListener("submit", function () {
            return confirm("Add this student?");
        });
    }
});


