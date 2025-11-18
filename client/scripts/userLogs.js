import { checkIfLoggedIn } from "../utils/checkIfLoggedIn.js";
import { handleError } from "../utils/handleError.js";

// DOM elements
const logsTabelElem = document.getElementById("logsTable");
const aLoginElem = document.getElementById("loginLink");

// get token
const token = JSON.parse(localStorage.getItem('token'));
checkIfLoggedIn(token , aLoginElem);

if(!token){
    window.location.href = "http://localhost/Habit-Health-Logger/client/pages/login.html";
}

// states
let userLogs = [];// used to manage user logs
let toBeEdited = 0;// used to manage if a log is currently being edited or not


const getUserLogs = async () =>{
    try{
        const results = await axios.get(`${BASE_URL}/entry/userLogs/${token.id}`);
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
                                await axios.post(`${BASE_URL}/entry/updateEntry/${entryId}` , {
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
}

const init = async ()=>{
    await getUserLogs();
    populateLogsTable();
}


init();