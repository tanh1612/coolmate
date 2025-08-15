const menuLi = document.querySelectorAll(
  ".admin__sidebar-content > ul > li > a"
);
const subMenu = document.querySelectorAll(".sub-menu");

for (let index = 0; index < menuLi.length; index++) {
  menuLi[index].addEventListener("click", (e) => {
    e.preventDefault();

    for (let i = 0; i < subMenu.length; i++) {
      subMenu[i].setAttribute("style", "height = 0");
    }

    const subMenuHeight = menuLi[index].parentNode.querySelector(
      "ul .sub-menu__items"
    ).offsetHeight;
    menuLi[index].parentNode
      .querySelector("ul")
      .setAttribute("style", "height:" + subMenuHeight + "px");
  });
}
