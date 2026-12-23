
const filterButtons = document.querySelectorAll('.ul_cat button');
const productCards = document.querySelectorAll('.p_card');

function filterProducts(category) {
  productCards.forEach(card => {
    if (card.dataset.category === category) {
      card.classList.remove('hidden');
    } else {
      card.classList.add('hidden');
    }
  });
}

filterButtons.forEach(btn => {
  btn.addEventListener('click', () => {
    // Убираем active у всех кнопок и добавляем на нажатую
    filterButtons.forEach(b => b.classList.remove('active'));
    btn.classList.add('active');

    // Показываем только выбранную категорию
    filterProducts(btn.dataset.category);
  });
});

// Сразу при загрузке показываем категорию активной кнопки ("Пицца")
const initialActive = document.querySelector('.ul_cat button.active');
if (initialActive) {
  filterProducts(initialActive.dataset.category);
}