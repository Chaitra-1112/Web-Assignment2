$(document).ready(function () {
  $("#registrationForm").css("border", "2px solid black");

  $("#name").focus(function () {
    $(this).css("background-color", "#eeeeee");
  });

  $("#name").blur(function () {
    $(this).css("background-color", "white");
  });
});

document
  .getElementById("registrationForm")
  .addEventListener("submit", function (event) {
    var name = document.getElementById("name").value;
    var phone = document.getElementById("phone").value;
    var course = document.getElementById("course").value;

    if (name == "") {
      alert("Please enter your name");
      event.preventDefault();
      return;
    }

    if (phone == "") {
      alert("Please enter your phone number");
      event.preventDefault();
      return;
    }

    if (course == "") {
      alert("Please select a course");
      event.preventDefault();
      return;
    }
  });
