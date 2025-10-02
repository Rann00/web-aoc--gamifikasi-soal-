<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toggle Challenge PHP dengan Hidup/Mati</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" integrity="sha512-Fo3rlrZj/k7ujTnHq+6K2X0LqvP0FPqWvWwZz9XjeJ3f4FJpFQp6rVuSgRv0rF4SPL5KdG4iN4ayFX0pr+jT6w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 20px;
            background-color: #f9f9f9;
        }
        .item-button {
            padding: 10px 20px;
            border-radius: 12px;
            border: none;
            cursor: pointer;
            margin: 10px;
            transition: background-color 0.3s, color 0.3s;
            display: flex;
            align-items: center;
            gap: 10px;
            width: 250px;
            justify-content: space-between;
            background-color: #e3f2fd;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .active {
            background-color: #4caf50;
            color: white;
        }
        .inactive {
            background-color: #f44336;
            color: white;
        }
        .icon {
            font-size: 1.5rem;
        }
        .active-items {
            margin-top: 20px;
            background-color: #fff;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 350px;
        }
        .challenge-item {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 10px;
            border-radius: 10px;
            margin-bottom: 10px;
            background-color: #e8f5e9;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }
        .challenge-item.inactive {
            background-color: #ffebee;
        }
        .status-text {
            font-weight: bold;
        }
    </style>
</head>
<body>
    <?php
    session_start();

    $challenges = ["Sistem Informasi", "Teknologi Informasi", "Matematika", "Geografi"];

    if (!isset($_SESSION['challengeStatus'])) {
        foreach ($challenges as $challenge) {
            $_SESSION['challengeStatus'][$challenge] = false; // default non-aktif
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['toggleChallenge'])) {
        $challengeToToggle = $_POST['toggleChallenge'];
        $_SESSION['challengeStatus'][$challengeToToggle] = !$_SESSION['challengeStatus'][$challengeToToggle];
    }
    ?>

    <h1>Daftar Challenge</h1>
    <form method="post">
        <?php foreach ($challenges as $challenge): ?>
            <?php $isActive = $_SESSION['challengeStatus'][$challenge]; ?>
            <button type="submit" name="toggleChallenge" value="<?php echo $challenge; ?>"
                class="item-button <?php echo $isActive ? 'active' : 'inactive'; ?>">
                <span><?php echo $challenge; ?></span>
                <span class="status-text"><?php echo $isActive ? '' : ''; ?></span>
                <i class="icon <?php echo $isActive ? 'fas fa-toggle-on' : 'fas fa-toggle-off'; ?>"></i>
            </button>
        <?php endforeach; ?>
    </form>

    <div class="active-items">
        <h2>Challenges:</h2>
        <?php $activeChallenges = array_filter($_SESSION['challengeStatus'], fn($status) => $status); ?>
        <?php if (!empty($activeChallenges)): ?>
            <ul>
                <?php foreach ($activeChallenges as $challenge => $status): ?>
                    <li class="challenge-item <?php echo $status ? 'active' : 'inactive'; ?>">
                        <span>
                            <i class="fas fa-check-circle icon" style="color: #4caf50;"></i>
                            <?php echo htmlspecialchars($challenge); ?>
                        </span>
                        <span class="status-text"><?php echo $status ? 'Selesai' : 'Belum Selesai'; ?></span>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php else: ?>
            <p>Tidak ada challenge yang selesai.</p>
        <?php endif; ?>
    </div>
</body>
</html>
