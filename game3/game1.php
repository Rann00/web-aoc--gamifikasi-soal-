<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Infinity Math Battle - Hard Mode</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            background: linear-gradient(135deg, #1a237e, #0d47a1);
            color: #fff;
            padding: 20px;
        }

        h1 {
            font-size: 2.5rem;
            margin-bottom: 20px;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.3);
        }

        .container {
            background-color: rgba(0, 0, 0, 0.3);
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.5);
            text-align: center;
            width: 100%;
            max-width: 500px;
        }

        .question {
            font-size: 1.8rem;
            margin-bottom: 20px;
        }

        input {
            padding: 12px;
            width: 80%;
            font-size: 1.2rem;
            border-radius: 10px;
            border: none;
            text-align: center;
        }

        button {
            margin-top: 20px;
            padding: 12px 30px;
            border-radius: 12px;
            border: none;
            background-color: #ff5722;
            color: white;
            font-size: 1.2rem;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #e64a19;
        }

        .stats {
            display: flex;
            justify-content: space-between;
            margin-top: 20px;
            font-size: 1.2rem;
        }

        .game-over {
            font-size: 2rem;
            color: #f44336;
            margin-top: 30px;
        }
    </style>
</head>
<body>
    <h1>Infinity Math Battle: Hard Mode</h1>
    <div class="container">
        <div class="stats">
            <div>Skor: <span id="score">0</span></div>
            <div>Waktu: <span id="timer"></span> detik</div>
        </div>
        <div class="question" id="question">Siap?</div>
        <input type="number" id="answerInput" placeholder="Jawaban Anda" autofocus>
        <button onclick="submitAnswer()">Jawab</button>
        <div class="game-over" id="gameOver" style="display:none;">Game Over 😢</div>
        <button id="restartBtn" onclick="startGame()" style="display:none;">Main Lagi 🔄</button>
    </div>

    <script>
        let score = 0;
        let timer;
        let timeLeft = 10;
        const timerElement = document.getElementById("timer");
        const questionElement = document.getElementById("question");
        const answerInput = document.getElementById("answerInput");
        const scoreElement = document.getElementById("score");
        const gameOverElement = document.getElementById("gameOver");
        const restartBtn = document.getElementById("restartBtn");
        let correctAnswer;

        function generateHardQuestion() {
            const operations = ['+', '-', '*', '/', '^', '√', '!'];
            const op = operations[Math.floor(Math.random() * operations.length)];

            let a = Math.floor(Math.random() * 20) + 10;
            let b = Math.floor(Math.random() * 10) + 1;

            if (op === '^') {
                correctAnswer = Math.pow(a, b);
                questionElement.textContent = `${a} ^ ${b} = ?`;
            } else if (op === '√') {
                a = a * a;
                correctAnswer = Math.sqrt(a);
                questionElement.textContent = `√${a} = ?`;
            } else if (op === '!') {
                correctAnswer = factorial(a % 10);
                questionElement.textContent = `${a % 10}! = ?`;
            } else if (op === '/') {
                a = a * b;
                correctAnswer = a / b;
                questionElement.textContent = `${a} ÷ ${b} = ?`;
            } else {
                correctAnswer = eval(`${a} ${op} ${b}`);
                questionElement.textContent = `${a} ${op} ${b} = ?`;
            }
        }

        function factorial(n) {
            return n <= 1 ? 1 : n * factorial(n - 1);
        }

        function startTimer() {
            clearInterval(timer);
            timeLeft = 10 - Math.floor(score / 5); // Kurangi waktu seiring skor meningkat
            timeLeft = timeLeft < 3 ? 3 : timeLeft;
            timerElement.textContent = timeLeft;

            timer = setInterval(() => {
                timeLeft--;
                timerElement.textContent = timeLeft;
                if (timeLeft <= 0) {
                    endGame();
                }
            }, 1000);
        }

        function submitAnswer() {
            const userAnswer = parseFloat(answerInput.value);
            if (userAnswer === correctAnswer) {
                score++;
                scoreElement.textContent = score;
                answerInput.value = "";
                generateHardQuestion();
                startTimer();
            } else {
                endGame();
            }
        }

        function endGame() {
            clearInterval(timer);
            questionElement.textContent = `Skor Akhir: ${score}`;
            gameOverElement.style.display = "block";
            restartBtn.style.display = "inline-block";
            answerInput.disabled = true;
        }

        function startGame() {
            score = 0;
            scoreElement.textContent = score;
            answerInput.disabled = false;
            answerInput.value = "";
            gameOverElement.style.display = "none";
            restartBtn.style.display = "none";
            generateHardQuestion();
            startTimer();
            answerInput.focus();
        }

        window.onload = startGame;
        answerInput.addEventListener("keypress", (e) => {
            if (e.key === "Enter") submitAnswer();
        });
    </script>
</body>
</html>
