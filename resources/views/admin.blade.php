<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - Super Ace Style Slot Game</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Arial', sans-serif;
            background: #f4f6f9;
            min-height: 100vh;
        }

        .header {
            background: #2c3e50;
            color: white;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .header h1 {
            margin-bottom: 10px;
        }

        .nav {
            display: flex;
            gap: 20px;
            margin-top: 10px;
        }

        .nav button {
            background: #3498db;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
        }

        .nav button:hover {
            background: #2980b9;
        }

        .nav button.active {
            background: #e74c3c;
        }

        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 0 20px;
        }

        .section {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }

        .section h2 {
            margin-bottom: 20px;
            color: #2c3e50;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 20px;
        }

        .stat-card {
            background: #3498db;
            color: white;
            padding: 20px;
            border-radius: 10px;
            text-align: center;
        }

        .stat-card h3 {
            font-size: 2em;
            margin-bottom: 10px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .table th,
        .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .table th {
            background: #f8f9fa;
            font-weight: bold;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        .form-group input,
        .form-group select {
            width: 100%;
            padding: 10px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 1em;
        }

        .btn {
            background: #27ae60;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 1em;
        }

        .btn:hover {
            background: #229954;
        }

        .btn-danger {
            background: #e74c3c;
        }

        .btn-danger:hover {
            background: #c0392b;
        }

        .hidden {
            display: none;
        }

        .loading {
            opacity: 0.6;
            pointer-events: none;
        }

        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }

        .alert-success {
            background: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        @media (max-width: 768px) {
            .nav {
                flex-direction: column;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>🎰 Admin Panel - Super Ace Style Slot Game</h1>
        <div class="nav">
            <button onclick="showSection('stats')" class="active">Statistics</button>
            <button onclick="showSection('users')">Users</button>
            <button onclick="showSection('spins')">Spins</button>
            <button onclick="showSection('transactions')">Transactions</button>
            <button onclick="showSection('settings')">Settings</button>
            <button onclick="logout()" class="btn-danger">Logout</button>
        </div>
    </div>

    <div class="container">
        <!-- Statistics Section -->
        <div id="statsSection" class="section">
            <h2>Game Statistics</h2>
            <div class="stats-grid" id="statsGrid">
                <!-- Stats will be loaded here -->
            </div>
            <div id="recentSpins">
                <h3>Recent Spins</h3>
                <div id="recentSpinsList"></div>
            </div>
        </div>

        <!-- Users Section -->
        <div id="usersSection" class="section hidden">
            <h2>User Management</h2>
            <div class="form-group">
                <button class="btn" onclick="adjustBalance()">Adjust User Balance</button>
            </div>
            <div id="balanceAdjustmentForm" class="hidden">
                <h3>Adjust User Balance</h3>
                <div class="form-group">
                    <label>User ID:</label>
                    <input type="number" id="adjustUserId" placeholder="Enter User ID">
                </div>
                <div class="form-group">
                    <label>Amount:</label>
                    <input type="number" id="adjustAmount" placeholder="Enter amount" step="0.01">
                </div>
                <div class="form-group">
                    <label>Type:</label>
                    <select id="adjustType">
                        <option value="add">Add</option>
                        <option value="subtract">Subtract</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>Note:</label>
                    <input type="text" id="adjustNote" placeholder="Optional note">
                </div>
                <button class="btn" onclick="submitBalanceAdjustment()">Submit</button>
                <button class="btn btn-danger" onclick="cancelBalanceAdjustment()">Cancel</button>
            </div>
            <table class="table" id="usersTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Role</th>
                        <th>Balance</th>
                        <th>Created</th>
                    </tr>
                </thead>
                <tbody id="usersTableBody">
                    <!-- Users will be loaded here -->
                </tbody>
            </table>
        </div>

        <!-- Spins Section -->
        <div id="spinsSection" class="section hidden">
            <h2>All Spins</h2>
            <table class="table" id="spinsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Bet Amount</th>
                        <th>Win Amount</th>
                        <th>Result</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody id="spinsTableBody">
                    <!-- Spins will be loaded here -->
                </tbody>
            </table>
        </div>

        <!-- Transactions Section -->
        <div id="transactionsSection" class="section hidden">
            <h2>All Transactions</h2>
            <table class="table" id="transactionsTable">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>User</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Balance After</th>
                        <th>Note</th>
                        <th>Date</th>
                    </tr>
                </thead>
                <tbody id="transactionsTableBody">
                    <!-- Transactions will be loaded here -->
                </tbody>
            </table>
        </div>

        <!-- Settings Section -->
        <div id="settingsSection" class="section hidden">
            <h2>Game Settings</h2>
            <div id="settingsForm">
                <div class="form-group">
                    <label>Number of Reels:</label>
                    <input type="number" id="reelsSetting" min="3" max="10">
                </div>
                <div class="form-group">
                    <label>Symbols (comma-separated):</label>
                    <input type="text" id="symbolsSetting" placeholder="A,K,Q,J,10,9,8,7">
                </div>
                <button class="btn" onclick="updateSettings()">Update Settings</button>
            </div>
        </div>
    </div>

    <script>
        let token = localStorage.getItem('adminToken');
        let currentSection = 'stats';

        // Check if admin is logged in
        if (!token) {
            window.location.href = '/admin-login';
        }

        // Load initial data
        loadStats();

        function showSection(section) {
            // Hide all sections
            document.querySelectorAll('.section').forEach(s => s.classList.add('hidden'));
            document.querySelectorAll('.nav button').forEach(b => b.classList.remove('active'));
            
            // Show selected section
            document.getElementById(section + 'Section').classList.remove('hidden');
            event.target.classList.add('active');
            currentSection = section;

            // Load section data
            switch(section) {
                case 'stats':
                    loadStats();
                    break;
                case 'users':
                    loadUsers();
                    break;
                case 'spins':
                    loadSpins();
                    break;
                case 'transactions':
                    loadTransactions();
                    break;
                case 'settings':
                    loadSettings();
                    break;
            }
        }

        async function loadStats() {
            try {
                const response = await fetch('/api/admin/stats', {
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Content-Type': 'application/json'
                    }
                });

                if (response.ok) {
                    const data = await response.json();
                    displayStats(data.data);
                } else {
                    showAlert('Failed to load statistics', 'error');
                }
            } catch (error) {
                showAlert('Error loading statistics: ' + error.message, 'error');
            }
        }

        function displayStats(stats) {
            const statsGrid = document.getElementById('statsGrid');
            statsGrid.innerHTML = `
                <div class="stat-card">
                    <h3>${stats.total_users}</h3>
                    <p>Total Users</p>
                </div>
                <div class="stat-card">
                    <h3>${stats.total_spins}</h3>
                    <p>Total Spins</p>
                </div>
                <div class="stat-card">
                    <h3>$${stats.total_bets.toFixed(2)}</h3>
                    <p>Total Bets</p>
                </div>
                <div class="stat-card">
                    <h3>$${stats.total_wins.toFixed(2)}</h3>
                    <p>Total Wins</p>
                </div>
                <div class="stat-card">
                    <h3>${stats.house_edge}%</h3>
                    <p>House Edge</p>
                </div>
            `;

            const recentSpinsList = document.getElementById('recentSpinsList');
            recentSpinsList.innerHTML = stats.recent_spins.map(spin => `
                <div style="padding: 10px; border-bottom: 1px solid #eee;">
                    <strong>${spin.user.name}</strong> - ${spin.spin_result.join(' - ')} - 
                    Bet: $${spin.bet_amount} - Win: $${spin.win_amount} - 
                    ${new Date(spin.created_at).toLocaleString()}
                </div>
            `).join('');
        }

        async function loadUsers() {
            try {
                const response = await fetch('/api/admin/users', {
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Content-Type': 'application/json'
                    }
                });

                if (response.ok) {
                    const data = await response.json();
                    displayUsers(data.data.data);
                } else {
                    showAlert('Failed to load users', 'error');
                }
            } catch (error) {
                showAlert('Error loading users: ' + error.message, 'error');
            }
        }

        function displayUsers(users) {
            const tbody = document.getElementById('usersTableBody');
            tbody.innerHTML = users.map(user => `
                <tr>
                    <td>${user.id}</td>
                    <td>${user.name || 'N/A'}</td>
                    <td>${user.phone_number}</td>
                    <td>${user.role}</td>
                    <td>$${user.balance.toFixed(2)}</td>
                    <td>${new Date(user.created_at).toLocaleDateString()}</td>
                </tr>
            `).join('');
        }

        async function loadSpins() {
            try {
                const response = await fetch('/api/admin/spins', {
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Content-Type': 'application/json'
                    }
                });

                if (response.ok) {
                    const data = await response.json();
                    displaySpins(data.data.data);
                } else {
                    showAlert('Failed to load spins', 'error');
                }
            } catch (error) {
                showAlert('Error loading spins: ' + error.message, 'error');
            }
        }

        function displaySpins(spins) {
            const tbody = document.getElementById('spinsTableBody');
            tbody.innerHTML = spins.map(spin => `
                <tr>
                    <td>${spin.id}</td>
                    <td>${spin.user.name || 'N/A'}</td>
                    <td>$${spin.bet_amount.toFixed(2)}</td>
                    <td>$${spin.win_amount.toFixed(2)}</td>
                    <td>${spin.spin_result.join(' - ')}</td>
                    <td>${new Date(spin.created_at).toLocaleString()}</td>
                </tr>
            `).join('');
        }

        async function loadTransactions() {
            try {
                const response = await fetch('/api/admin/transactions', {
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Content-Type': 'application/json'
                    }
                });

                if (response.ok) {
                    const data = await response.json();
                    displayTransactions(data.data.data);
                } else {
                    showAlert('Failed to load transactions', 'error');
                }
            } catch (error) {
                showAlert('Error loading transactions: ' + error.message, 'error');
            }
        }

        function displayTransactions(transactions) {
            const tbody = document.getElementById('transactionsTableBody');
            tbody.innerHTML = transactions.map(transaction => `
                <tr>
                    <td>${transaction.id}</td>
                    <td>${transaction.user.name || 'N/A'}</td>
                    <td>${transaction.type}</td>
                    <td>$${transaction.amount.toFixed(2)}</td>
                    <td>$${transaction.balance_after.toFixed(2)}</td>
                    <td>${transaction.note || 'N/A'}</td>
                    <td>${new Date(transaction.created_at).toLocaleString()}</td>
                </tr>
            `).join('');
        }

        async function loadSettings() {
            try {
                const response = await fetch('/api/game-settings', {
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Content-Type': 'application/json'
                    }
                });

                if (response.ok) {
                    const data = await response.json();
                    document.getElementById('reelsSetting').value = data.data.reels;
                    document.getElementById('symbolsSetting').value = data.data.symbols.join(',');
                } else {
                    showAlert('Failed to load settings', 'error');
                }
            } catch (error) {
                showAlert('Error loading settings: ' + error.message, 'error');
            }
        }

        function adjustBalance() {
            document.getElementById('balanceAdjustmentForm').classList.remove('hidden');
        }

        function cancelBalanceAdjustment() {
            document.getElementById('balanceAdjustmentForm').classList.add('hidden');
        }

        async function submitBalanceAdjustment() {
            const userId = document.getElementById('adjustUserId').value;
            const amount = document.getElementById('adjustAmount').value;
            const type = document.getElementById('adjustType').value;
            const note = document.getElementById('adjustNote').value;

            if (!userId || !amount) {
                showAlert('Please fill in all required fields', 'error');
                return;
            }

            try {
                const response = await fetch('/api/admin/adjust-balance', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        user_id: userId,
                        amount: amount,
                        type: type,
                        note: note
                    })
                });

                const data = await response.json();
                
                if (data.success) {
                    showAlert('Balance adjusted successfully', 'success');
                    cancelBalanceAdjustment();
                    loadUsers();
                } else {
                    showAlert('Failed to adjust balance: ' + data.message, 'error');
                }
            } catch (error) {
                showAlert('Error adjusting balance: ' + error.message, 'error');
            }
        }

        async function updateSettings() {
            const reels = document.getElementById('reelsSetting').value;
            const symbols = document.getElementById('symbolsSetting').value.split(',').map(s => s.trim());

            try {
                const response = await fetch('/api/admin/game-settings', {
                    method: 'POST',
                    headers: {
                        'Authorization': 'Bearer ' + token,
                        'Content-Type': 'application/json'
                    },
                    body: JSON.stringify({
                        reels: parseInt(reels),
                        symbols: symbols
                    })
                });

                const data = await response.json();
                
                if (data.success) {
                    showAlert('Settings updated successfully', 'success');
                } else {
                    showAlert('Failed to update settings: ' + data.message, 'error');
                }
            } catch (error) {
                showAlert('Error updating settings: ' + error.message, 'error');
            }
        }

        function showAlert(message, type) {
            const alert = document.createElement('div');
            alert.className = `alert alert-${type}`;
            alert.textContent = message;
            
            const container = document.querySelector('.container');
            container.insertBefore(alert, container.firstChild);
            
            setTimeout(() => {
                alert.remove();
            }, 5000);
        }

        function logout() {
            localStorage.removeItem('adminToken');
            window.location.href = '/admin-login';
        }
    </script>
</body>
</html>
