const cartIcon=document.querySelector("#cart-icn");
const cart=document.querySelector(".cart");
const cartClose=document.querySelector("#close-icon");
cartIcon.addEventListener("click",()=>cart.classList.add("active"));
cartClose.addEventListener("click",()=>cart.classList.remove("active"));

const addCartButtons = document.querySelectorAl1(".add-to-cart");
addCartButtons.forEach(button =>{
button.addEventListener("click", event =>{
	const productBox = event.target.closest(".productinfo text-center");
	addToCart(productBox);
});
});

const cartContent = document.querySelector(".cart-content");
const addToCart = productBox =>{
const productImgSrc = productBox.querySelector("img").src;
const productTitle = productBox.querySelector(".title").textContent;
const productprice = productBox.querySelector(".price").textContent;
const cartBox = document.createElement("div");
cartBox.classList.add("cart-box");
cartBox.innerHTML =`
<img src=${productImgSrc} class="cart-img"></div>
							<div class="cart-detail">
								<h2 class="product-title">${productTitle}</h2>
								<span class="cart-price">${productprice}</span>
								<div class="cart-quantity">
									<button id="decrement">-</button>
									<span class="number">1</span>
									<button id="increment">+</button>
								</div>
							</div>
							<button class="cart-remove">X</button>
							
`;
cartContent.appendChild(cartBox);
};