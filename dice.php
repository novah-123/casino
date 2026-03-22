<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vibrant Games | Lucky Dice</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/canvas-confetti@1.6.0/dist/confetti.browser.min.js"></script>
</head>
<body>
    <div class="dashboard-wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="logo">
                <h1>VIBRANT<br>GAMES</h1>
            </div>
            <nav class="sidebar-nav">
                <a href="index.php"><i class="fa-solid fa-house"></i> Home</a>
                <a href="#"><i class="fa-solid fa-user"></i> Account</a>
                <a href="#"><i class="fa-solid fa-bell"></i> Notifications</a>
                <a href="#"><i class="fa-solid fa-circle-info"></i> Support & Info</a>
            </nav>
            <div class="sidebar-bottom">
                <a href="#"><i class="fa-solid fa-gear"></i> Settings</a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <header class="top-header">
                <div class="welcome-section">
                    <div class="avatar"><i class="fa-solid fa-user-circle"></i></div>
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
                            <span class="amount" id="top-balance">₱12,750.00</span>
                        </div>
                    </div>
                </div>
            </header>

            <div class="slots-game-board">
                <h2 class="game-title">LUCKY DICE</h2>
                
                <!-- 3D Dice Tray -->
                <div class="dice-tray">
                    <div class="dice-container">
                        <!-- Die 1 (Cyan) -->
                        <div id="die1" class="die die-cyan">
                            <div class="face front">1</div>
                            <div class="face back">6</div>
                            <div class="face right">3</div>
                            <div class="face left">4</div>
                            <div class="face top">5</div>
                            <div class="face bottom">2</div>
                        </div>
                        <!-- Die 2 (Magenta) -->
                        <div id="die2" class="die die-magenta">
                            <div class="face front">1</div>
                            <div class="face back">6</div>
                            <div class="face right">3</div>
                            <div class="face left">4</div>
                            <div class="face top">5</div>
                            <div class="face bottom">2</div>
                        </div>
                    </div>
                </div>

                <!-- Session Stats Panel -->
                <div class="session-stats">
                    <div class="stat-item">SESSION BET: <span id="session-bet">₱0.00</span></div>
                    <div class="stat-item">SESSION WIN: <span id="session-win" class="text-green">₱0.00</span></div>
                    <div class="stat-item">SESSION BAL: <span id="session-bal" class="text-blue">₱12,750.00</span></div>
                </div>

                <!-- Betting Area -->
<div class="betting-dashboard">
    
    <div class="tokens-wrapper">
        <p>PLACE YOUR BET</p>
        <div class="tokens-container">
            <!-- LOW BET -->
            <div class="bet-option" data-tooltip="Win 2x if sum is 2-6 (Bet ₱10)">
                <button class="token-btn token-odd" onclick="placeBet('low', 10, event)">LOW</button>
            </div>
            
            <!-- CENTER JACKPOT: DOUBLES -->
            <div class="bet-option center-jackpot" data-tooltip="Win 6x if both dice show the same number! (Bet ₱50)">
                <button class="token-btn token-lucky" onclick="placeBet('doubles', 50, event)">DOUBLES</button>
            </div>
            
            <!-- HIGH BET -->
            <div class="bet-option" data-tooltip="Win 2x if sum is 8-12 (Bet ₱10)">
                <button class="token-btn token-even" onclick="placeBet('high', 10, event)">HIGH</button>
            </div>
        </div>
    </div>

    <!-- Prediction Panel (History Trend) -->
    <div class="prediction-panel">
        <p>HISTORY TREND</p>
        <i class="fa-solid fa-chart-line chart-icon"></i>
        <small>NEXT SUGGESTED BET:</small>
        <strong id="suggested-bet" class="text-blue">HIGH (75%)</strong>
    </div>

    <!-- Action Buttons -->
    <div class="action-buttons">
        <button class="action-btn submit-btn" onclick="submitBet()">SUBMIT</button>
        <button class="action-btn cancel-btn" onclick="cancelBet()">CANCEL</button>
        <button class="action-btn history-btn" onclick="openHistory()"><i class="fa-solid fa-list"></i> HISTORY</button>
    </div>
</div>

            </div>
            <div class="live-ticker">
    <div class="ticker-content">
        <span><i class="fa-solid fa-gem"></i> Player123 won ₱500 on Slots!</span>
        <span><i class="fa-solid fa-dice"></i> AcePlayer won ₱300 on Doubles!</span>
        <span><i class="fa-solid fa-gem"></i> User888 won ₱1,200 on Lucky 7!</span>
        <span><i class="fa-solid fa-dice"></i> PinoyGamer lost ₱10 (Low bet)</span>
    </div>
</div>
        </main>
    </div>

    <!-- Modals (Confirmed, Result, History) -->
    <div id="bet-confirmed" class="bet-confirmed-popup"><i class="fa-solid fa-circle-check"></i> BET CONFIRMED</div>

    <div id="result-overlay" class="overlay">
        <div class="popup-card">
            <h2 id="result-title">YOU WIN!</h2>
            <p class="result-subtitle">Your Bet: <span id="result-bet-detail">LOW bet of ₱10</span></p>
            <p class="result-subtitle">Roll Result:</p>
            <div id="result-numbers" class="result-numbers">3 + 2 = 5</div>
            <button class="play-btn mt-20" onclick="closeResult()">PLAY AGAIN</button>
        </div>
    </div>

    <!-- History Popup (Same structure as slots) -->
    <div id="history-overlay" class="overlay">
        <div class="history-card">
            <div class="history-header">
                <h3>TRANSACTION HISTORY</h3>
                <i class="fa-solid fa-xmark close-icon" onclick="closeHistory()"></i>
            </div>
            <table>
                <thead>
                    <tr><th>Date</th><th>Bet Type</th><th>Amount</th><th>Result</th><th>Status</th></tr>
                </thead>
                <tbody id="history-body"></tbody>
            </table>
        </div>
    </div>

    <script>
        let spinsCount = 0; // Add this with your other variables at the top
        let balance = 12750;
        let sessionWin = 0;
        let currentBetAmount = 0;
        let currentBetType = '';
        let isRolling = false;

        // --- 1. Betting Logic & Floating Token ---
        function placeBet(type, amount, event) {
            if (isRolling) return;
            currentBetType = type;
            currentBetAmount = amount;

            document.querySelectorAll('.token-btn').forEach(btn => btn.classList.remove('active-token'));
            const clickedBtn = event.currentTarget;
            clickedBtn.classList.add('active-token');
            document.getElementById('session-bet').innerText = `₱${amount.toFixed(2)}`;

            // Physical Token Animation
            const floatingToken = document.createElement('div');
            floatingToken.className = `floating-token token-anim-${type === 'high' ? 'even' : (type === 'low' ? 'odd' : 'lucky7')}`;
            floatingToken.innerText = `+₱${amount}`; 
            
            const rect = clickedBtn.getBoundingClientRect();
            floatingToken.style.left = `${rect.left + (rect.width / 2) - 25}px`;
            floatingToken.style.top = `${rect.top}px`;
            
            document.body.appendChild(floatingToken);
            setTimeout(() => { floatingToken.remove(); }, 1000);
        }

        function cancelBet() {
            if (isRolling) return;
            currentBetAmount = 0;
            currentBetType = '';
            document.getElementById('session-bet').innerText = "₱0.00";
            document.querySelectorAll('.token-btn').forEach(btn => btn.classList.remove('active-token'));
        }

        // --- 2. Dice Rolling Logic ---
        function submitBet() {
            if (isRolling) return;
            if (currentBetAmount === 0) return alert("Please place a bet!");
            if (balance < currentBetAmount) return alert("Insufficient balance!");

            // Show Confirmed
            const confirmPopup = document.getElementById('bet-confirmed');
            confirmPopup.classList.add('show');
            setTimeout(() => { confirmPopup.classList.remove('show'); }, 1500);

            balance -= currentBetAmount;
            updateBalanceUI();

            rollDice();
        }

        function rollDice() {
            isRolling = true;
            const die1 = document.getElementById('die1');
            const die2 = document.getElementById('die2');

            // Add CSS animation class for wild spinning
            die1.style.animation = 'tumble 1s infinite linear';
            die2.style.animation = 'tumble 1s infinite linear reverse';

            setTimeout(() => {
                // Stop CSS animation
                die1.style.animation = 'none';
                die2.style.animation = 'none';

                // Generate results (1-6)
                const result1 = Math.floor(Math.random() * 6) + 1;
                const result2 = Math.floor(Math.random() * 6) + 1;

                // Snap to correct 3D face
                applyDiceRotation(die1, result1);
                applyDiceRotation(die2, result2);

                setTimeout(() => { checkWin(result1, result2); }, 800);
            }, 2000); // Rolls for 2 seconds
        }

        function applyDiceRotation(dieElement, result) {
            // These rotations perfectly align the 3D cube to show the winning face
            const rotations = {
                1: 'rotateX(0deg) rotateY(0deg)',
                6: 'rotateY(180deg)',
                3: 'rotateY(-90deg)',
                4: 'rotateY(90deg)',
                5: 'rotateX(-90deg)',
                2: 'rotateX(90deg)'
            };
            dieElement.style.transform = rotations[result];
        }

        // --- 3. Winning Logic & UI Updates ---
function checkWin(d1, d2) {
    const sum = d1 + d2;
    let winAmount = 0;

    // The New Winning Logic
    if (currentBetType === 'low' && sum >= 2 && sum <= 6) winAmount = currentBetAmount * 2;
    if (currentBetType === 'high' && sum >= 8 && sum <= 12) winAmount = currentBetAmount * 2;
    if (currentBetType === 'doubles' && d1 === d2) winAmount = currentBetAmount * 6; // 6x payout for matching dice!

    // The History Trend Prediction Logic
    spinsCount++;
    if (spinsCount % 5 === 0) {
        const predictions = ['LOW (65%)', 'HIGH (72%)', 'DOUBLES (18%)'];
        document.getElementById('suggested-bet').innerText = predictions[Math.floor(Math.random() * predictions.length)];
    }

    showResultPopup(winAmount, d1, d2, sum);
}

        function showResultPopup(winAmount, d1, d2, sum) {
    const isWin = winAmount > 0;
    const isJackpot = isWin && currentBetType === 'doubles'; // Check if it's the Bongga win!

    balance += winAmount;
    if (isWin) sessionWin += winAmount;
    updateBalanceUI();

    const popupCard = document.querySelector('.popup-card');
    const titleEl = document.getElementById('result-title');
    const numbersEl = document.getElementById('result-numbers');

    // Reset classes first
    popupCard.classList.remove('bongga-win');
    titleEl.classList.remove('bongga-text');

    if (isJackpot) {
        titleEl.innerText = "JACKPOT!!";
        popupCard.classList.add('bongga-win'); // Trigger extreme CSS
        titleEl.classList.add('bongga-text');
        numbersEl.innerText = `🎲 ${d1} & ${d2} 🎲`;
        
        // --- BONGGANG CONFETTI FIREWORKS ---
        let duration = 3 * 1000;
        let end = Date.now() + duration;
        (function frame() {
            confetti({ particleCount: 5, angle: 60, spread: 55, origin: { x: 0 }, colors: ['#ffde00', '#ff00cc', '#00ffff'] });
            confetti({ particleCount: 5, angle: 120, spread: 55, origin: { x: 1 }, colors: ['#ffde00', '#ff00cc', '#00ffff'] });
            if (Date.now() < end) requestAnimationFrame(frame);
        }());
    } else {
        titleEl.innerText = isWin ? "YOU WIN!" : "YOU LOSE!";
        titleEl.style.color = isWin ? "#00e676" : "#ff5252";
        numbersEl.innerText = `${d1} + ${d2} = ${sum}`;
        
        // Normal Confetti
        if (isWin) confetti({ particleCount: 150, spread: 80, origin: { y: 0.6 } });
    }

    document.getElementById('result-bet-detail').innerText = `${currentBetType.toUpperCase()} bet of ₱${currentBetAmount}`;
    document.getElementById('result-overlay').classList.add('show');

    // Update History
    const statusStr = isWin ? 'WIN' : 'LOSS';
    const rowClass = isWin ? 'text-green' : 'text-red';
    const newRow = `<tr>
        <td>${new Date().toLocaleDateString('en-GB')}</td>
        <td>${currentBetType.toUpperCase()}</td>
        <td>₱${currentBetAmount}</td>
        <td>${d1}-${d2} (${sum})</td>
        <td class="${rowClass} font-bold">${statusStr}</td>
    </tr>`;
    document.getElementById('history-body').insertAdjacentHTML('afterbegin', newRow);
}

        function closeResult() {
            document.getElementById('result-overlay').classList.remove('show');
            cancelBet();
            isRolling = false;
        }

        function openHistory() { document.getElementById('history-overlay').classList.add('show'); }
        function closeHistory() { document.getElementById('history-overlay').classList.remove('show'); }
        function updateBalanceUI() {
            document.getElementById('top-balance').innerText = `₱${balance.toFixed(2)}`;
            document.getElementById('session-bal').innerText = `₱${balance.toFixed(2)}`;
            document.getElementById('session-win').innerText = `₱${sessionWin.toFixed(2)}`;
        }
    </script>
</body>
</html>