function validateLoginForm() {
  const username = document.forms["loginForm"]["username"].value;
  const password = document.forms["loginForm"]["password"].value;

  if (username === "" || password === "") {
    alert("Both fields are required!");
    return false;
  }
  return true;
}
