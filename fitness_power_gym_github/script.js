// Mobile navigation
const menuToggle = document.getElementById("menuToggle");
const mainNav = document.getElementById("mainNav");

menuToggle.addEventListener("click", () => {
  const isOpen = mainNav.classList.toggle("open");
  menuToggle.setAttribute("aria-expanded", String(isOpen));
});

mainNav.querySelectorAll("a").forEach(link => {
  link.addEventListener("click", () => {
    mainNav.classList.remove("open");
    menuToggle.setAttribute("aria-expanded", "false");
  });
});

// Automatically put the selected membership plan into the enquiry form.
document.querySelectorAll(".join-plan").forEach(button => {
  button.addEventListener("click", () => {
    const selectedPlan = button.dataset.plan;
    document.getElementById("plan").value = selectedPlan + " membership";
  });
});

// Update the footer year.
document.getElementById("year").textContent = new Date().getFullYear();

// This static GitHub Pages site has no server or database.
// The enquiry is prepared in the visitor's email application.
document.getElementById("enquiryForm").addEventListener("submit", event => {
  event.preventDefault();

  const name = document.getElementById("name").value.trim();
  const email = document.getElementById("email").value.trim();
  const plan = document.getElementById("plan").value;
  const message = document.getElementById("message").value.trim();

  // IMPORTANT: Replace this sample address with the gym's real email address.
  const gymEmail = "YOUR-GYM-EMAIL@example.com";

  if (gymEmail === "YOUR-GYM-EMAIL@example.com") {
    alert("The website is ready, but the gym email address has not been added yet. Open script.js and replace YOUR-GYM-EMAIL@example.com with your real email address.");
    return;
  }

  const subject = encodeURIComponent("FITNESS POWER GYM enquiry - " + plan);
  const body = encodeURIComponent(
    "Name: " + name + "\nEmail: " + email + "\nInterested in: " + plan + "\nMessage: " + message
  );

  window.location.href = "mailto:" + gymEmail + "?subject=" + subject + "&body=" + body;
});
