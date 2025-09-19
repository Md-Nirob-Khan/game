<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Super Ace Style Slot Game</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .game-container {
            background: rgba(255, 255, 255, 0.95);
            border-radius: 20px;
            padding: 30px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
            text-align: center;
            max-width: 600px;
            width: 90%;
        }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            color: #333;
            font-size: 2.5em;
            margin-bottom: 10px;
        }

        .balance {
            font-size: 1.2em;
            color: #666;
            margin-bottom: 20px;
        }

        .slot-machine {
            background: #2c3e50;
            border-radius: 15px;
            padding: 20px;
            margin: 20px 0;
            box-shadow: inset 0 0 20px rgba(0, 0, 0, 0.5);
        }

        .reels {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-bottom: 20px;
        }

        .reel {
            width: 80px;
            height: 80px;
            background: #fff;
            border: 3px solid #f39c12;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2em;
            font-weight: bold;
            color: #e74c3c;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
        }

        .controls {
            margin: 20px 0;
        }

        .bet-input {
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 1.1em;
            width: 120px;
            margin-right: 10px;
        }

        .spin-btn {
            background: #e74c3c;
            color: white;
            border: none;
            padding: 15px 30px;
            font-size: 1.2em;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            font-weight: bold;
        }

        .spin-btn:hover {
            background: #c0392b;
            transform: translateY(-2px);
        }

        .spin-btn:disabled {
            background: #bdc3c7;
            cursor: not-allowed;
            transform: none;
        }

        .result {
            margin: 20px 0;
            padding: 15px;
            border-radius: 10px;
            font-size: 1.1em;
            font-weight: bold;
        }

        .win {
            background: #d4edda;
            color: #155724;
            border: 2px solid #c3e6cb;
        }

        .lose {
            background: #f8d7da;
            color: #721c24;
            border: 2px solid #f5c6cb;
        }

        .auth-section {
            margin: 20px 0;
        }

        .auth-form {
            display: flex;
            flex-direction: column;
            gap: 10px;
            max-width: 300px;
            margin: 0 auto;
        }

        .auth-form input {
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 1em;
        }

        .auth-form button {
            background: #3498db;
            color: white;
            border: none;
            padding: 12px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
        }

        .auth-form button:hover {
            background: #2980b9;
        }

        .hidden {
            display: none;
        }

        .loading {
            opacity: 0.6;
            pointer-events: none;
        }

        .history {
            margin-top: 20px;
            text-align: left;
        }

        .history h3 {
            margin-bottom: 10px;
            color: #333;
        }

        .history-item {
            background: #f8f9fa;
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
            border-left: 4px solid #3498db;
        }

        @media (max-width: 600px) {
            .game-container {
                padding: 20px;
            }
            
            .reels {
                gap: 5px;
            }
            
            .reel {
                width: 60px;
                height: 60px;
                font-size: 1.5em;
            }
        }
    </style>
</head>
<body>
    <div class="game-container">
        <div class="header">
            <h1>🎰 Super Ace Style Slot Game</h1>
        </div>

        <!-- Authentication Section -->
        <div id="authSection" class="auth-section">
            <div id="loginForm">
                <h3>Login</h3>
                <form class="auth-form" onsubmit="login(event)">
                    <input type="text" id="loginPhone" placeholder="Phone Number" required>
                    <input type="password" id="loginPassword" placeholder="Password" required>
                    <button type="submit">Login</button>
                </form>
                <p>Don't have an account? <a href="#" onclick="showRegister()">Register</a></p>
            </div>

            <div id="registerForm" class="auth-form hidden">
                <h3>Register</h3>
                <form class="auth-form" onsubmit="register(event)">
                    <input type="text" id="registerName" placeholder="Name (Optional)">
                    <input type="text" id="registerPhone" placeholder="Phone Number" required>
                    <input type="password" id="registerPassword" placeholder="Password" required>
                    <input type="password" id="registerPasswordConfirm" placeholder="Confirm Password" required>
                    <button type="submit">Register</button>
                </form>
                <p>Already have an account? <a href="#" onclick="showLogin()">Login</a></p>
            </div>
        </div>

        <!-- Game Section -->
        <div id="gameSection" class="hidden">
            <div class="balance">
                Balance: $<span id="balance">0.00</span>
            </div>

            <div class="slot-machine">
                <div class="reels" id="reels">
                    <div class="reel">?</div>
                    <div class="reel">?</div>
                    <div class="reel">?</div>
                    <div class="reel">?</div>
                    <div class="reel">?</div>
                </div>
            </div>

            <div class="controls">
                <input type="number" id="betAmount" class="bet-input" value="10" min="0.01" step="0.01">
                <button id="spinBtn" class="spin-btn" onclick="spin()">SPIN</button>
            </div>

            <div id="result" class="result hidden"></div>

            <div class="history">
                <h3>Recent Spins</h3>
                <div id="spinHistory"></div>
            </div>

            <div style="margin-top: 20px;">
                <button onclick="logout()" style="background: #e74c3c; color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer;">Logout</button>
            </div>
        </div>
    </div>

    <script>
        let token = localStorage.getItem('token');
        let user = null;

        // Check if user is already logged in
        if (token) {
            checkAuth();
        }

        async function checkAuth() {
            try {
                const response = await fetch('/api/me', {
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Content-Type': 'application/json'
                    }
                });
                
                if (response.ok) {
                    const data = await response.json();
                    user = data.data;
                    showGame();
                } else {
                    localStorage.removeItem('token');
                    showAuth();
                }
            } catch (error) {
                console.error('Auth check failed:', error);
                showAuth();
            }
        }

        async function login(event) {
            event.preventDefault();
            const phone = document.getElementById('loginPhone').value;
            const password = document.getElementById('loginPassword').value;

            try {
                const response = await fetch('/api/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ phone_number: phone, password: password })
                });

                const data = await response.json();
                
                if (data.success) {
                    token = data.data.token;
                    user = data.data.user;
                    localStorage.setItem('token', token);
                    showGame();
                } else {
                    alert('Login failed: ' + data.message);
                }
            } catch (error) {
                alert('Login error: ' + error.message);
            }
        }

        async function register(event) {
            event.preventDefault();
            const name = document.getElementById('registerName').value;
            const phone = document.getElementById('registerPhone').value;
            const password = document.getElementById('registerPassword').value;
            const passwordConfirm = document.getElementById('registerPasswordConfirm').value;

            if (password !== passwordConfirm) {
                alert('Passwords do not match');
                return;
            }

            try {
                const response = await fetch('/api/register', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ 
                        name: name, 
                        phone_number: phone, 
                        password: password, 
                        password_confirmation: passwordConfirm 
                    })
                });

                const data = await response.json();
                
                if (data.success) {
                    token = data.data.token;
                    user = data.data.user;
                    localStorage.setItem('token', token);
                    showGame();
                } else {
                    alert('Registration failed: ' + data.message);
                }
            } catch (error) {
                alert('Registration error: ' + error.message);
            }
        }

        function showLogin() {
            document.getElementById('loginForm').classList.remove('hidden');
            document.getElementById('registerForm').classList.add('hidden');
        }

        function showRegister() {
            document.getElementById('loginForm').classList.add('hidden');
            document.getElementById('registerForm').classList.remove('hidden');
        }

        function showAuth() {
            document.getElementById('authSection').classList.remove('hidden');
            document.getElementById('gameSection').classList.add('hidden');
        }

        function showGame() {
            document.getElementById('authSection').classList.add('hidden');
            document.getElementById('gameSection').classList.remove('hidden');
            updateBalance();
            loadSpinHistory();
        }

        function logout() {
            localStorage.removeItem('token');
            token = null;
            user = null;
            showAuth();
        }

        async function updateBalance() {
            try {
                const response = await fetch('/api/user-profile', {
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Content-Type': 'application/json'
                    }
                });
                
                if (response.ok) {
                    const data = await response.json();
                    document.getElementById('balance').textContent = data.data.balance.toFixed(2);
                }
            } catch (error) {
                console.error('Failed to update balance:', error);
            }
        }

        async function spin() {
            const betAmount = parseFloat(document.getElementById('betAmount').value);
            const spinBtn = document.getElementById('spinBtn');
            const resultDiv = document.getElementById('result');

            if (betAmount <= 0) {
                alert('Please enter a valid bet amount');
                return;
            }

            spinBtn.disabled = true;
            spinBtn.textContent = 'SPINNING...';
            document.body.classList.add('loading');

            // Animate reels
            const reels = document.querySelectorAll('.reel');
            const symbols = ['A', 'K', 'Q', 'J', '10', '9', '8', '7'];
            
            for (let i = 0; i < 20; i++) {
                setTimeout(() => {
                    reels.forEach(reel => {
                        reel.textContent = symbols[Math.floor(Math.random() * symbols.length)];
                    });
                }, i * 100);
            }

            try {
                const response = await fetch('/api/spin', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Content-Type': 'application/json',
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ bet_amount: betAmount })
                });

                const data = await response.json();
                
                setTimeout(() => {
                    if (data.success) {
                        // Set final reel results
                        data.data.spin_result.forEach((symbol, index) => {
                            reels[index].textContent = symbol;
                        });

                        // Show result
                        resultDiv.classList.remove('hidden');
                        if (data.data.win_amount > 0) {
                            resultDiv.className = 'result win';
                            resultDiv.textContent = `🎉 You won $${data.data.win_amount.toFixed(2)}! Multiplier: ${data.data.multiplier}x`;
                        } else {
                            resultDiv.className = 'result lose';
                            resultDiv.textContent = 'Better luck next time!';
                        }

                        updateBalance();
                        loadSpinHistory();
                    } else {
                        alert('Spin failed: ' + data.message);
                    }

                    spinBtn.disabled = false;
                    spinBtn.textContent = 'SPIN';
                    document.body.classList.remove('loading');
                }, 2000);

            } catch (error) {
                alert('Spin error: ' + error.message);
                spinBtn.disabled = false;
                spinBtn.textContent = 'SPIN';
                document.body.classList.remove('loading');
            }
        }

        async function loadSpinHistory() {
            try {
                const response = await fetch('/api/spins?per_page=5', {
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Content-Type': 'application/json'
                    }
                });
                
                if (response.ok) {
                    const data = await response.json();
                    const historyDiv = document.getElementById('spinHistory');
                    historyDiv.innerHTML = '';

                    data.data.data.forEach(spin => {
                        const historyItem = document.createElement('div');
                        historyItem.className = 'history-item';
                        historyItem.innerHTML = `
                            <strong>${spin.spin_result.join(' - ')}</strong><br>
                            Bet: $${spin.bet_amount} | Win: $${spin.win_amount} | ${new Date(spin.created_at).toLocaleString()}
                        `;
                        historyDiv.appendChild(historyItem);
                    });
                }
            } catch (error) {
                console.error('Failed to load spin history:', error);
            }
        }
    </script>
</body>
</html>
