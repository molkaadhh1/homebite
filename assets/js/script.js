let navbar = document.querySelector('.header .flex .navbar');

document.querySelector('#menu-btn').onclick = () =>{
   navbar.classList.toggle('active');
}

let account = document.querySelector('.user-account');

document.querySelector('#user-btn').onclick = () =>{
   account.classList.add('active');
}

document.querySelector('#close-account').onclick = () =>{
   account.classList.remove('active');
}

let myOrders = document.querySelector('.my-orders');

document.querySelector('#order-btn').onclick = () =>{
   myOrders.classList.add('active');
}

document.querySelector('#close-orders').onclick = () =>{
   myOrders.classList.remove('active');
}

let cart = document.querySelector('.shopping-cart');

document.querySelector('#cart-btn').onclick = () =>{
   cart.classList.add('active');
}

document.querySelector('#close-cart').onclick = () =>{
   cart.classList.remove('active');
}

window.onscroll = () =>{
   navbar.classList.remove('active');
   myOrders.classList.remove('active');
   cart.classList.remove('active');
};

let slides = document.querySelectorAll('.home-bg .home .slide-container .slide');
let index = 0;

function next(){
   slides[index].classList.remove('active');
   index = (index + 1) % slides.length;
   slides[index].classList.add('active');
}

function prev(){
   slides[index].classList.remove('active');
   index = (index - 1 + slides.length) % slides.length;
   slides[index].classList.add('active');
}

let accordion = document.querySelectorAll('.faq .accordion-container .accordion');

accordion.forEach(acco =>{
   acco.onclick = () =>{
      accordion.forEach(remove => remove.classList.remove('active'));
      acco.classList.add('active');
   }
});

// Custom dialogues implementation
function showCustomConfirm(message, onConfirm) {
   const modal = document.getElementById('custom-confirm-modal');
   const msgEl = document.getElementById('custom-confirm-message');
   const yesBtn = document.getElementById('custom-confirm-yes');
   const noBtn = document.getElementById('custom-confirm-no');
   
   if (!modal || !msgEl || !yesBtn || !noBtn) return;
   
   msgEl.textContent = message;
   modal.classList.add('active');
   
   const handleYes = () => {
      modal.classList.remove('active');
      cleanup();
      if (onConfirm) onConfirm();
   };
   
   const handleNo = () => {
      modal.classList.remove('active');
      cleanup();
   };
   
   const cleanup = () => {
      yesBtn.removeEventListener('click', handleYes);
      noBtn.removeEventListener('click', handleNo);
   };
   
   yesBtn.addEventListener('click', handleYes);
   noBtn.addEventListener('click', handleNo);
}

function showCustomAlert(message, onOk) {
   const modal = document.getElementById('custom-alert-modal');
   const msgEl = document.getElementById('custom-alert-message');
   const okBtn = document.getElementById('custom-alert-ok');
   
   if (!modal || !msgEl || !okBtn) return;
   
   msgEl.textContent = message;
   modal.classList.add('active');
   
   const handleOk = () => {
      modal.classList.remove('active');
      okBtn.removeEventListener('click', handleOk);
      if (onOk) onOk();
   };
   
   okBtn.addEventListener('click', handleOk);
}

// Display queued backend messages
document.addEventListener('DOMContentLoaded', () => {
   if (window.backendMessages && window.backendMessages.length > 0) {
      // Display them sequentially or just show the first one, or display them in a list.
      // Usually, showing them one after another or showing them in a single modal is best.
      // Let's show them sequentially by chain calling them!
      let index = 0;
      const displayNext = () => {
         if (index < window.backendMessages.length) {
            showCustomAlert(window.backendMessages[index], () => {
               index++;
               displayNext();
            });
         }
      };
      displayNext();
   }
});