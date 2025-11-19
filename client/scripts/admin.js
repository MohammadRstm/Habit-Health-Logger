import { handleError } from "../utils/handleError.js";
import { checkIfLoggedIn } from "../utils/checkIfLoggedIn.js";
import { checkIfAdmin } from "../utils/checkIfAdmin.js";




// Dom elements
const usersTable = document.getElementById("usersTable");
const aLoginElem = document.getElementById("loginLink");
const navLinks = document.getElementById("navbarLinks");


// get user
const user = JSON.parse(localStorage.getItem('token'));
checkIfLoggedIn(user , aLoginElem);

if(!user){
    window.location.href = "http://localhost/Habit-Health-Logger/client/pages/login.html";
}

checkIfAdmin(navLinks , user);

// here we must make sure only admins can access
if(user.role !== ADMIN){
    window.location.herf = "http://localhost/Habit-Health-Logger/client/pages/login.html";
}

// states 
let users = [];


const loadUsers = async () =>{
    try{
        const results = await axios.get(`${BASE_URL}/user/getAllUsers/${user.id}`);
        const data = results.data.data;
        console.log(results);
        if(data){
            users = data;
            populateUsersTable();
        }
    }catch(err){
        handleError(err);
    }
}



const populateUsersTable = () => {
    if (!users || users.length === 0) {
        usersTable.innerHTML = "No users";
        return;
    }

    let html = `
        <table>
            <thead>
                <th>Id</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Date of birth</th>
                <th>Account Status</th>
                <th>Action</th>
                <th>Delete</th>
            </thead>
            <tbody>
    `;

    users.forEach(u => {
        html += `
            <tr>
                <td>${u.id}</td>
                <td>${u.first_name}</td>
                <td>${u.last_name}</td>
                <td>${u.date_of_birth}</td>
                <td>${u.activated ? "Activated" : "Deactivated"}</td>
                
                <td>
                    ${u.activated 
                        ? `<button class="toggle-btn deactivate-btn" data-id="${u.id}">Deactivate</button>`
                        : `<button class="toggle-btn activate-btn" data-id="${u.id}">Activate</button>`
                    }
                </td>

                <td>
                    <button class="delete-btn" data-id="${u.id}">Delete</button>
                </td>
            </tr>
        `;
    });

    html += `
            </tbody>
        </table>
    `;

    usersTable.innerHTML = html;

    mountListeners();
};


// ⭐ MOUNT LISTENERS ⭐
const mountListeners = () => {

    // activate user
    document.querySelectorAll(".activate-btn").forEach(btn => {
        btn.addEventListener("click", async () => {
            const id = btn.dataset.id;

            try {
                await axios.put(`${BASE_URL}/user/toggle/${id}/1`);
                await loadUsers(); // reload table
            } catch (err) {
                handleError(err);
            }
        });
    });

    // deactivate user
    document.querySelectorAll(".deactivate-btn").forEach(btn => {
        btn.addEventListener("click", async () => {
            const id = btn.dataset.id;

            try {
                await axios.put(`${BASE_URL}/user/toggle/${id}/${0}`);
                await loadUsers(); 
            } catch (err) {
                handleError(err);
            }
        });
    });

    // delete user
    document.querySelectorAll(".delete-btn").forEach(btn => {
        btn.addEventListener("click", async () => {
            const id = btn.dataset.id;

            if (!confirm("Are you sure you want to delete this user?")) return;

            try {
                await axios.delete(`${BASE_URL}/user/delete/${id}`);
                await loadUsers(); 
            } catch (err) {
                handleError(err);
            }
        });
    });
};











const init = async () =>{
    if(!user) return;
    await loadUsers();
    populateUsersTable();
}

init();