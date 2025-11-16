import { handleError } from "./../utils/handleError.js";

// dom elements
const submitLogBtnElem = document.getElementById("submitBtn");
const logInputElem = document.getElementById("logInput");
const logResponseCardElem = document.getElementById("logResponseCard");
const aLoginElem = document.getElementById("loginLink");

// get the current day  
const today = new Date();
const weekdays = ["Sun", "Mon", "Tue", "Wed", "Thu", "Fri", "Sat"];
const dayAbbr = weekdays[today.getDay()];
document.getElementById("dayCircle").innerHTML = dayAbbr;

// check if user is logged in  
const user = JSON.parse(localStorage.getItem('token'));
if(user){
    aLoginElem.innerHTML = "Logout";
    aLoginElem.href = "#"; 
    aLoginElem.addEventListener("click", (e) => {
        e.preventDefault();
        localStorage.removeItem("token"); 
        window.location.reload(); 
    });
}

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
        console.log(results.data);
        const feedbackObj = results.data.data.immediateFeedBack;
        if(feedbackObj){
            const feedbackText = feedbackObj.feedBack;    
            const feedbackRate = feedbackObj.rate;  
        
                populateResponseText(feedbackText);
                submitLogBtnElem.disabled = false;
            
        } else {
            console.error('Feedback object is undefined');
            submitLogBtnElem.disabled = false;
        }            
    } catch (err) {
        console.log(err)
        handleError(err);
        submitLogBtnElem.disabled = false;
        logResponseCardElem.classList.remove("visible");
    }
});

// displaying ai response
const populateResponseText = (responseFeedBack) => {
    logResponseCardElem.innerHTML = `
        <div class="typing-text" id="typingText"></div>
    `;
    
    const typingTextElem = document.getElementById("typingText");
    typeText(typingTextElem, responseFeedBack, 30);
}

const typeText = (element, text, speed) => {
    let i = 0;
    element.innerHTML = '';
    
    const timer = setInterval(() => {
        if (i < text.length) {
            element.innerHTML += text.charAt(i);
            i++;
        } else {
            clearInterval(timer);
            element.innerHTML = text;
        }
    }, speed);
}

// displaying charts