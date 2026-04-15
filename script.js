function openLogin(){
    document.getElementById("loginModal").style.display="block";
}

function openSignup(){
    document.getElementById("signupModal").style.display="block";
}

function closeModal(){
    document.getElementById("loginModal").style.display="none";
    document.getElementById("signupModal").style.display="none";
}

function switchToSignup(){
    closeModal();
    openSignup();
}

function switchToLogin(){
    closeModal();
    openLogin();
}

function addToCart(){
    alert("Added to cart 🛒");
}