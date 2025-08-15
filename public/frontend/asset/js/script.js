const sliderItem = document.querySelectorAll(".slider-item");
const sliderItems = document.querySelector(".slider-items");
const arrowRight = document.querySelector(".ri-arrow-right-fill");
const arrowLeft = document.querySelector(".ri-arrow-left-fill");
let i = 0;

function sliderMove(i) {
  sliderItems.style.left = -i * 100 + "%";
}

if (arrowRight !== null && arrowLeft !== null) {
  sliderItem.forEach((slideEl, index) => {
    slideEl.style.left = `${index * 100}%`;
  });

  sliderItems.style.left = "0%";

  arrowRight.addEventListener("click", () => {
    if (i < sliderItem.length - 1) {
      i++;
      sliderMove(i);
    } else {
      return false;
    }
  });

  arrowLeft.addEventListener("click", () => {
    if (i <= 0) {
      return false;
    }
    i--;
    sliderMove(i);
  });
}

// function autoSlider() {
//   if (i < sliderItem.length - 1) {
//     i++;
//     sliderMove(i);
//   } else {
//     i = 0;
//   }
// }

// setInterval(() => {
//   autoSlider();
// }, 4000);

// Menubar responsive
const menuBar = document.querySelector(".header-bar-icon");
const headerNav = document.querySelector(".header-nav");
menuBar.addEventListener("click", () => {
  headerNav.classList.toggle("active");
});

// Sticky header
window.addEventListener("scroll", () => {
  if (window.scrollY > 0) {
    document.querySelector("#header").classList.add("active");
  } else {
    document.querySelector("#header").classList.remove("active");
  }
});

// Click product image details
const imageSmall = document.querySelectorAll(".product-images-items img");
const imageMain = document.querySelector(".main-image");
for (let i = 0; i < imageSmall.length; i++) {
  imageSmall[i].addEventListener("click", () => {
    imageMain.src = imageSmall[i].src;
    imageSmall[i].classList.add("active");
    for (let j = 0; j < imageSmall.length; j++) {
      if (i !== j) {
        imageSmall[j].classList.remove("active");
      }
    }
  });
}

// Quantity product
const quanPlus = document.querySelector(".ri-add-line");
const quanMinus = document.querySelector(".ri-subtract-line");
const quanValue = document.querySelector(".quantity-input");
let qty = 1;

if (quanMinus !== null && quanPlus !== null) {
  quanPlus.addEventListener("click", () => {
    qty++;
    quanValue.value = qty;
  });
  quanMinus.addEventListener("click", () => {
    if (qty > 1) {
      qty--;
      quanValue.value = qty;
    }
  });
}
