// AJAX job search
document.addEventListener("DOMContentLoaded", function () {
  const searchBox = document.getElementById("searchBox");
  if (searchBox) {
    searchBox.addEventListener("keyup", function () {
      let query = searchBox.value;

      const xhr = new XMLHttpRequest();
      xhr.open("GET", "search.php?q=" + query, true);
      xhr.onload = function () {
        if (this.status === 200) {
          document.getElementById("jobList").innerHTML = this.responseText;
        }
      };
      xhr.send();
    });
  }
});
