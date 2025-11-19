import { handleError } from "../utils/handleError.js";
import { checkIfLoggedIn } from "../utils/checkIfLoggedIn.js";
import { checkIfAdmin } from "../utils/checkIfAdmin.js";

// dom elements
const weeklyOverallSummary = document.getElementById("weeklyOverallSummary");
const habitsTableElem = document.getElementById("habitsTable");
const aLoginElem = document.getElementById("loginLink");
const navLinks = document.getElementById("navbarLinks");


let weeklySummary = null;// weekly sumary state
let userHabits = [];// user habits state

// check user
let user = JSON.parse(localStorage.getItem('token'));
checkIfLoggedIn(user , aLoginElem);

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


async function loadWeeklySummary(){
    try{
        const results = await axios.post(`${BASE_URL}/entry/weeklySummary/${user.id}`);
        const data = results.data;
        if(data){
            weeklySummary = data.data;// set state
            if(weeklySummary && weeklySummary.length === 0){
                weeklyOverallSummary.innerHTML = "No logs yet for this week";   
            }
        }
    }catch(err){
        handleError(err);
    }
}

// bar graph population
function populateBarGraph(weeklySummary) {
    // Get the container dimensions
    const container = d3.select("#graphPlaceHolder").node();
    const containerWidth = container.getBoundingClientRect().width;
    const containerHeight = container.getBoundingClientRect().height;

    const svg = d3.select("#graphPlaceHolder")
        .html("") // Clear previous content
        .append("svg")
        .attr("width", "100%")
        .attr("height", "100%")
        .attr("viewBox", `0 0 ${containerWidth} ${containerHeight}`)
        .attr("preserveAspectRatio", "xMidYMid meet");

    if (!weeklySummary || Object.keys(weeklySummary).length === 0) {
        svg.append("text")
            .attr("x", containerWidth / 2)
            .attr("y", containerHeight / 2)
            .attr("text-anchor", "middle")
            .attr("font-size", "18px")
            .attr("fill", "#f8f8f8ff")
            .text("No weekly data yet");
        return;
    }

    let relevantData = {};
    for (const key in weeklySummary) {
        let value = weeklySummary[key];
        if (value && typeof value === "number") {
            if(key === "estimated_calories"){// get average of calories
                value /= weeklySummary.length;
            }
            relevantData[key] = value;
        }
    }

    const dataValues = Object.values(relevantData);
    const dataKeys = Object.keys(relevantData);

    // Calculate responsive margins based on container size
    const margin = { 
        top: containerHeight * 0.05, 
        right: containerWidth * 0.05, 
        bottom: containerHeight * 0.2, 
        left: containerWidth * 0.1 
    };
    
    const width = containerWidth - margin.left - margin.right;
    const height = containerHeight - margin.top - margin.bottom;

    const fixedBarWidth = 40;
    const totalBarsWidth = dataKeys.length * fixedBarWidth;
    const totalSpacing = width - totalBarsWidth;

    // create chart area
    const chart = svg.append("g")
        .attr("transform", `translate(${margin.left}, ${margin.top})`);

    // scales
    const xScale = d3.scaleBand()
        .domain(dataKeys)
        .range([0, width])
        .padding(0.2);

    const yScale = d3.scaleLinear()
        .domain([0, d3.max(dataValues)])
        .nice()
        .range([height, 0]);

    // axes
    const xAxis = chart.append("g")
        .attr("transform", `translate(0, ${height})`)
        .call(d3.axisBottom(xScale));

    // style x-axis labels for better fit
    xAxis.selectAll("text")
        .attr("transform", "rotate(-45)")
        .style("text-anchor", "end")
        .style("font-size", Math.max(10, containerWidth * 0.012) + "px") 
        .attr("dx", "-0.8em")
        .attr("dy", "0.15em");

    chart.append("g")
        .call(d3.axisLeft(yScale))
        .selectAll("text")
        .style("font-size", Math.max(10, containerWidth * 0.012) + "px");

    // Bars
    chart.selectAll(".bar")
        .data(dataKeys)
        .enter()
        .append("rect")
        .attr("class", "bar")
        .attr("x", d => xScale(d))
        .attr("y", d => yScale(relevantData[d]))
        .attr("height", d => height - yScale(relevantData[d]))
        .attr("width", xScale.bandwidth())
        .attr("rx" , 6)
        .attr("fill", "black");
}

function populateParagraph(){
    if(weeklySummary.length ===0 ) return;
    weeklyOverallSummary.innerHTML = weeklySummary.overallSummary;
}

async function loadHabits(){
    const userId = user.id;
    try{
        const results = await axios.get(`${BASE_URL}/habit/getAddedHabits/${userId}`);
        const data = results.data.data;
        if(data){
            userHabits = data;
        }
    }catch(err){
        handleError(err);
    }
}

function populateTable(){
    if(userHabits.length === 0){
        habitsTableElem.innerHTML = "You have'nt activated any habits. Activate some now using the upper link";
        return;
    } 
   
    let html = "";

    // build table header
    html += `<thead>
                <tr>
                    <th>Name</th>
                    <th>Progress / 100 </th>
                </tr>
            </thead>
            `;

    // build body
    html += "<tbody>";
    html += userHabits.map((h) =>{
        const maxPoints = 100;
        const percentage = Number.isFinite(h.points)
            ? Math.round((h.points / maxPoints) * 100)
            : 0;

        const colors = [ "--aIBlue","--aIDarkBlue" , "--aILightBlue", "--aILightOrange", "--aIPink"];

        return `
        <tr>
            <td>${h.name}</td>
            <td>
                <div class="progress-text">${h.points}</div>
                <div class="progress-bar">
                       <div class="progress-fill" style="width: ${percentage}%; background:  var(${colors[Math.floor(Math.random() * colors.length)]});"></div>
                </div>
            </td>
        </tr>
        `
    }).join("");
    html += "</tbody>";

    habitsTableElem.innerHTML = html;
}

async function init(){
    if(!user) return;// not logged in

    // loading state : 
    weeklyOverallSummary.innerHTML = `<div class="spinner"></div>`;
    document.getElementById("graphPlaceHolder").innerHTML = `<div class="spinner"></div>`;
    habitsTableElem.innerHTML = `<div class="spinner"></div>`;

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