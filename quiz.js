fetch("get_questions.php?subject_id=" + subject_id)
    .then(res => res.json())
    .then(data => {
        loadQuiz(data);
        startTimer();
    });


function loadQuiz(quizData) {
    let container = document.getElementById("quiz-container");

    quizData.forEach((q, index) => {
        let box = document.createElement("div");
        box.classList.add("question-box");

        box.innerHTML = `
            <p class="question">${index + 1}. ${q.question}</p>
            <label><input type="radio" name="q${index}" value="1"> ${q.option1}</label>
            <label><input type="radio" name="q${index}" value="2"> ${q.option2}</label>
            <label><input type="radio" name="q${index}" value="3"> ${q.option3}</label>
            <label><input type="radio" name="q${index}" value="4"> ${q.option4}</label>
        `;

        container.appendChild(box);
    });

    document.getElementById("submitBtn").addEventListener("click", function () {
        finishQuiz(quizData);
    });
}


// ================================
// TIMER SYSTEM (20 MINUTES)
// ================================
let timeLeft = 20 * 60;

function startTimer() {
    let timerEl = document.getElementById("timer");

    let timerInterval = setInterval(() => {
        let minutes = Math.floor(timeLeft / 60);
        let seconds = timeLeft % 60;

        timerEl.textContent = `Time: ${minutes}:${seconds < 10 ? "0" + seconds : seconds}`;

        timeLeft--;

        if (timeLeft < 0) {
            clearInterval(timerInterval);
            alert("⏳ Time is up! Your quiz will be submitted automatically.");
            document.getElementById("submitBtn").click();
        }
    }, 1000);
}


// ================================
// FINISH QUIZ + CALCULATE SCORE
// ================================
function finishQuiz(quizData) {
    let score = 0;

    quizData.forEach((q, index) => {
        let selected = document.querySelector(`input[name="q${index}"]:checked`);
        if (selected && selected.value == q.correct_answer) {
            score++;
        }
    });

    // Show Results
    document.getElementById("resultBox").classList.remove("hide");
    document.getElementById("scoreText").innerText =
        `${student_name}, you scored ${score} out of ${quizData.length}`;

    // Save to DB
    saveScore(score, quizData.length);
}


function saveScore(score, total) {

    fetch("submit.php", {
        method: "POST",
        headers: {
            "Content-Type": "application/x-www-form-urlencoded"
        },
        body:
            `student_name=${encodeURIComponent(student_name)}&` +
            `student_id=${encodeURIComponent(student_id)}&` +
            `subject_name=${encodeURIComponent(subject_name)}&` +
            `subject_id=${encodeURIComponent(subject_id)}&` +
            `score=${score}&total=${total}`
    })
        .then(res => res.text())
        .then(data => console.log("Score Saved:", data));
}
