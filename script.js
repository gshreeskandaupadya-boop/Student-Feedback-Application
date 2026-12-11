$(document).ready(function () {
  $("#feedbackForm").on("submit", function (event) {
    const student = $("#student").val().trim();
    const comments = $("#comments").val().trim();

    if (student.length < 2 || comments.length < 3) {
      event.preventDefault();
      alert("Please enter your name and a short feedback message.");
    }
  });

  $("input, select, textarea").on("focus", function () {
    $(this).css("background-color", "#f8fbff");
  }).on("blur", function () {
    $(this).css("background-color", "white");
  });
});
