
let headerel=document.querySelector('.header');
let btnNavEl=document.querySelector('.btn-mobile-nav');


btnNavEl.addEventListener("click",function () {
    headerel.classList.toggle("open-nav");
});

function closePopup() {
    const Popup=document.querySelector('.popup-overlay');
   
  if(!Popup){
  return;
  }
  Popup.classList.add("closing");
  setTimeout(function () {
    Popup.remove();
    window.history.replaceState({},document.title,"apply.php");

  },350);
    
}
