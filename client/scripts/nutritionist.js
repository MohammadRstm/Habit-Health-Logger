import { handleError } from "../utils/handleError.js";
import { checkIfLoggedIn } from "../utils/checkIfLoggedIn.js";
import { checkIfAdmin } from "../utils/checkIfAdmin.js";


// Dom elements
const submitBtnElem = document.getElementById("submitBtn");
const adivceTextElem = document.getElementById("ai-advice"); 
const planTextElem = document.getElementById("ai-plan"); 
const aLogin = document.getElementById("loginLink");
const navLinks = document.getElementById("navbarLinks");


// get user from token
const user = JSON.parse(localStorage.getItem('token'));
checkIfLoggedIn(user , aLogin); 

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
let advice = "";
let plan = "";


submitBtnElem.addEventListener('click' , async() =>{
    try{
        // loading spinners
        adivceTextElem.innerHTML = `<div class="spinner"></div>`;
        planTextElem.innerHTML = `<div class="spinner"></div>`;

        const goal = document.querySelector('input[name="goal-checkbox"]:checked').value;
        const mode = document.querySelector('input[name="goal-mode"]:checked').value;
        document.querySelector(".summary-section").classList.add("visible");




        const nutritionistData = {
            goal,
            mode
        };

        const results = await axios.post(`${BASE_URL}/nutrition/getAdvice/${user.id}` , {nutritionistData});
        const data = results.data.data;

        if (!data || !data.analysis || !data.plan) {
            console.log("isf")
            typeText(adivceTextElem, "Please head to the home page and input daily logs so we can assess you.", 30);
            typeText(planTextElem, "Please head to the home page and input daily logs so we can assess you.", 30);
            return;
        }

        advice = data.analysis;
        plan = data.plan.replace(/(\d+\.\s)/g, '<br>$1');

        typeText(adivceTextElem , advice , 10);
        typeText(planTextElem , plan , 10);

    }catch(err){
        handleError(err);
    }
});

export const typeText = (element, text, speed) => {
    let i = 0;
    element.innerHTML = '';
    
    const timer = setInterval(() => {
        if (i <= text.length) {
            element.innerHTML = text.slice(0, i); // write the whole substring (write <br> immediatly)
            i++;
        } else {
            clearInterval(timer);
        }
    }, speed);
}

