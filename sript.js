// script.js
function toggleForm() {
  const form = document.getElementById("inscription");
  form.classList.toggle("hidden");
  form.scrollIntoView({ behavior: "smooth" });
}

document.getElementById("registerForm").addEventListener("submit", async function(e) {

  e.preventDefault(); 

  const data = {
    lname: document.getElementById("lname").value,
    fname: document.getElementById("fname").value,
    phone: document.getElementById("phone").value,
    adresse: document.getElementById("adresse").value,
    email: document.getElementById("email").value
  };

  try {

    const response = await fetch("register.php", {

      method: "POST",
      headers: {
        "Content-Type": "application/json"
      },
      body: JSON.stringify(data)

    });

    const result = await response.json();

    if (result.success) {
      alert(result.message);
      document.getElementById("registerForm").reset(); // Réinitialiser le formulaire
      document.getElementById("inscription").classList.add("hidden"); // Cacher le formulaire
    } else {
      alert("Erreur: " + result.message);
    }

  } catch (error) {

    alert("Erreur connexion serveur: " + error.message);

  }

});
