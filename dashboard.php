<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vibrant Games Dashboard</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <div class="dashboard-wrapper">
        <aside class="sidebar">
            <div class="logo">
                <h1>VIBRANT<br>GAMES</h1>
            </div>
            <nav class="sidebar-nav">
                <a href="#" class="active"><i class="fa-solid fa-house"></i> Home</a>
                <a href="#"><i class="fa-solid fa-user"></i> Account</a>
                <a href="#"><i class="fa-solid fa-bell"></i> Notifications</a>
                <a href="#"><i class="fa-solid fa-circle-info"></i> Support & Info</a>
            </nav>
            <div class="sidebar-bottom">
                <a href="#"><i class="fa-solid fa-gear"></i> Settings</a>
            </div>
        </aside>

        <main class="main-content">
            <header class="top-header">
                <div class="welcome-section">
                    <div class="avatar">
                        <i class="fa-solid fa-user-circle"></i>
                    </div>
                    <div class="welcome-text">
                        <span>Welcome Back,</span>
                        <h2>AcePlayer! ⚡</h2>
                    </div>
                </div>
                <div class="wallet-section">
                    <div class="wallet-label">WALLET BALANCE</div>
                    <div class="wallet-amount">
                        <i class="fa-solid fa-sack-dollar"></i>
                        <div class="balance-details">
                            <span class="lbl">BALANCE:</span>
                            <span class="amount">₱12,750.00</span>
                        </div>
                    </div>
                </div>
            </header>

            <h3 class="section-title">PICK A GAME AND START WINNING TODAY.</h3>

            <div class="game-grid">
                <div class="game-card">
    <img src="sloticon.png" alt="Slot Icon" class="icon-style">
    <h3>Slot Machine</h3>
</div>
                    <div class="game-details">
                        <h4>VIBRANT SLOTS</h4>
                        <p>Spin for the Jackpot!</p>
                        <button class="play-btn">PLAY NOW</button>
                    </div>
                </div>

                <div class="game-card">
                    <div class="game-icon">
                        <div class="placeholder-img"><i class="fa-solid fa-dice"></i></div>
                    </div>
                    <div class="game-details">
                        <h4>LUCKY DICE</h4>
                        <p>Roll and Win Big</p>
                        <button class="play-btn">PLAY NOW</button>
                    </div>
                </div>

                <div class="game-card">
                    <div class="game-icon">
                        <div class="placeholder-img"><i class="fa-solid fa-dharmachakra"></i></div>
                    </div>
                    <div class="game-details">
                        <h4>MAGIC ROULETTE</h4>
                        <p>Place Your Bets</p>
                        <button class="play-btn">PLAY NOW</button>
                    </div>
                </div>

                <div class="game-card">
                    <div class="game-icon">
                        <div class="placeholder-img"><i class="fa-solid fa-rainbow"></i></div>
                    </div>
                    <div class="game-details">
                        <h4>COLOR BURST</h4>
                        <p>Predict the Hue</p>
                        <button class="play-btn">PLAY NOW</button>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <div class="live-ticker">
        <div class="ticker-content">
            <span><i class="fa-solid fa-gem"></i> Player123 won ₱500 on Slots!</span>
            <span><i class="fa-solid fa-gem"></i> Player456 won ₱1,200 on Magic Roulette!</span>
            <span><i class="fa-solid fa-gem"></i> AcePlayer won ₱300 on Lucky Dice!</span>
            <span><i class="fa-solid fa-gem"></i> Player123 won ₱500 on Slots!</span>
        </div>
    </div>
</body>
</html>