let loginTab = document.getElementById("login-tab");
let signupTab = document.getElementById("signup-tab");
let loginForm = document.getElementById("login-form");
let signupForm = document.getElementById("signup-form");

// Login and Signup
if (loginTab && signupTab && loginForm && signupForm) {
  loginTab.addEventListener("click", function () {
    loginForm.style.display = "block";
    signupForm.style.display = "none";

    loginTab.classList.add("active");
    signupTab.classList.remove("active");
  });

  signupTab.addEventListener("click", function () {
    signupForm.style.display = "block";
    loginForm.style.display = "none";

    signupTab.classList.add("active");
    loginTab.classList.remove("active");
  });
}

//? Profile
let profileForm = document.getElementById("profileForm");

if (profileForm) {
  profileForm.addEventListener("submit", function (event) {
    event.preventDefault();

    let fullName = document.getElementById("fullName").value;
    let username = document.getElementById("username").value;
    let email = document.getElementById("email").value;
    let phone = document.getElementById("phone").value;
    let address = document.getElementById("address").value;

    document.getElementById("sidebarName").textContent = fullName;
    document.getElementById("sidebarEmail").textContent = email;
    profileForm.reset();
    document.getElementById("message").textContent =
      "Profile updated successfully!";
  });
}

// Profile Picture
let profilePicture = document.getElementById("profilePicture");

if (profilePicture) {
  profilePicture.addEventListener("change", function () {
    let file = profilePicture.files[0];

    if (file) {
      let imageURL = URL.createObjectURL(file);

      document.getElementById("sidebarImage").src = imageURL;
    }
  });
}
