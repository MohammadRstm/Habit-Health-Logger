import { handleError } from "../utils/handleError.js";
import { checkIfLoggedIn } from "../utils/checkIfLoggedIn.js";
import { typeText } from "../utils/typeText.js";
import { checkIfAdmin } from "../utils/checkIfAdmin.js";


// dom elements
const submitLogBtnElem = document.getElementById("submitBtn");
const logInputElem = document.getElementById("logInput");
const logResponseCardElem = document.getElementById("logResponseCard");
const aLoginElem = document.getElementById("loginLink");
const navLinks = document.getElementById("navbarLinks");

// get the current day  
const today = new Date();
const weekdays = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];
const dayAbbr = weekdays[today.getDay()];
document.getElementById("dayCircle").innerHTML = dayAbbr;

// check if user is logged in  
const user = JSON.parse(localStorage.getItem('token'));
checkIfLoggedIn(user , aLoginElem);

// check if account activated?
if(user.activated === 0){// => true 
    alert("Your account has been deactivated");
    localStorage.clear();
    window.location.href = LOGIN_PAGE;
}

checkIfAdmin(navLinks , user);


// submit button click for ai response
submitLogBtnElem.addEventListener('click', async () => {
    if (!user) {
        alert("You have to be logged in to use this feature");
        return;
    }

    logResponseCardElem.classList.add("visible");
    logResponseCardElem.innerHTML = `
        <div class="loading-spinner">
            <div class="spinner"></div>
        </div>
    `;

    const logTxt = logInputElem.value.trim();
    if (logTxt === "") {
        alert("Log input can't be empty");
        logResponseCardElem.classList.remove("visible");
        return;
    }

    submitLogBtnElem.disabled = true;
    try {
        const results = await axios.post(`${BASE_URL}/entry/create/${user.id}`, {
            freeText: logTxt
        });
        if(results.data){
            populateResponseText(results.data);
        }          
    } catch (err) {
        handleError(err);
        submitLogBtnElem.disabled = false;
        logResponseCardElem.classList.remove("visible");
    }
});

// displaying ai response
const populateResponseText = (responseObj) => {
    const { immediateFeedBack, savedData } = responseObj;
    const entryDetails = savedData.entryDetails || {};
    const habits = savedData.habits || [];

    // render entry details
    logResponseCardElem.innerHTML = `
        <div class="typing-text" id="typingText"></div>
        <div class="entry-details">
            <h3>Entry Summary</h3>
            <ul>
                <li><strong>Sleep Duration:</strong> ${entryDetails.sleep_duration_minutes ?? "N/A"} mins</li>
                <li><strong>Exercise:</strong> ${entryDetails.exercise_type ?? "N/A"} for ${entryDetails.exercise_duration_minutes ?? "N/A"} mins</li>
                <li><strong>Meals Count:</strong> ${entryDetails.meals_count ?? "N/A"}</li>
                <li><strong>Water Intake:</strong> ${entryDetails.water_ml + "ml" ?? "N/A"}</li>
                <li><strong>Coffee:</strong> ${entryDetails.coffee_count ?? 0}</li>
                <li><strong>Energy Drinks:</strong> ${entryDetails.energy_drinks_count ?? 0}</li>
                <li><strong>Caffeine Estimate:</strong> ${entryDetails.caffeine_mg_estimate ?? 0} mg</li>
                <li><strong>Steps:</strong> ${entryDetails.steps ?? "N/A"}</li>
                <li><strong>Custom Habits:</strong> ${entryDetails.custom_habits?.join(", ") || "None"}</li>
                <li><strong>Food Items:</strong> ${entryDetails.food_items?.join(", ") || "None"}</li>
            </ul>
            <h3>Habits Updated</h3>
            ${habits.length > 0 ? 
                `   
                <ul>
                    ${habits.map(h => `<li>${h.name ?? "Unknown"} (+${h.points ?? 0} pts)</li>`).join('')}
                </ul>
            `:
            `
                <ul>You don't have any habits added - <a href="./pages/habits.html">Add Habits</a></ul>
            `
            }
         
        </div>
    `;

    // type AI feedback text
    const typingTextElem = document.getElementById("typingText");
    typeText(typingTextElem, immediateFeedBack?.feedBack || "No feedback available", 10);

    const responseReviewElem = document.getElementById("responseReview");
    responseReviewElem.innerHTML = "Did we get something wrong? Please review/edit our response <a href=\"./pages/userLogs.html\">here.</a>";
};
