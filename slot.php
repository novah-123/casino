<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vibrant Slots | Play</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Confetti Script -->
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
                <a href="#"><i class="fa-solid fa-bell"></i> Notif</a>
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
                <h2 class="game-title">VIBRANT SLOTS</h2>
                
                <!-- Slot Machine Reels -->
                <div class="slot-machine">
                    <div class="reel-container">
                        <div id="reel1" class="reel">3</div>
                        <div id="reel2" class="reel num-7 jackpot-7">7</div>
                        <div id="reel3" class="reel">1</div>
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
                    <!-- Tooltip -->
                    <div class="tooltip-container">
                        <i class="fa-solid fa-circle-question tooltip-icon"></i>
                        <div class="tooltip-text">
                            Click ODD/EVEN to bet ₱10, LUCKY 7 to bet ₱50. Win by matching the result. 7-7-7 is the Jackpot!
                        </div>
                    </div>

                    <!-- Betting Tokens -->
<div class="tokens-wrapper">
    <p>PLACE YOUR BET</p>
    <div class="tokens-container">
        <!-- ODD BET -->
        <div class="bet-option" data-tooltip="Win 2x if the sum is ODD (Bet ₱10)">
            <button class="token-btn token-odd" onclick="placeBet('odd', 10, event)">ODD</button>
        </div>
        
        <!-- CENTER JACKPOT -->
        <div class="bet-option center-jackpot" data-tooltip="Win 20x for 7-7-7! Win 3x if any 7 appears (Bet ₱50)">
            <button class="token-btn token-lucky" onclick="placeBet('lucky7', 50, event)">LUCKY 7</button>
        </div>

        <!-- EVEN BET -->
        <div class="bet-option" data-tooltip="Win 2x if the sum is EVEN (Bet ₱10)">
            <button class="token-btn token-even" onclick="placeBet('even', 10, event)">EVEN</button>
        </div>
    </div>
</div>

                    <!-- Prediction Panel -->
                    <div class="prediction-panel">
                        <p>HISTORY TREND</p>
                        <i class="fa-solid fa-chart-line chart-icon"></i>
                        <small>NEXT SUGGESTED BET:</small>
                        <strong id="suggested-bet" class="text-blue">ODD (65%)</strong>
                    </div>

                    <!-- Action Buttons -->
                    <div class="action-buttons">
                        <button class="action-btn submit-btn" onclick="submitBet()">SUBMIT</button>
                        <button class="action-btn cancel-btn" onclick="cancelBet()">CANCEL</button>
                        <button class="action-btn history-btn" onclick="openHistory()"><i class="fa-solid fa-clock-rotate-left"></i> HISTORY</button>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Scrolling Ticker -->
    <div class="live-ticker">
        <div class="ticker-content">
            <span><i class="fa-solid fa-gem"></i> Player123 won ₱500 on Slots!</span>
            <span><i class="fa-solid fa-gem"></i> AcePlayer lost ₱10 (Odd bet)</span>
            <span><i class="fa-solid fa-gem"></i> Player456 won ₱1,200 (Lucky 7)</span>
        </div>
    </div>

    <!-- Popups & Overlays -->
    <div id="bet-confirmed" class="bet-confirmed-popup">
        <i class="fa-solid fa-circle-check"></i> BET CONFIRMED
    </div>

    <!-- Result Popup Overlay -->
    <div id="result-overlay" class="overlay">
        <div class="popup-card">
            <h2 id="result-title">YOU WIN!</h2>
            <p class="result-subtitle">Your Bet: <span id="result-bet-detail">Odd bet of ₱10</span></p>
            <p class="result-subtitle">Winning Numbers:</p>
            <div id="result-numbers" class="result-numbers">7 - 7 - 7</div>
            <button class="play-btn mt-20" onclick="closeResult()">PLAY AGAIN</button>
        </div>
    </div>

    <!-- History Popup Overlay -->
    <div id="history-overlay" class="overlay">
        <div class="history-card">
            <div class="history-header">
                <h3>TRANSACTION HISTORY</h3>
                <i class="fa-solid fa-xmark close-icon" onclick="closeHistory()"></i>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Bet Type</th>
                        <th>Amount</th>
                        <th>Result Numbers</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="history-body">
                    <!-- Dynamic Rows -->
                </tbody>
            </table>
        </div>
    </div>

    <script>
        let balance = 12750;
        let sessionWin = 0;
        let currentBetAmount = 0;
        let currentBetType = '';
        let isSpinning = false;
        let spinsCount = 0;

        // Colors for numbers 1-9
        const numClasses = ['num-1', 'num-2', 'num-3', 'num-4', 'num-5', 'num-6', 'num-7', 'num-8', 'num-9'];

        function placeBet(type, amount, event) {
    if (isSpinning) return;
    
    currentBetType = type;
    currentBetAmount = amount;

    // Highlight the clicked button
    document.querySelectorAll('.token-btn').forEach(btn => btn.classList.remove('active-token'));
    const clickedButton = event.currentTarget; 
    clickedButton.classList.add('active-token');

    document.getElementById('session-bet').innerText = `₱${amount.toFixed(2)}`;

    // --- CREATE THE PHYSICAL TOKEN ---
    const floatingToken = document.createElement('div');
    // We add a specific class based on the type (odd, even, lucky7)
    floatingToken.className = `floating-token token-anim-${type}`;
    floatingToken.innerText = `+${amount}`; 
    
    // Position it exactly in the center of the button
    const rect = clickedButton.getBoundingClientRect();
    floatingToken.style.left = `${rect.left + (rect.width / 2) - 25}px`; // 25px is half the token width
    floatingToken.style.top = `${rect.top}px`;
    
    document.body.appendChild(floatingToken);
    
    // Remove after animation finishes
    setTimeout(() => { floatingToken.remove(); }, 1000);
}
        function cancelBet() {
            if (isSpinning) return;
            currentBetAmount = 0;
            currentBetType = '';
            document.getElementById('session-bet').innerText = "₱0.00";
            document.querySelectorAll('.token-btn').forEach(btn => btn.classList.remove('active-token'));
        }

        function submitBet() {
            if (isSpinning) return;
            if (currentBetAmount === 0) return alert("Please select a bet first!");
            if (balance < currentBetAmount) return alert("Insufficient balance!");

            // Show Confirmed Popup
            const confirmPopup = document.getElementById('bet-confirmed');
            confirmPopup.classList.add('show');
            setTimeout(() => { confirmPopup.classList.remove('show'); }, 1500);

            // Deduct Balance
            balance -= currentBetAmount;
            updateBalanceUI();

            startSpin();
        }

        function startSpin() {
            isSpinning = true;
            let spins = 0;
            const maxSpins = 20;

            const spinInterval = setInterval(() => {
                const reels = [document.getElementById('reel1'), document.getElementById('reel2'), document.getElementById('reel3')];
                
                reels.forEach(reel => {
                    const randomNum = Math.floor(Math.random() * 9) + 1;
                    reel.innerText = randomNum;
                    
                    // Reset classes and add new color class
                    reel.className = 'reel'; 
                    reel.classList.add(`num-${randomNum}`);
                });

                spins++;
                if (spins >= maxSpins) {
                    clearInterval(spinInterval);
                    finalizeSpin();
                }
            }, 100);
        }

        function finalizeSpin() {
            const r1 = Math.floor(Math.random() * 9) + 1;
            const r2 = Math.floor(Math.random() * 9) + 1;
            const r3 = Math.floor(Math.random() * 9) + 1;

            const reels = [document.getElementById('reel1'), document.getElementById('reel2'), document.getElementById('reel3')];
            const results = [r1, r2, r3];

            // Apply final numbers and specific color classes
            reels.forEach((reel, index) => {
                const num = results[index];
                reel.innerText = num;
                reel.className = 'reel'; // reset
                reel.classList.add(`num-${num}`);
                
                // Add outstanding animation if it's a 7
                if (num === 7) reel.classList.add('jackpot-7');
            });

            checkWin(r1, r2, r3);
        }

        function checkWin(r1, r2, r3) {
            const sum = r1 + r2 + r3;
            let winAmount = 0;
            let sevensCount = [r1, r2, r3].filter(n => n === 7).length;

            if (currentBetType === 'odd' && sum % 2 !== 0) winAmount = currentBetAmount * 2;
            if (currentBetType === 'even' && sum % 2 === 0) winAmount = currentBetAmount * 2;
            if (currentBetType === 'lucky7') {
                if (sevensCount === 3) winAmount = currentBetAmount * 20;
                else if (sevensCount > 0) winAmount = currentBetAmount * 3;
            }

            // Update Prediction UI just for design
            spinsCount++;
            if(spinsCount % 5 === 0) {
                const predictions = ['ODD (65%)', 'EVEN (72%)', 'LUCKY 7 (15%)'];
                document.getElementById('suggested-bet').innerText = predictions[Math.floor(Math.random() * predictions.length)];
            }

            setTimeout(() => { showResultPopup(winAmount, r1, r2, r3); }, 800);
        }

        function showResultPopup(winAmount, r1, r2, r3) {
    const isWin = winAmount > 0;
    // Check if it's the ultimate 7-7-7 Jackpot!
    const isJackpot = (currentBetType === 'lucky7' && r1 === 7 && r2 === 7 && r3 === 7); 
    
    const numStr = `${r1}-${r2}-${r3}`;
    const betStr = currentBetType.toUpperCase();

    // Update Balances
    balance += winAmount;
    if(isWin) sessionWin += winAmount;
    updateBalanceUI();
    
    // Get Popup Elements
    const popupCard = document.querySelector('#result-overlay .popup-card');
    const titleEl = document.getElementById('result-title');
    const numbersEl = document.getElementById('result-numbers');

    // Reset Bongga classes first
    popupCard.classList.remove('bongga-win');
    titleEl.classList.remove('bongga-text');

    if (isJackpot) {
        // --- BONGGANG 7-7-7 JACKPOT ---
        titleEl.innerText = "JACKPOT!!";
        popupCard.classList.add('bongga-win'); // Triggers the shaking & glowing border
        titleEl.classList.add('bongga-text');  // Triggers the rainbow text
        numbersEl.innerText = `🎰 ${numStr} 🎰`;
        
        // Continuous Confetti Fireworks (3 seconds)
        let duration = 3 * 1000;
        let end = Date.now() + duration;
        (function frame() {
            confetti({ particleCount: 5, angle: 60, spread: 55, origin: { x: 0 }, colors: ['#ffde00', '#ff00cc', '#00ffff'] });
            confetti({ particleCount: 5, angle: 120, spread: 55, origin: { x: 1 }, colors: ['#ffde00', '#ff00cc', '#00ffff'] });
            if (Date.now() < end) requestAnimationFrame(frame);
        }());
    } else {
        // --- NORMAL WIN / LOSE ---
        titleEl.innerText = isWin ? "YOU WIN!" : "YOU LOSE!";
        titleEl.style.color = isWin ? "#00e676" : "#ff5252";
        numbersEl.innerText = numStr;
        
        // Single Confetti Pop
        if (isWin) confetti({ particleCount: 200, spread: 100, origin: { y: 0.5 } });
    }

    // Populate Bet Details
    document.getElementById('result-bet-detail').innerText = `${betStr} bet of ₱${currentBetAmount}`;
    document.getElementById('result-overlay').classList.add('show');

    // Add to History
    const date = new Date().toLocaleDateString('en-GB'); 
    const rowClass = isWin ? 'text-green' : 'text-red';
    const statusStr = isWin ? 'WIN' : 'LOSS';
    
    const newRow = `<tr>
        <td>${date}</td>
        <td>${betStr}</td>
        <td>₱${currentBetAmount}</td>
        <td style="letter-spacing: 2px;">${numStr}</td>
        <td class="${rowClass} font-bold">${statusStr}</td>
    </tr>`;
    document.getElementById('history-body').insertAdjacentHTML('afterbegin', newRow);
}

        function closeResult() {
            document.getElementById('result-overlay').classList.remove('show');
            cancelBet(); // Reset
            isSpinning = false;
        }

        function openHistory() { document.getElementById('history-overlay').classList.add('show'); }
        function closeHistory() { document.getElementById('history-overlay').classList.remove('show'); }

        function updateBalanceUI() {
            const formattedBal = `₱${balance.toFixed(2)}`;
            document.getElementById('top-balance').innerText = formattedBal;
            document.getElementById('session-bal').innerText = formattedBal;
            document.getElementById('session-win').innerText = `₱${sessionWin.toFixed(2)}`;
        }
    </script>
</body>
</html>