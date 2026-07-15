document.addEventListener('DOMContentLoaded', function () {
  const starsContainer = document.getElementById('stars');
  const hint = document.getElementById('ratingHint');
  const ratingInput = document.getElementById('ratingInput');
  const categoriesInput = document.getElementById('categoriesInput');

  const labels = ['', 'Décevant', 'Peut mieux faire', 'Correct', 'Très agréable', "Un séjour d'exception"];
  const selectedCategories = new Set();

  // --- Génère les 5 étoiles ---
  for (let i = 1; i <= 5; i++) {
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = 'star-btn';
    btn.dataset.value = i;
    btn.innerHTML = `<svg viewBox="0 0 24 24"><path class="star-path" d="M12 2 L14.6 9 L22 9.4 L16.2 14 L18.2 21 L12 17 L5.8 21 L7.8 14 L2 9.4 L9.4 9 Z"/></svg>`;
    btn.addEventListener('click', () => {
      ratingInput.value = i;
      document.querySelectorAll('.star-btn').forEach(s => {
        s.classList.toggle('active', +s.dataset.value <= i);
      });
      hint.textContent = labels[i];
    });
    starsContainer.appendChild(btn);
  }

  // --- Sélection des catégories (chips) ---
  document.querySelectorAll('.chip').forEach(chip => {
    chip.addEventListener('click', () => {
      const value = chip.dataset.chip;
      chip.classList.toggle('active');
      if (selectedCategories.has(value)) {
        selectedCategories.delete(value);
      } else {
        selectedCategories.add(value);
      }
      categoriesInput.value = Array.from(selectedCategories).join(',');
    });
  });

  // --- Empêche l'envoi du formulaire sans note ---
  const form = document.querySelector('form');
  form.addEventListener('submit', (e) => {
    if (parseInt(ratingInput.value, 10) < 1) {
      e.preventDefault();
      hint.textContent = 'Merci de sélectionner une note avant d\'envoyer.';
      hint.style.color = '#B65C38';
    }
  });
});
