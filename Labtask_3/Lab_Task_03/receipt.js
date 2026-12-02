window.onload = function () {
  var name = localStorage.getItem("studentName");
  var books = JSON.parse(localStorage.getItem("books"));

  var output = "Name: " + name + "<br>Books:<br>";

  for (var i = 0; i < books.length; i++) {
    output += books[i] + "<br>";
  }

  var total = books.length * 400;
  output += "Total Deposit: " + total + " Taka";

  document.getElementById("receipt").innerHTML = output;
};

function goBack() {
  window.location.href = "index.html";
}
