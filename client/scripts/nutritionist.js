import { handleError } from "../utils/handleError.js";
import { checkIfLoggedIn } from "../utils/checkIfLoggedIn.js";

// Dom elements
const submitBtnElem = document.getElementById("submitBtn");
const adivceTextElem = document.getElementById("ai-advice"); 
const planTextElem = document.getElementById("ai-plan"); 
const aLogin = document.getElementById("loginLink");

// get user from token
const user = JSON.parse(localStorage.getItem('token'));
checkIfLoggedIn(user , aLogin); 

if(!user){
    window.location.href = "http://localhost/Habit-Health-Logger/client/pages/login.html";
}

// states
let advice = "";
let plan = "";


submitBtnElem.addEventListener('click' , async() =>{
    try{
        const goal = document.querySelector('input[name="goal-checkbox"]:checked').value;
        const mode = document.querySelector('input[name="goal-mode"]:checked').value;

        const nutritionistData = {
            goal,
            mode
        };

        const results = await axios.post(`${BASE_URL}/nutrition/getAdvice/${user.id}` , {nutritionistData});
        console.log(results);
        const data = results.data.data;

        if(data){
            advice = data.analysis;
            plan = data.plan;
            plan = plan.replace(/(\d+\.\s)/g, '</br>$1');// place brs when you reach a number
            typeText(adivceTextElem , advice , 10);
            typeText(planTextElem , plan , 10);
        }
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

