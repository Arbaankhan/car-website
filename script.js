// For search box

let search = document.querySelector(".search-box");
let search1 = document.querySelector("#search-icon");
search1.addEventListener("click", () => {
search.classList.toggle("active");
});

//  Dark Mode
const mode = document.querySelector(".fa-moon");
const body = document.querySelector("body");
mode.addEventListener("click", () => {
  body.classList.toggle("color");
});

// ********************Typing Script*********************************
document.addEventListener("DOMContentLoaded", function () {
  const texts = [
    "Welcome to our website!",
    "Explore our services.",
    "Learn more about us.",
    "Contact us for inquiries.",
  ];

  const typingTextElement = document.getElementById("typing-text");
  let textIndex = 0;
  let charIndex = 0;

  function typeWriter() {
    if (charIndex < texts[textIndex].length) {
      typingTextElement.textContent += texts[textIndex].charAt(charIndex);
      charIndex++;
      setTimeout(typeWriter, 100); // Adjust typing speed here (in milliseconds)
    } else {
      setTimeout(eraseText, 1500); // Wait before erasing text
    }
  }

  function eraseText() {
    if (charIndex > 0) {
      typingTextElement.textContent = texts[textIndex].substring(
        0,
        charIndex - 1
      );
      charIndex--;
      setTimeout(eraseText, 50); // Adjust erasing speed here (in milliseconds)
    } else {
      textIndex = (textIndex + 1) % texts.length; // Move to next text
      setTimeout(typeWriter, 500); // Delay before starting to type next text
    }
  }

  // Start typing effect
  typeWriter();
});

// Header
const header = document.getElementsByTagName("header");
window.addEventListener("scroll", () => {
  if(window.scrollY > 50){
    header.classList.add("scrolled");
  }else{
    header.classList.remove("scrolled");
  }
})

// *************************************___Preloaderr animation__******************************
document.addEventListener("DOMContentLoaded", function () {
  window.addEventListener("load", function () {
    const preloader = document.getElementById("preloader");
    const content = document.getElementById("content");
    preloader.style.display = "none";
    content.style.display = "block";
  });
});

const loader = document.getElementById("#preloader");
window.addEventListener("load", function () {
  loader.style.display = "none";
  loader.style.display = "block";
});











// Form js
document.addEventListener("DOMContentLoaded", function () {
  var form = document.getElementById("loginForm");

  form.addEventListener("submit", function (event) {
    event.preventDefault(); // Prevent form submission

    // Get input values
    var username = document.getElementById("username").value;
    var password = document.getElementById("password").value;

    // Simple validation (you can extend this)
    if (username.trim() === "" || password.trim() === "") {
      alert("Please enter both username and password.");
      return;
    }

    // Simulating login (replace with actual login logic)
    // Example: Using hardcoded values for demonstration
    if (username === "admin" && password === "password") {
      alert("Login successful! Welcome to my Website");
      // Redirect to dashboard or another page
      // window.location.href = 'dashboard.html';
    } else {
      alert("Invalid username or password. Please try again.");
    }
  });
});