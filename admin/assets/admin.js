// custom cursor follower
const cursor = document.getElementById('cursor');
document.addEventListener('mousemove', e => {
  cursor.style.left = e.clientX + 'px';
  cursor.style.top = e.clientY + 'px';
});

// spawn flowers on move but throttled
let lastFlower = 0;
document.addEventListener('mousemove', e => {
  const now = Date.now();
  if (now - lastFlower > 150) {
    const flower = document.createElement('div');
    flower.classList.add('flower');
    flower.textContent = '🌸';
    flower.style.left = e.clientX + 'px';
    flower.style.top = e.clientY + 'px';
    document.body.appendChild(flower);
    setTimeout(() => flower.remove(), 1000);
    lastFlower = now;
  }
});

// ripple effect for cards
document.querySelectorAll('.card').forEach(card => {
  card.addEventListener('pointerdown', e => {
    // optional ripple logic, you can add class or style here
  });
});
