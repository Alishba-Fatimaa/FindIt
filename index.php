<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FindIt - Lost and Found</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

    <!-- Navigation bar -->
    <header class="navbar">
        <a href="index.php" class="logo">Find<span>It</span></a>
        <nav class="nav-links">
            <a href="lost/list.php">Lost Items</a>
            <a href="found/list.php">Found Items</a>
            <a href="#how">How It Works</a>
        </nav>
        <div class="nav-buttons">
            <a href="auth/login.php" class="btn btn-outline">Login</a>
            <a href="auth/register.php" class="btn">Register</a>
        </div>
    </header>

    <main>
        <!-- Hero and search -->
        <section class="hero">
            <h1>Lost something? Let's find it.</h1>
            <p>Report lost or found belongings and connect with the right person.</p>

            <form class="search-bar" action="lost/list.php" method="GET">
                <input type="text" name="keyword" placeholder="Item name or keyword">
                <select name="category">
                    <option value="">All categories</option>
                    <option>Electronics</option>
                    <option>Accessories</option>
                    <option>Documents</option>
                    <option>Bags</option>
                    <option>Clothing</option>
                    <option>Books</option>
                    <option>Keys</option>
                    <option>Other</option>
                </select>
                <input type="text" name="location" placeholder="Location">
                <button type="submit" class="btn">Search</button>
            </form>
        </section>

        <!-- Recent lost items (sample data for now) -->
        <section class="section">
            <h2>Recently Lost</h2>
            <div class="card-grid">
                <article class="card">
                    <div class="card-image">👛</div>
                    <h3>Black Wallet</h3>
                    <p class="category">Accessories</p>
                    <p>Leather wallet with a zip pocket.</p>
                    <p>📍 University Library · 20 Dec</p>
                    <a href="#" class="btn">View Details</a>
                </article>
                <article class="card">
                    <div class="card-image">🔑</div>
                    <h3>Bunch of Keys</h3>
                    <p class="category">Keys</p>
                    <p>Three keys on a red keychain.</p>
                    <p>📍 Cafeteria · 19 Dec</p>
                    <a href="#" class="btn">View Details</a>
                </article>
            </div>
        </section>

        <!-- Recent found items -->
        <section class="section">
            <h2>Recently Found</h2>
            <div class="card-grid">
                <article class="card">
                    <div class="card-image">🎧</div>
                    <h3>Earphones</h3>
                    <p class="category">Electronics</p>
                    <p>White wireless earphones in a case.</p>
                    <p>📍 Classroom Block · 21 Dec</p>
                    <a href="#" class="btn">View Details</a>
                </article>
                <article class="card">
                    <div class="card-image">🎒</div>
                    <h3>Blue Backpack</h3>
                    <p class="category">Bags</p>
                    <p>Backpack left on a bench.</p>
                    <p>📍 Bus Stop · 18 Dec</p>
                    <a href="#" class="btn">View Details</a>
                </article>
            </div>
        </section>

        <!-- How it works -->
        <section class="section" id="how">
            <h2>How It Works</h2>
            <div class="card-grid">
                <div class="card"><h3>1. Report</h3><p>Post a lost or found item.</p></div>
                <div class="card"><h3>2. Match</h3><p>FindIt suggests possible matches.</p></div>
                <div class="card"><h3>3. Claim</h3><p>Send a claim and verify ownership.</p></div>
            </div>
        </section>

        <!-- Call to action -->
        <section class="cta">
            <h2>Found something that isn't yours?</h2>
            <a href="found/report.php" class="btn">Report a Found Item</a>
        </section>
    </main>

    <footer class="footer">
        <p>&copy; 2026 FindIt. Helping belongings get home.</p>
    </footer>

    <script src="assets/js/script.js"></script>
    

</body>
</html>