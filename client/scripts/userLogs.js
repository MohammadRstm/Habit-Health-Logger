import { checkIfLoggedIn } from "../utils/checkIfLoggedIn.js";
import { handleError } from "../utils/handleError.js";
import { checkIfAdmin } from "../utils/checkIfAdmin.js";

// DOM elements
const logsTabelElem = document.getElementById("logsTable");
const aLoginElem = document.getElementById("loginLink");
const navLinks = document.getElementById("navbarLinks");

// get user
const user = JSON.parse(localStorage.getItem('token'));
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
let userLogs = [];// used to manage user logs
let toBeEdited = 0;// used to manage if a log is currently being edited or not
let reviewDetails = null;// used to manage reveiwing/editing ai response to a log
let details_id = null;


// which fields we display incase of a response review 
const REVIEW_FIELDS = {
    sleep_duration_minutes: "Sleep (minutes)",
    exercise_duration_minutes: "Exercise Duration",
    exercise_type: "Exercise Type",
    steps: "Steps",
    meals_count: "Meals Count",
    water_ml: "Water (ml)",
    estimated_calories: "Calories",
    food_items: "Food Items",
    coffee_count: "Coffees",
    energy_drinks_count: "Energy Drinks",
    caffeine_mg_estimate: "Caffeine (mg)",
    mood: "Mood",
    stress_level: "Stress Level",
    notes: "Notes",
    screen_time_minutes: "Screen Time",
    study_minutes: "Study Minutes",
    work_minutes: "Work Minutes",
    custom_habits: "Custom Habits",
    alcohol_ml: "Alcohol (ml)",
    cigarettes_count: "Cigarettes"
};


const getUserLogs = async () =>{
    try{
        const results = await axios.get(`${BASE_URL}/entry/userLogs/${user.id}`);
        const data = results.data.data;
        if(data){
            userLogs = data;
        }
    }catch(err){
        handleError(err);
    }
}


const populateLogsTable = () =>{

    if(userLogs.length === 0){
        logsTabelElem.innerHTML = "No logs for now. Make sure to log your health habits so we can record it.";
        return;
    }

    let html = `<table>
                    <thead>
                        <th>Id</th>
                        <th>Content</th>
                        <th>Date</th>
                        <th>Delete</th>
                        <th>Edit</th>
                        <th>Review Response</th>
                    </thead>
                    <tbody>`;

    userLogs.forEach(l => {
        html += `
            <tr>
                <td> ${l.id} </td>
                <td> ${
                        toBeEdited === l.id ?
                            `<textarea id="rawTextInput">${l.raw_text}</textarea>`
                        :
                            l.raw_text 
                    } 
                </td>
                <td> ${l.entry_date} </td>
                <td><button data-id=${l.id} class="deleteEntryBtn">Delete Entry</button></td>
                <td>
                    ${toBeEdited === l.id ? 
                        `<button data-id="${l.id}" id="submitEntryBtn">Submit</button>`
                        :
                        `<button data-id="${l.id}" class="editModeBtn">Edit Entry </button>`
                    }                 
                </td>
                <td><button data-id="${l.id}" class="review-response-btn">Review Response </button></td>
            </tr>
        `;
    });

    html += "</tbody> </table>";

    logsTabelElem.innerHTML = html;

    // add listeners
    document.querySelectorAll(".deleteEntryBtn")
            .forEach(btn =>{
                btn.addEventListener('click' , async() => {
                    const entryId = parseInt(btn.dataset.id);
                    try{
                        await axios.post(`${BASE_URL}/entry/deleteEntry/${entryId}`);
                        // remove from state
                        userLogs = userLogs.filter(l => l.id !== entryId);
                        // re render
                        populateLogsTable();
                    }catch(err){
                        handleError(err);
                    }
                });
            });

    document.querySelectorAll(".editModeBtn")
            .forEach(btn => {
                btn.addEventListener('click' , () =>{
                    toBeEdited = parseInt(btn.dataset.id);
                    // re render
                    populateLogsTable();

                    // mount listeners 
                    const submitBtn =  document.getElementById("submitEntryBtn");
                    submitBtn.addEventListener('click' , async () => {
                            const entryId = parseInt(submitBtn.dataset.id);
                            const rawTextInput = document.getElementById("rawTextInput").value;
                            try{
                                await axios.post(`${BASE_URL}/entry/updateEntry/${user.id}/${entryId}` , {
                                    newRawText : rawTextInput
                                });

                                // update in list
                                userLogs.forEach(l =>{
                                    if(l.id === entryId){
                                        l.raw_text = rawTextInput;
                                    }
                                });
                                toBeEdited = 0; // reset state
                                // re render
                                populateLogsTable();
                            }catch(err){
                                handleError(err);
                            }
                        });
                    });
                });
    document.querySelectorAll(".review-response-btn")
            .forEach(btn => {
                btn.addEventListener('click' , async () =>{
                        const logId = parseInt(btn.dataset.id);
                        console.log(logId)
                        // get review details
                        try{
                            const results = await axios.get(`${BASE_URL}/user/getReviewDetails/${logId}`);
                            const data = results.data.data;
                            console.log(results);
                            if(data){
                                reviewDetails = data;
                                details_id = data.entry_details_id;
                            }
                        }catch(err){
                            handleError(err);
                        }

                        populateReviewCard(logId);
                    });
                });
}


function populateReviewCard(logId) {
    const modal = document.getElementById("reviewModal");
    const card = document.querySelector(".review-card");

    const log = userLogs.find(l => l.id === logId);
    if (!log || !reviewDetails) return;

    let html = `
        <h3>Content</h3>
        <p>${log.raw_text}</p>
        <hr><br>
        <h3>Details</h3>
    `;

    for (const key in REVIEW_FIELDS) {
        const value = reviewDetails[key];

        const looksLikeArrayString =
            typeof value === "string" &&
            value.trim().startsWith("[") &&
            value.trim().endsWith("]");

        if (
            value !== null &&
            !(Array.isArray(value)) &&
            !looksLikeArrayString &&
            value !== "[]" &&
            value !== "null" &&
            value !== "" &&
            value !== "{}"
        ) {
            console.log(value);
            html += `
                <div class="review-row" data-key="${key}">
                    <label>${REVIEW_FIELDS[key]}:</label>
                    <span class="value">${value}</span>
                </div>
            `;
        }
    }

    html += `
        <div class="review-buttons">
            <button class="cancel-btn">Cancel</button>
            <button class="edit-btn">Edit</button>
        </div>
    `;

    card.innerHTML = html;
    modal.classList.remove("hidden");

    setReviewCardListeners(logId);
}

function setReviewCardListeners(logId) {

    const modal = document.getElementById("reviewModal");
    const cancelBtn = document.querySelector(".cancel-btn");
    const editBtn = document.querySelector(".edit-btn");

    cancelBtn.addEventListener("click", () => {
        modal.classList.add("hidden");
    });

    editBtn.addEventListener("click", () => {
        turnReviewCardIntoEditMode(logId);
    });
}

function turnReviewCardIntoEditMode(logId) {
    const card = document.querySelector(".review-card");

    document.querySelectorAll(".review-row").forEach(row => {
        const key = row.dataset.key;
        const value = reviewDetails[key] ?? "";
        row.innerHTML = `
            <label>${REVIEW_FIELDS[key]}:</label>
            <input class="review-input" data-key="${key}" value="${value}">
        `;
    });

    card.querySelector(".edit-btn").outerHTML =
        `<button class="submit-btn">Submit</button>`;

    setSubmitListener(logId);
}

function setSubmitListener(logId) {
    const submitBtn = document.querySelector(".submit-btn");

    submitBtn.addEventListener("click", async () => {

        const updated = {};
        document.querySelectorAll(".review-input").forEach(input => {
            updated[input.dataset.key] = input.value;
        });

        try {
            await axios.put(`${BASE_URL}/user/updateReview/${details_id}`, {
                 updatedReview: updated
        });
            alert("Updated successfully!");

            Object.assign(reviewDetails, updated);

            document.getElementById("reviewModal").classList.add("hidden");
        } catch (err) {
            handleError(err);
        }
    });
}



const init = async ()=>{
    await getUserLogs();
    populateLogsTable();
}


init();