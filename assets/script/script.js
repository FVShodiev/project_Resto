(() => {
  const menuSection = document.querySelector('#menu.cards-section--menu') || document;
  const filterButtons = [...menuSection.querySelectorAll('.ul_cat button[data-category]')];
  const productCards = [...menuSection.querySelectorAll('.cards-grid .card--menu[data-category]')];

  if (!filterButtons.length || !productCards.length) return;

  function setActiveButton(activeBtn) {
    filterButtons.forEach((btn) => {
      const isActive = btn === activeBtn;
      btn.classList.toggle('active', isActive);
      btn.setAttribute('aria-pressed', String(isActive));
    });
  }

  function filterProducts(category) {
    productCards.forEach((card) => {
      const matches = category === 'all' || card.dataset.category === category;
      card.classList.toggle('hidden', !matches);
    });
  }

  const categoryNav = menuSection.querySelector('.ul_cat');
  categoryNav?.addEventListener('click', (event) => {
    const btn = event.target.closest('button[data-category]');
    if (!btn || !menuSection.contains(btn)) return;

    setActiveButton(btn);
    filterProducts(btn.dataset.category);
  });

  const initialActive =
    filterButtons.find((btn) => btn.classList.contains('active')) || filterButtons[0];

  setActiveButton(initialActive);
  filterProducts(initialActive.dataset.category);
})();
