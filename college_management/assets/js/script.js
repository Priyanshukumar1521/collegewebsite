document.addEventListener("DOMContentLoaded", () => {
  const toggle = document.querySelector(".toggle-sidebar");
  const sidebar = document.querySelector(".sidebar");

  if (toggle && sidebar) {
    toggle.addEventListener("click", () => {
      sidebar.classList.toggle("hidden");
    });
  }
});


const counters = document.querySelectorAll(".counter");
counters.forEach((counter) => {
  counter.innerText = "0";
  const update = () => {
    const target = +counter.getAttribute("data-target");
    const count = +counter.innerText;
    const increment = target / 100;

    if (count < target) {
      counter.innerText = `${Math.ceil(count + increment)}`;
      setTimeout(update, 20);
    } else {
      counter.innerText = target;
    }
  };
  update();
});

const lightbox = document.getElementById("lightbox");
const lightboxImg = document.getElementById("lightbox-img");
const triggers = document.querySelectorAll(".lightbox-trigger");

triggers.forEach((trigger) => {
  trigger.addEventListener("click", () => {
    lightbox.style.display = "block";
    lightboxImg.src = trigger.dataset.img;
  });
});

document.querySelector(".close").onclick = () => {
  lightbox.style.display = "none";
};

window.onclick = (e) => {
  if (e.target === lightbox) {
    lightbox.style.display = "none";
  }
};
