export function checkIfAdmin(navLinks , user){
    const ADMIN = 1; 
    if(user.role === ADMIN){
        const adminLink = document.createElement("a");
        adminLink.href = "http://localhost/HABIT-HEALTH-LOGGER/client/pages/admin.html";   
        adminLink.textContent = "Admin Panel";

        navLinks.appendChild(adminLink);
    }
}