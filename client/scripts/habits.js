import { handleError } from "../utils/handleError.js";
import { checkIfLoggedIn } from "../utils/checkIfLoggedIn.js";
import { checkIfAdmin } from "../utils/checkIfAdmin.js";

// DOM elements
const allHabitsElem = document.getElementById("allHabits");
const addHabitsBtn = document.getElementById("addHabitsBtn");
const addedHabitsElem = document.getElementById("yourHabits");
const aLoginElem = document.getElementById("loginLink");
const navLinks = document.getElementById("navbarLinks");


// get user
let user = JSON.parse(localStorage.getItem('token'));
checkIfLoggedIn(user , aLoginElem);

if(!user){
    window.location.href = LOGIN_PAGE;
}

// check if account activated?
if(user.activated === 0){// => true 
    alert("Your account has been deactivated");
    localStorage.clear();
    window.location.href = LOGIN_PAGE;
}

checkIfAdmin(navLinks , user);


// states
let unAddedHabits = [];
let addedHabits = [];
let selectedHabitIds = new Set();

addHabitsBtn.addEventListener("click", async () => {
    if(!user) return;// not logged in

    if (selectedHabitIds.size === 0) {
        alert("Please select at least one habit");
        return;
    }

    const idsToAdd = Array.from(selectedHabitIds);
    try {
        await axios.post(`${BASE_URL}/habit/addHabits/${user.id}`, {
            habitIds: idsToAdd
        });
        // move to activated list
        const newlyActivated = unAddedHabits.filter(h =>
            idsToAdd.includes(h.id)
        );
        // push all newly activated to activated list
        addedHabits.push(...newlyActivated);

        // remove from deactivated
        unAddedHabits = unAddedHabits.filter(
            h => !idsToAdd.includes(h.id)
        );

        // reset selection
        selectedHabitIds.clear();
        document
            .querySelectorAll(".habit-container.selected")
            .forEach(div => div.classList.remove("selected"));

        // rerender 
        populateUnAddedHabitsContainer();
        populateAddedHabitsContainer();
    } catch (err) {
        handleError(err);
    }
});

const loadUnAddeddHabits = async () => {
    if(!user) return;// not logged in

    try {
        const results = await axios.get(`${BASE_URL}/habit/getUnaddedHabits/${user.id}`);
        unAddedHabits = results.data || [];
        console.log(unAddedHabits);
    } catch (err) {
        handleError(err);
    }
};

const loadAddedHabits = async () => {
    if(!user) return;// not logged in

    try {
        const results = await axios.get(`${BASE_URL}/habit/getAddedHabits/${user.id}`);
        addedHabits = results.data || [];
        
    } catch (err) {
        handleError(err);
    }
};

const populateUnAddedHabitsContainer = () => {
    const html = unAddedHabits
        .map(h => `<div class="habit-container" data-id="${h.id}">${h.name}</div>`)
        .join("");

    allHabitsElem.innerHTML = html;

    // CLICK LISTENERS
    document.querySelectorAll(".habit-container").forEach(div => {
        div.addEventListener("click", () => {
            const habitId = parseInt(div.dataset.id);

            if (selectedHabitIds.has(habitId)) {
                selectedHabitIds.delete(habitId);
                div.classList.remove("selected");
            } else {
                selectedHabitIds.add(habitId);
                div.classList.add("selected");
            }
        });
    });
};
const populateAddedHabitsContainer = () => {
    let html = `
        <table>
            <thead>
                <tr>
                    <th>Habit</th>
                    <th>Points</th>
                    <th>Toggle</th>
                    <th>Status</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
    `;

    html += addedHabits
        .map(h => `
            <tr>
                <td>${h.name}</td>
                <td>${h.points ?? 0}</td>
                <td>
                    <button data-id="${h.id}" data-activated = ${h.activated} class="toggleBtn">
                     ${h.activated === 1 ? "Deactivate" : "Activate"}
                    </button>
                </td>
                <td>${h.activated === 1 ? "Tracked" : "Not Tracked"}</td>
                <td>
                    <button data-id="${h.id}" class="toggleBtn deleteBtn">
                        Delete
                    </button>
                </td>
            </tr>
        `)
        .join("");

    html += `</tbody></table>`;

    addedHabitsElem.innerHTML = html;

    // mount listeners
    document.querySelectorAll(".toggleBtn").forEach(btn => {
        btn.addEventListener("click", async () => {
            const habitId = parseInt(btn.dataset.id);
            const activate = parseInt(btn.dataset.activated);
            try {
                await axios.post(`${BASE_URL}/habit/toggle${activate === 0 ? "Activate" : "Deactivate"}/${user.id}/${habitId}`);

                // move habit
                const target = addedHabits.find(h => h.id === habitId);
                target.activated = activate === 0 ? 1 : 0;// switch activated mode
                // rerender
                populateAddedHabitsContainer();
            }catch (err){
                handleError(err);
            }
        });
    });

    document.querySelectorAll(".deleteBtn").forEach(btn =>{
        btn.addEventListener('click' , async () =>{
            const habitId = parseInt(btn.dataset.id);
            try{
                await axios.post(`${BASE_URL}/habit/deleteHabit/${user.id}/${habitId}`);

                const target = addedHabits.find(h => h.id === habitId);
                addedHabits = addedHabits.filter(h => h.id !== habitId);
                unAddedHabits.push(target);


                //rerender
                populateAddedHabitsContainer();
                populateUnAddedHabitsContainer();
            }catch (err){
                handleError(err);
            }
        });
    });
};

const init = async () => {
    if(!user) return;// not logged in

    await loadUnAddeddHabits();
    await loadAddedHabits();
    populateUnAddedHabitsContainer();
    populateAddedHabitsContainer();
};

init();
