import { handleError } from "../utils/handleError.js";

// dom elements
const weeklyOverallSummary = document.getElementById("overallSummary");
const habitsTableElem = document.getElementById("habitsTable");

let weeklySummary = null;// weekly sumary state
let everyDayLogs = [];// every day logs state
let userHabits = [];// user habits state

// check token
let token = JSON.parse(localStorage.getItem('token'));
if(!token) window.location.href= "./login.html";
console.log(token);


async function loadWeeklySummary(){
    if(!token) return;
    try{
        const results = await axios.post(`${BASE_URL}/entry/weeklySummary/${token.id}`);
        const data = results.data.data;
        if(data){
            weeklySummary = data;// set state
        }
    }catch(err){
        console.log(err);
        handleError(err);
    }
}

async function loadEveryDayLogs(){
    try{
        const results = await axios.get(`${BASE_URL}/entry/everyDay/${token.id}`);
        const data = results.data.data;
        if(data){
            everyDayLogs = data;// set state
        }
    }catch(err){
        handleError(err);
    }
}

// bar graph population
function populateBarGraph(weeklySummary) {
    // get relevant data
    let relevantData = {};
    for (const key in weeklySummary) {
        if (weeklySummary.hasOwnProperty(key)) {
            const value = weeklySummary[key];
            if (typeof value === "number" && Number.isFinite(value)) {
                relevantData[key] = value;
            }
        }
    }

    const dataValues = Object.values(relevantData);
    const dataKeys = Object.keys(relevantData);
    const length = dataValues.length;

    const svgWidth = 500;
    const svgHeight = 600;
    const barPadding = 5;
    const barWidth = svgWidth / length;

    const svg = d3.select("graph-placeholder")
        .attr("width", svgWidth)
        .attr("height", svgHeight);

    const yScale = d3.scaleLinear()
        .domain([0, d3.max(dataValues)])
        .range([0, svgHeight - 50]); 

    // Bars
    svg.selectAll("rect")
        .data(dataValues)
        .enter()
        .append("rect")
        .attr("y", d => svgHeight - yScale(d) - 20) 
        .attr("height", d => yScale(d))
        .attr("width", barWidth - barPadding)
        .attr("transform", (d, i) => `translate(${barWidth * i}, 0)` )
        .attr("fill", "steelblue");

    // Labels
    svg.selectAll(".bar-label")
        .data(dataValues)
        .enter()
        .append("text")
        .attr("class", "bar-label")
        .text(d => d)
        .attr("x", (d, i) => barWidth * i + (barWidth - barPadding)/2)
        .attr("y", d => svgHeight - yScale(d) - 5) 
        .attr("text-anchor", "middle")
        .attr("fill", "black");

    svg.selectAll(".bar-key")
        .data(dataKeys)
        .enter()
        .append("text")
        .attr("class", "bar-key")
        .text(d => d)
        .attr("x", (d, i) => barWidth * i + (barWidth - barPadding)/2)
        .attr("y", svgHeight - 5) 
        .attr("text-anchor", "middle")
        .attr("fill", "black");
}


function populateParagraph(){
    weeklyOverallSummary.innerHTML = weeklySummary.overallSummary;
}

async function loadHabits(){
    if(!token) returnl
    $userId = token.id;
    try{
        const results = await axios.get(`${BASE_URL}/habit/getUserHabits/${userId}`);
        const data = results.data.data;
        console.log(results.data);
        if(data){
            userHabits = data;
        }
    }catch(err){
        handleError(err);
    }
}

function populateTable(){
    
    let maxPoints = 0;
    userHabits.forEach(h =>{if(h.points > maxPoints) maxPoints = h.points});

    if (maxPoints === 0) maxPoints = 1;

    let html = "";

    // build table header
    html += "<thead> <tr>";
    html += userHabits.map((h) =>{
        return `
            <th>${h.name}</th>
        `
    }).join("");
    html += "</tr> </thead>";

    // build body
    html += "<tbody> <tr>";
    html += userHabits.map((h) =>{
        const percentage = Math.round((h.points / maxPoints) * 100);

        return `
            <td>
                ${h.points}
                <div class="progress-bar">
                        <div class="progress-fill" style="width: ${percentage}%;"></div>
                </div>
            </td>
        `
    });
    html += "</tr> </thead>";

    habitsTableElem.innerHTML = html;
}

async function init(){
    // init weekly summary
    await loadWeeklySummary();
    if(!weeklySummary) return;
    populateParagraph();
    populateBarGraph(weeklySummary);

    // init habits
    await loadHabits();
    populateTable();
}



init();