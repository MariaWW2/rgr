

document.addEventListener("DOMContentLoaded", () => {
  const counter = document.getElementById("counter");
  const button = document.getElementById("toggle-desc");
  const cards = document.querySelectorAll(".card");

 
  if (counter) {
    counter.textContent = "Показано карточек: " + cards.length;
  }

  if (!button) return;

  button.addEventListener("click", () => {
    const hidden = document.body.classList.toggle("descs-hidden");
    button.textContent = hidden ? "Показать описания" : "Скрыть описания";
  });
});
