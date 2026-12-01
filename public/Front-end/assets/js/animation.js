// Floating bubbles generator
document.addEventListener("DOMContentLoaded", () => {
  const container = document.getElementById('bubbles-bg');
  if (container) {
    for (let i = 0; i < 25; i++) {
      const bubble = document.createElement('div');
      bubble.classList.add('bubble');
      const size = Math.random() * 80 + 20;
      bubble.style.width = `${size}px`;
      bubble.style.height = `${size}px`;
      bubble.style.left = `${Math.random() * 100}%`;
      bubble.style.background = `hsla(${Math.random() * 360}, 70%, 70%, 0.25)`; // har xil rang
      bubble.style.animationDuration = `${8 + Math.random() * 6}s`;
      bubble.style.animationDelay = `${Math.random() * 5}s`;
      container.appendChild(bubble);
    }
  }

  // Smooth fade-in effect
  document.querySelectorAll(".animate-fadeIn, .animate-slideUp").forEach(el => {
    el.style.opacity = 0;
    el.style.transform = "translateY(20px)";
    setTimeout(() => {
      el.style.transition = "all 1s ease";
      el.style.opacity = 1;
      el.style.transform = "translateY(0)";
    }, 100);
  });

  // Pulse effect on button hover
  const btn = document.querySelector(".pulse-on-hover");
  if (btn) {
    btn.addEventListener("mouseover", () => {
      btn.animate([{ transform: "scale(1)" }, { transform: "scale(1.05)" }, { transform: "scale(1)" }], {
        duration: 600,
        iterations: 1,
      });
    });
  }
});
