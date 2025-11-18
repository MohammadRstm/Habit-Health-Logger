export function checkIfLoggedIn(user , aLoginElem){
    if(user){
        aLoginElem.innerHTML = "Logout";
        aLoginElem.href = "#"; 
        aLoginElem.addEventListener("click", (e) => {
            e.preventDefault();
            localStorage.removeItem("token"); 
            window.location.reload(); 
        });
    }
}