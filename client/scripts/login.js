import "./../utils/handleError";
import { handleError } from "./../utils/handleError";


// Login info
const submitLoginBtnElem = document.getElementById("submitLoginBtn");
const emailInputElem = document.getElementById("emailInput");
const passwordInputElem = document.getElementById("passwordInputElem");

submitLoginBtnElem.addEventListener('click' , async () =>{
    const email = emailInputElem.target.value.trim();
    const password = passwordInputElem.target.value.trim();

    if(email == "" || password == ""){
        alert("All fields are required");
        return;
    }

    try{
        const results = await axios.post(`${BASE_URL}/user/login` , {
            loginInfo :{
                email,
                password
            }
        });
        const data = results.data;
        const userInfo = data?.userInfo;
        if(userInfo){
            const token = {
                id : userInfo.id,
                email : userInfo.email
            }
            localStorage.setItem("token" , token);
            window.location.href="./../index.html";
        }
    }catch(err){
        handleError(err);
    }
});