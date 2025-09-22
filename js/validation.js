function validateForm() {
    const password = document.querySelector("input[name='password']").value;
    const confirmPassword = document.querySelector("input[name='confirm_password']").value;
  
    if (password !== confirmPassword) {
      alert("Passwords do not match.");
      return false;
    }
  
    if (password.length < 6) {
      alert("Password should be at least 6 characters long.");
      return false;
    }
  
    return true;
  }