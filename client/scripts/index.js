    const submitLogBtnElem = document.getElementById("submitBtn");
    const logInputElem = document.getElementById("logInput");
    const logResponseCardElem = document.getElementById("logResponseCard");

    submitLogBtnElem.addEventListener('click', async () => {
        // const user = localStorage.getItem('user');
        // if (!user) {
        //     alert("You have to be logged in to use this feature");
        //     return;
        // }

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

        // Disable button during submission
        submitLogBtnElem.disabled = true;

        try {
            // const results = await axios.post(`${BASE_URL}/entry/create/${user.id}`, {
            //     freeText: logTxt
            // });
            // const data = results.data.immediateFeedBack;
            
            setTimeout(() => {
                const mockResponse = "Based on your daily log, I notice you had a productive day with good exercise and nutrition habits. Your sleep pattern seems consistent, which is excellent for maintaining energy levels. Consider adding more hydration throughout the day to optimize your performance.";
                populateResponseText(mockResponse);
                submitLogBtnElem.disabled = false;
            }, 2000);
            
        } catch (err) {
            // handleError(err);
            console.error(err);
            submitLogBtnElem.disabled = false;
        }
    });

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