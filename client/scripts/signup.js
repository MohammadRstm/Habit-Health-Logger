import { handleError } from "./../utils/handleError.js";

// Login info
const submitSignupBtnElem = document.getElementById("submitSignupBtn");
const firstNameInputElem = document.getElementById("firstNameInputElem");
const lastNameInputElem = document.getElementById("lastNameInputElem");
const emailInputElem = document.getElementById("emailInput");
const passwordInputElem = document.getElementById("passwordInputElem");
const birthDateInputElem = document.getElementById("birthDateInputElem");

// restrict date to not except below 18yo users, or someone from the future
const today = new Date();
const year = today.getFullYear();
const month = String(today.getMonth() + 1).padStart(2, '0');
const day = String(today.getDate()).padStart(2, '0');

const maxDate = `${year}-${month}-${day}`;

const minYear = year - 120;             
const min18 = `${year - 18}-${month}-${day}`;  

birthDateInputElem.max = maxDate;
birthDateInputElem.min = minYear + "-01-01";     

birthDateInputElem.max = min18; 

submitSignupBtnElem.addEventListener('click' , async (e) =>{
    e.preventDefault();
    const signupInfo = {
        firstName : firstNameInputElem.value.trim(),
        lastName : lastNameInputElem.value.trim(),
        email : emailInputElem.value.trim(),
        password : passwordInputElem.value.trim(),
        birthDate : birthDateInputElem.value.trim()
    };

    if(signupInfo.firstName == "" || signupInfo.email == ""
        || signupInfo.password == "" || signupInfo.lastName == ""){
        alert("All fields are required");
        return;
    }



    try{
        const results = await axios.post(`${BASE_URL}/user/register` , {
            signupInfo
        });
        const data = results.data;
        console.log(data.inserted_id);

        // redirect to login page
        setTimeout(() =>{// wait 2 seconds for drama effect
        } , 2000);
        // window.location.href = "./login.html";
    }catch(err){
        handleError(err);
    }
});