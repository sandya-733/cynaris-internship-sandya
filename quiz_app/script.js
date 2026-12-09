
const status = document.querySelector("#status");
const quizBox = document.querySelector("#quiz-box");
const resultBox = document.querySelector("#result-box");

const questionNumber = document.querySelector("#question-number");
const scoreDisplay = document.querySelector("#score");
const questionText = document.querySelector("#question");
const optionsBox = document.querySelector("#options");
const feedback = document.querySelector("#feedback");

const nextBtn = document.querySelector("#next-btn");
const restartBtn = document.querySelector("#restart-btn");

let questions = [];
let currentQuestion = 0;
let score = 0;

// Convert API text into readable text
const decodeText = text => {
    const textarea = document.createElement("textarea");
    textarea.innerHTML = text;
    return textarea.value;
};

// Shuffle answer options
const shuffleOptions = options => {
    return options.sort(() => Math.random() - 0.5);
};

// Load questions from Open Trivia API
const loadQuestions = async () => {
    status.textContent = "Loading questions...";
    quizBox.hidden = true;
    resultBox.hidden = true;

    try {
        const response = await fetch(
            "https://opentdb.com/api.php?amount=10&type=multiple"
        );

        if (!response.ok) {
            throw new Error("Unable to load questions");
        }

        const data = await response.json();

        if (data.response_code !== 0) {
            throw new Error("No questions available. Try again.");
        }

        questions = data.results.map(item => ({
            question: decodeText(item.question),
            correctAnswer: decodeText(item.correct_answer),
            options: shuffleOptions([
                ...item.incorrect_answers.map(decodeText),
                decodeText(item.correct_answer)
            ])
        }));

        currentQuestion = 0;
        score = 0;

        status.textContent = "";
        showQuestion();

    } catch (error) {
        status.textContent = error.message;
    }
};

// Display current question
const showQuestion = () => {
    quizBox.hidden = false;

    const current = questions[currentQuestion];

    questionNumber.textContent =
        `Question ${currentQuestion + 1} / ${questions.length}`;

    scoreDisplay.textContent = `Score: ${score}`;
    questionText.textContent = current.question;

    optionsBox.innerHTML = "";
    feedback.textContent = "";
    nextBtn.disabled = true;

    current.options.forEach(option => {
        const button = document.createElement("button");

        button.textContent = option;
        button.classList.add("option-btn");

        button.addEventListener("click", () => {
            checkAnswer(button, option);
        });

        optionsBox.appendChild(button);
    });
};

// Check selected answer
const checkAnswer = (button, answer) => {
    const correct = questions[currentQuestion].correctAnswer;
    const allButtons = optionsBox.querySelectorAll("button");

    allButtons.forEach(option => {
        option.disabled = true;

        if (option.textContent === correct) {
            option.classList.add("correct");
        }
    });

    if (answer === correct) {
        score++;
        feedback.textContent = "Correct answer!";
        button.classList.add("correct");
    } else {
        feedback.textContent = "Wrong answer!";
        button.classList.add("wrong");
    }

    scoreDisplay.textContent = `Score: ${score}`;
    nextBtn.disabled = false;
};

// Move to next question
nextBtn.addEventListener("click", () => {
    currentQuestion++;

    if (currentQuestion < questions.length) {
        showQuestion();
    } else {
        showResult();
    }
});

// Display final score
const showResult = () => {
    quizBox.hidden = true;
    resultBox.hidden = false;

    document.querySelector("#final-score").textContent =
        `Your score: ${score} out of ${questions.length}`;
};

// Restart quiz
restartBtn.addEventListener("click", loadQuestions);

// Start quiz
loadQuestions();
