import { handleError } from "../utils/handleError.js";

const submitLoginBtnElem = document.getElementById("submitLoginBtn");
const emailInputElem = document.getElementById("emailInput");
const passwordInputElem = document.getElementById("passwordInputElem");

submitLoginBtnElem.addEventListener('click' , async (e) =>{
    e.preventDefault();
    const email = emailInputElem.value.trim();
    const password = passwordInputElem.value.trim();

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
        const data = results.data.data;
        if(data){
            const token = {
                id : data.id,
                email : data.email,
                role : data.role_id,
                activated : data.activated
            }
            localStorage.setItem("token" , JSON.stringify(token));
            setTimeout(()=>{} , 2000);// dramatic effect
            window.location.href="./../index.html";
        }else{
            console.log("fdisfj")
        }
    }catch(err){
        handleError(err);
    }
});