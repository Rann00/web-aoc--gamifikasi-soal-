<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Infinity Math Battle - 1v1 Mode</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            background: linear-gradient(135deg, #ff9a9e 0%, #fad0c4 100%);
            color: #333;
        }
        h1 {
            font-size: 2rem;
            color: #fff;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
            margin-bottom: 20px;
        }
        .game-container {
            display: flex;
            justify-content: space-around;
            width: 100%;
            max-width: 900px;
        }
        .player {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            background-color: #fff;
            border-radius: 15px;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
            width: 40%;
        }
        .problem {
            font-size: 1.5rem;
            margin: 10px 0;
        }
        input[type="text"] {
            padding: 10px;
            width: 80%;
            font-size: 1rem;
            border-radius: 10px;
            border: 1px solid #ccc;
            text-align: center;
        }
        button {
            margin-top: 15px;
            padding: 10px 20px;
            border-radius: 12px;
            border: none;
            background-color: #ff6f61;
            color: white;
            font-size: 1rem;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        button:hover {
            background-color: #e64a19;
        }
        .score {
            font-size: 1.2rem;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <h1>Infinity Math Battle: 1v1 Mode</h1>
    <div class="game-container">
        <div class="player" id="player1">
            <h2>Player 1</h2>
            <div class="problem" id="problem1">?</div>
            <input type="text" id="answer1" placeholder="Jawaban Anda">
            <button onclick="submitAnswer(1)">Submit</button>
            <div class="score" id="score1">Skor: 0</div>
        </div>

        <div class="player" id="player2">
            <h2>Player 2</h2>
            <div class="problem" id="problem2">?</div>
            <input type="text" id="answer2" placeholder="Jawaban Anda">
            <button onclick="submitAnswer(2)">Submit</button>
            <div class="score" id="score2">Skor: 0</div>
        </div>
    </div>

    <script>
        let score = [0, 0];
        let problems = [null, null];

        function generateEqualDifficultyProblems() {
            const a1 = Math.floor(Math.random() * 50) + 1;
            const b1 = Math.floor(Math.random() * 50) + 1;
            const a2 = Math.floor(Math.random() * 50) + 1;
            const b2 = Math.floor(Math.random() * 50) + 1;
            const operators = ['+', '-', '*', '/'];
            const opIndex = Math.floor(Math.random() * operators.length);
            const op = operators[opIndex];

            const question1 = `${a1} ${op} ${b1}`;
            const question2 = `${a2} ${op} ${b2}`;

            const answer1 = eval(question1).toFixed(2);
            const answer2 = eval(question2).toFixed(2);

            return [
                { question: question1, answer: answer1 },
                { question: question2, answer: answer2 }
            ];
        }

        function loadProblems() {
            const generatedProblems = generateEqualDifficultyProblems();
            problems[0] = generatedProblems[0];
            problems[1] = generatedProblems[1];

            document.getElementById(`problem1`).innerText = problems[0].question;
            document.getElementById(`problem2`).innerText = problems[1].question;
        }

        function submitAnswer(player) {
            const input = document.getElementById(`answer${player}`).value;
            if (parseFloat(input).toFixed(2) === problems[player - 1].answer) {
                score[player - 1] += 1;
                document.getElementById(`score${player}`).innerText = `Skor: ${score[player - 1]}`;
                alert(`Player ${player} Benar!`);
            } else {
                alert(`Player ${player} Salah. Jawaban yang benar adalah ${problems[player - 1].answer}`);
            }
            document.getElementById(`answer${player}`).value = "";
            loadProblems();
        }

        window.onload = () => {
            loadProblems();
        };
    </script>
</body>
</html>
