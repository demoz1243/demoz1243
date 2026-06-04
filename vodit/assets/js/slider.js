/* Слайдер: автопрокрутка каждые 3 секунды, вперёд/назад, точки */
(function () {
  const slider = document.querySelector('.slider');
  if (!slider) return;

  const track = slider.querySelector('.slider-track');
  const slides = slider.querySelectorAll('.slide');
  const dots = slider.querySelectorAll('.slider-dots .dot');
  const total = slides.length;
  let index = 0;
  let timer = null;

  function go(i) {
    index = (i + total) % total;
    track.style.transform = `translateX(-${index * 100}%)`;
    dots.forEach((d, k) => d.classList.toggle('active', k === index));
  }
  function next() { go(index + 1); }
  function prev() { go(index - 1); }

  function start() { timer = setInterval(next, 3000); }   // автопереключение 3 сек
  function stop()  { clearInterval(timer); }
  function restart() { stop(); start(); }

  slider.querySelector('.next').addEventListener('click', () => { next(); restart(); });
  slider.querySelector('.prev').addEventListener('click', () => { prev(); restart(); });
  dots.forEach((d, k) => d.addEventListener('click', () => { go(k); restart(); }));

  // Пауза при касании/наведении
  slider.addEventListener('mouseenter', stop);
  slider.addEventListener('mouseleave', start);

  go(0);
  start();
})();
