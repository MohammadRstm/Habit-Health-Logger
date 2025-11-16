import "./../utils/handleError";
import { handleError } from "./../utils/handleError";


// Login info
const submitSignupBtnElem = document.getElementById("submitSignupBtn");
const firstNameInputElem = document.getElementById("firstNameInputElem");
const lastNameInputElem = document.getElementById("lastNameInputElem");
const emailInputElem = document.getElementById("emailInput");
const passwordInputElem = document.getElementById("passwordInputElem");
const birthDateInputElem = document.getElementById("birthDateInputElem");

submitSignupBtnElem.addEventListener('click' , async () =>{
    const signupInfo = {
        firstName : firstNameInputElem.target.value.trim(),
        lastName : lastNameInputElem.target.value.trim(),
        email : emailInputElem.target.value.trim(),
        password : passwordInputElem.target.value.trim(),
        birthDate : birthDateInputElem.target.value.trim()
    };

    if(signupInfo.firstName == "" || signupInfo.email == ""
        || signupInfo.password == "" || signupInfo.lastName == ""){
        alert("All fields are required");
        return;
    }

    try{
        const results = await axios.post(`${BASE_URL}/user/register` , signupInfo);
        const data = results.data;
        console.log(data.inserted_id);

        // redirect to login page
        setTimeout(() =>{// wait 2 seconds for drama effects
        } , 2000);
        window.location.href = "./login.html";
    }catch(err){
        handleError(err);
    }
});