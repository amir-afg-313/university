setTimeout(function () 
{ const successPopup = document.getElementById('successPopup'); 
    const errorPopup = document.getElementById('errorPopup'); 
    if (successPopup) { 
        successPopup.classList.add('popup-hide'); } 
    if (errorPopup) {
         errorPopup.classList.add('popup-hide'); } }, 4000);
 /* * Completely remove popup from page * after the hide animation finishes */ 
 setTimeout(function () { 
    const successPopup = document.getElementById('successPopup');
     const errorPopup = document.getElementById('errorPopup'); 
     if (successPopup) { successPopup.remove(); } 
     if (errorPopup) { errorPopup.remove(); } }, 4500);