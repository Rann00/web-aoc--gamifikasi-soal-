<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Game Simple Memory - English Vocabulary</title>
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            background: linear-gradient(135deg, #74ebd5 0%, #ACB6E5 100%);
            color: #333;
        }

        h1 {
            font-size: 2rem;
            color: #fff;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
            margin-bottom: 20px;
        }

        .container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 20px;
        }

        .card {
            width: 120px;
            height: 120px;
            position: relative;
            transform-style: preserve-3d;
            transition: transform 0.6s;
            cursor: pointer;
        }

        .card-inner {
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 15px;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
            background: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            font-size: 1rem;
            backface-visibility: hidden;
            transition: background-color 0.3s;
        }

        .card-front {
            background-color: #1e88e5;
            color: #fff;
            transform: rotateY(180deg);
        }

        .card.revealed .card-inner {
            transform: rotateY(180deg);
        }

        .card.incorrect .card-inner {
            background-color: #f44336;
            color: white;
        }

        button {
            padding: 12px 30px;
            margin-top: 30px;
            border-radius: 12px;
            border: none;
            background-color: #ff9800;
            color: white;
            font-size: 1rem;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #fb8c00;
        }
        body {
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            background-color: #f9f9f9;
        }
        .container {
            display: grid;
            grid-template-columns: repeat(5, 120px);
            gap: 15px;
            margin-top: 20px;
        }
        .card {
            width: 120px;
            height: 120px;
            display: flex;
            justify-content: center;
            align-items: center;
            border-radius: 10px;
            background-color: #e3f2fd;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            font-weight: bold;
            font-size: 1rem;
            cursor: pointer;
            transition: transform 0.3s, background-color 0.3s;
        }
        .card.revealed {
            background-color: #4caf50;
            color: white;
        }
        .card.incorrect {
            background-color: #f44336;
            color: white;
        }
        button {
            padding: 10px 20px;
            margin: 20px;
            border-radius: 12px;
            border: none;
            background-color: #2196f3;
            color: white;
            font-size: 1rem;
            cursor: pointer;
        }
        body {
            font-family: 'Poppins', sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
            background: linear-gradient(135deg, #74ebd5 0%, #ACB6E5 100%);
            color: #333;
        }

        h1 {
            font-size: 2rem;
            color: #fff;
            text-shadow: 2px 2px 5px rgba(0, 0, 0, 0.2);
            margin-bottom: 20px;
        }

        .container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 20px;
            width: 100%;
            max-width: 8000px;
            perspective: 10000px;
        }

        .card {
            width: 120px;
            height: 120px;
            position: relative;
            transform-style: preserve-3d;
            transition: transform 0.6s;
            cursor: pointer;
        }

        .card-inner {
            position: absolute;
            width: 100%;
            height: 100%;
            border-radius: 15px;
            box-shadow: 0 8px 15px rgba(0, 0, 0, 0.1);
            background: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            font-weight: bold;
            font-size: 1rem;
            backface-visibility: hidden;
            transition: background-color 0.3s;
        }

        .card-front {
            background-color: #1e88e5;
            color: #fff;
            transform: rotateY(180deg);
        }

        .card.revealed .card-inner {
            transform: rotateY(180deg);
        }

        .card.incorrect .card-inner {
            background-color: #f44336;
            color: white;
        }

        button {
            padding: 12px 30px;
            margin-top: 20px;
            border-radius: 12px;
            border: none;
            background-color: #ff9800;
            color: white;
            font-size: 1rem;
            cursor: pointer;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.2);
            transition: background-color 0.3s;
        }

        button:hover {
            background-color: #fb8c00;
        }
    </style>
</head>
<body>
    <h1>Game Simple Memory: Information System</h1>
    <div class="container" id="cardContainer"></div>
    <button onclick="revealAllCards()">Reveal Semua Kartu</button>
    <button onclick="closeAllCards()">Tutup Semua Kartu</button>

    <script>
        const words = [
            "Database", "Server", "Cloud", "Network", "Firewall",
            "Algorithm", "Software", "Hardware", "Backup", "Encryption",
            "Interface", "Protocol", "Analytics", "Storage", "Processor",
            "Router", "Switch", "IoT", "AI", "Blockchain",
            "Dashboard", "API", "Bug", "Patch", "Data",
            "Compile", "Load Balancer", "Cache", "Middleware", "Authentication",
            "Authorization", "Replication", "Latency", "Throughput", "Virtualization",
            "Container", "Microservices", "DevOps", "Scalability", "Performance",
            "Cluster", "Instance", "Deployment", "Codebase", "Framework",
            "Library", "Versioning", "Git", "Websocket", "DNS",
            "IP Address", "Subnet", "Gateway", "Topology", "Bandwidth"
        ];

        let firstCard = null;
        let secondCard = null;
        let lockBoard = false;

        const container = document.getElementById("cardContainer");

        function shuffleArray(array) {
            for (let i = array.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [array[i], array[j]] = [array[j], array[i]];
            }
        }

        function createBoard() {
            container.innerHTML = "";
            shuffleArray(words);
            words.forEach((word) => {
                const card = document.createElement("div");
                card.className = "card";
                card.dataset.word = word;
                card.textContent = "?";
                card.onclick = () => handleCardClick(card);
                container.appendChild(card);
            });
        }

        function handleCardClick(card) {
            if (lockBoard || card === firstCard || card.classList.contains("revealed")) return;

            card.textContent = card.dataset.word;
            card.classList.add("revealed");

            if (!firstCard) {
                firstCard = card;
                return;
            }

            secondCard = card;
            checkForMatch();
        }

        function checkForMatch() {
            const isMatch = firstCard.dataset.word === secondCard.dataset.word;
            if (isMatch) {
                resetTurn();
            } else {
                lockBoard = true;
                setTimeout(() => {
                    firstCard.classList.remove("revealed");
                    secondCard.classList.remove("revealed");
                    firstCard.textContent = "?";
                    secondCard.textContent = "?";
                    resetTurn();
                }, 1000);
            }
        }

        function resetTurn() {
            [firstCard, secondCard] = [null, null];
            lockBoard = false;
        }

        function revealAllCards() {
            const allCards = document.querySelectorAll(".card");
            allCards.forEach(card => {
                card.textContent = card.dataset.word;
                card.classList.add("revealed");
            });
        }

        function closeAllCards() {
            const allCards = document.querySelectorAll(".card");
            allCards.forEach(card => {
                card.textContent = "?";
                card.classList.remove("revealed");
            });
        }

        window.onload = () => createBoard();
    </script>
</body>
</html>