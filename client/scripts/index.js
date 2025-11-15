// Log input & button 
const submitLogBtnElem = document.getElementById("submitBtn");
const logInputElem = document.getElementById("logInput");

// Log Response Card
const logResponseCardElem = document.getElementById("logResponseCard");

submitLogBtnElem.addEventListener('click' , async () =>{
    const user = localStorage.getItem('user');
    if(!user){
        alert("You have to be logged in to user this feature");
        return;
    }
    // make response card appear on loading
    logResponseCardElem.addClass = "appear-log-response";
    logResponseCardElem.innerHTML = `
        <p>loading...</p>
    `;

    const logTxt = logInputElem.target.value.trim();
    if(logTxt === ""){
        alert("Log input can't be empty");
        return;
    }
    try{
        const results = await axios.post(`${BASE_URL}/entry/create/${user.id}` , {
            freeText : logTxt
        });
        
        const data = results.data.immediateFeedBack;
        populateResponseText(data);
    }catch(err){
        alert("Server error, please try again");
        console.error(err.message);
    }
});


const populateResponseText = (responseFeedBack) =>{
    const html = `
        <p>${responseFeedBack}</p>
    `
    logResponseCardElem.innerHTML = html;
}
