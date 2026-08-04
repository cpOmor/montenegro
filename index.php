<?php
require_once __DIR__ . '/api/config.php';
require_once __DIR__ . '/api/common.php';

$base = montenegro_verify_base_path();
$checkPath = $base . '/check-status.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Government of Montenegro — eVisa Portal Status Check</title>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --montenegro-blue-gradient: linear-gradient(135deg, #1e5ba8 0%, #2563eb 50%, #1d4ed8 100%);
            --navy-header: #08172c;
            --navy-active-underline: #38bdf8;
            --text-dark: #0f172a;
            --text-muted: #475569;
            --bg-light: #f1f5f9;
            --border-color: #cbd5e1;
            --btn-check: #0b2545;
            --btn-reset: #8a99ad;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Open Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #ebf1f7;
            color: var(--text-dark);
            line-height: 1.5;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        /* HEADER TOP BANNER */
        .top-header-banner {
            background: var(--navy-header);
            width: 100%;
        }
        .top-header-banner img.banner-img {
            width: 100%;
            display: block;
        }

        .header-inner {
            max-width: 1240px;
            margin: 0 auto;
            padding: 16px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: var(--navy-header);
            color: #ffffff;
        }

        .header-left {
            display: flex;
            align-items: center;
            gap: 18px;
        }

        .coat-arms-img {
            width: 54px;
            height: auto;
        }

        .ministry-title {
            font-size: 19px;
            font-weight: 700;
            line-height: 1.25;
            max-width: 480px;
            letter-spacing: -0.2px;
        }

        .header-right {
            display: flex;
            flex-direction: column;
            align-items: flex-end;
            gap: 12px;
        }

        .lang-flags {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .flag-box {
            width: 22px;
            height: 15px;
            border-radius: 2px;
            object-fit: cover;
            border: 1px solid rgba(255, 255, 255, 0.4);
            cursor: pointer;
        }

        .flag-box.active {
            border: 1.5px solid #ffffff;
            box-shadow: 0 0 6px rgba(255, 255, 255, 0.8);
        }

        .visa-montenegro-logo-text {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .logo-swoosh {
            width: 48px;
            height: 48px;
        }

        .logo-title-group {
            text-align: left;
        }

        .logo-visa {
            font-size: 32px;
            font-weight: 900;
            letter-spacing: 2px;
            line-height: 0.9;
            color: #ffffff;
        }

        .logo-sub-montenegro {
            font-size: 16px;
            font-weight: 800;
            letter-spacing: 3.5px;
            color: #93c5fd;
            text-transform: uppercase;
        }

        .header-divider-line {
            width: 280px;
            height: 1px;
            background: rgba(255, 255, 255, 0.35);
            margin-top: 4px;
        }

        /* NAVIGATION BAR */
        .main-navbar {
            background-color: var(--navy-header);
            color: #ffffff;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .navbar-inner {
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .nav-left-menu,
        .nav-right-menu {
            display: flex;
            list-style: none;
            gap: 28px;
            align-items: center;
        }

        .nav-left-menu a,
        .nav-right-menu a {
            display: inline-block;
            font-size: 14.5px;
            font-weight: 600;
            color: #e2e8f0;
            padding: 14px 0;
            position: relative;
            transition: color 0.2s;
        }

        .nav-left-menu a:hover,
        .nav-right-menu a:hover {
            color: #ffffff;
        }

        .nav-left-menu a.active {
            color: #ffffff;
            font-weight: 700;
        }

        .nav-left-menu a.active::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            right: 0;
            height: 3px;
            background-color: var(--navy-active-underline);
        }

        /* MAIN CONTENT AREA */
        .main-container {
            max-width: 1240px;
            margin: 32px auto 60px;
            padding: 0 24px;
            flex: 1;
            width: 100%;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 460px 1fr;
            gap: 30px;
            align-items: start;
        }

        /* LEFT INSTRUCTIONS CARD */
        .instructions-card {
            background: #eaf2fb;
            border: 1px solid #cbe0f5;
            border-radius: 8px;
            padding: 28px;
        }

        .instructions-card h2 {
            font-size: 18px;
            font-weight: 800;
            color: #0b2545;
            margin-bottom: 12px;
        }

        .instructions-card p {
            font-size: 13.5px;
            color: var(--text-muted);
            margin-bottom: 16px;
            line-height: 1.6;
        }

        .instructions-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 10px;
        }

        .instructions-list li {
            font-size: 13px;
            color: #334155;
            line-height: 1.5;
            position: relative;
            padding-left: 16px;
        }

        .instructions-list li::before {
            content: '•';
            position: absolute;
            left: 0;
            color: #0b2545;
            font-weight: bold;
        }

        /* RIGHT CHECK STATUS FORM CARD */
        .form-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 30px 35px;
            box-shadow: 0 4px 18px rgba(0, 0, 0, 0.03);
        }

        .form-card h2 {
            font-size: 19px;
            font-weight: 800;
            color: #0b2545;
            margin-bottom: 22px;
        }

        .status-form {
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .form-group {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .form-group label {
            font-size: 13px;
            font-weight: 700;
            color: #1e293b;
        }

        .form-control {
            width: 100%;
            padding: 11px 14px;
            border: 1px solid #cbd5e1;
            border-radius: 5px;
            font-size: 13.5px;
            outline: none;
            background: #f8fafc;
            font-family: inherit;
            transition: border-color 0.2s, background 0.2s;
        }

        .form-control:focus {
            border-color: #2563eb;
            background: #ffffff;
        }

        /* CAPTCHA ROW */
        .captcha-row {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 4px;
        }

        .captcha-box {
            background: #e2e8f0;
            padding: 8px 18px;
            border-radius: 4px;
            font-family: 'Courier New', monospace;
            font-weight: 900;
            font-size: 18px;
            letter-spacing: 5px;
            color: #1e293b;
            font-style: italic;
            user-select: none;
            border: 1px solid #cbd5e1;
        }

        .btn-refresh {
            background-color: #1e3a8a;
            color: #ffffff;
            border: none;
            padding: 8px 14px;
            border-radius: 4px;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* ACTION BUTTONS ROW */
        .form-actions {
            display: flex;
            gap: 12px;
            margin-top: 10px;
        }

        .btn-submit {
            background-color: var(--btn-check);
            color: #ffffff;
            border: none;
            padding: 10px 32px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-submit:hover {
            background-color: #071c35;
        }

        .btn-reset {
            background-color: var(--btn-reset);
            color: #ffffff;
            border: none;
            padding: 10px 24px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            transition: background 0.2s;
        }

        .btn-reset:hover {
            background-color: #64748b;
        }

        /* FOOTER */
        .site-footer {
            background-color: var(--navy-header);
            color: #cbd5e1;
            padding: 18px 0;
            font-size: 13px;
            text-align: center;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        .footer-inner {
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .footer-links a {
            color: #f59e0b;
            font-weight: 600;
            transition: color 0.2s;
        }

        .footer-links a:hover {
            color: #fbbf24;
            text-decoration: underline;
        }

        @media (max-width: 960px) {
            .content-grid {
                grid-template-columns: 1fr;
            }

            .header-inner {
                flex-direction: column;
                gap: 15px;
                text-align: center;
            }

            .header-right {
                align-items: center;
            }

            .nav-left-menu,
            .nav-right-menu {
                gap: 15px;
            }
        }
    </style>
</head>

<body>

    <!-- TOP HEADER BANNER -->
    <header class="top-header-banner">
        <?php if (file_exists(__DIR__ . '/images/top.png')): ?>
            <img src="images/top.png" class="banner-img" alt="Government of Montenegro Header Banner">
        <?php else: ?>
            <div class="header-inner">
                <div class="header-left">
                    <img src="images/logo.png" class="coat-arms-img" alt="Coat of Arms of Montenegro">
                    <div class="ministry-title">
                        Ministarstvo vanjskih poslova Crne Gore<br>
                        <span style="font-weight: 400; font-size: 14px; color: #93c5fd;">Ministry of Foreign Affairs of Montenegro</span>
                    </div>
                </div>

                <div class="header-right">
                    <div class="lang-flags">
                        <img src="https://flagcdn.com/w20/me.png" class="flag-box active" title="Crnogorski" alt="ME">
                        <img src="https://flagcdn.com/w20/gb.png" class="flag-box" title="English" alt="EN">
                        <img src="https://flagcdn.com/w20/de.png" class="flag-box" title="Deutsch" alt="DE">
                        <img src="https://flagcdn.com/w20/it.png" class="flag-box" title="Italiano" alt="IT">
                    </div>
                    <div class="visa-montenegro-logo-text">
                        <div class="logo-title-group">
                            <div class="logo-visa">VISA</div>
                            <div class="logo-sub-montenegro">MONTENEGRO</div>
                        </div>
                    </div>
                    <div class="header-divider-line"></div>
                </div>
            </div>
        <?php endif; ?>
    </header>

    <!-- NAVIGATION BAR -->
    <nav class="main-navbar">
        <div class="navbar-inner">
            <ul class="nav-left-menu">
                <li><a href="<?php echo htmlspecialchars($base); ?>">Home</a></li>
                <li><a href="<?php echo htmlspecialchars($base); ?>" class="active">Visa Status Check</a></li>
                <li><a href="#">FAQ</a></li>
                <li><a href="#">Contact Us</a></li>
            </ul>

            <ul class="nav-right-menu">
                <li><a href="#">Employer Login</a></li>
                <li><a href="#">Job Seeker</a></li>
            </ul>
        </div>
    </nav>

    <!-- MAIN CONTENT AREA -->
    <main class="main-container">
        <div class="content-grid">

            <!-- LEFT CARDS: INSTRUCTIONS -->
            <div class="instructions-card">
                <h2>Instructions for Visa Application Status Check</h2>
                <p>Welcome to the Government of Montenegro eVisa Portal. Use this page to verify the status of your Employment Permit / Entry Visa.</p>
                <ul class="instructions-list">
                    <li>Enter your Travel Document Number. Alphabets should be in upper case.</li>
                    <li>Enter your Date of Birth in YYYY-MM-DD format.</li>
                    <li>Select your Nationality from the dropdown list.</li>
                    <li>Select Application ID or Visa Grant Number.</li>
                    <li>Enter the displayed Captcha Code before submitting.</li>
                </ul>
            </div>

            <!-- RIGHT CARD: CHECK VISA APPLICATION STATUS FORM -->
            <div class="form-card">
                <h2>Check Visa Application Status</h2>

                <form class="status-form" action="<?php echo htmlspecialchars($checkPath); ?>" method="get">
                    
                    <div class="form-group">
                        <label>Travel Document Number</label>
                        <input type="text" name="passport" class="form-control" placeholder="Enter Travel Document Number">
                    </div>

                    <div class="form-group">
                        <label>Date of Birth (YYYY-MM-DD)</label>
                        <input type="text" name="dob" class="form-control" placeholder="Enter Date of Birth in YYYY-MM-DD format.">
                    </div>

                    <div class="form-group">
                        <label>Nationality</label>
                        <select name="nationality" class="form-control">
                            <option value="">Select Nationality</option>
                            <option value="BANGLADESH">BANGLADESH</option>
                            <option value="INDIA">INDIA</option>
                            <option value="PAKISTAN">PAKISTAN</option>
                            <option value="NEPAL">NEPAL</option>
                            <option value="SRI LANKA">SRI LANKA</option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Search By</label>
                        <select name="search_by" id="searchBySelect" class="form-control" onchange="toggleSearchField()">
                            <option value="grant" selected>Visa Grant Number</option>
                            <option value="app_id">Application ID</option>
                        </select>
                    </div>

                    <div class="form-group" id="searchFieldContainer">
                        <label id="searchFieldLabel">Visa Grant Number</label>
                        <input type="text" name="keyword" id="searchInput" class="form-control" placeholder="Enter Visa Grant Number.">
                    </div>

                    <div class="form-group">
                        <label>Verification Code</label>
                        <div class="captcha-row">
                            <div class="captcha-box" id="captchaBox">xF2AW3</div>
                            <button type="button" class="btn-refresh" onclick="generateCaptcha()"><i class="fa-solid fa-rotate-right"></i> Refresh</button>
                        </div>
                        <input type="text" name="captcha" id="captchaInput" class="form-control" placeholder="Enter Captcha">
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-submit">Check</button>
                        <button type="reset" class="btn-reset" onclick="generateCaptcha()">Reset</button>
                    </div>

                </form>
            </div>

        </div>
    </main>

    <!-- FOOTER -->
    <footer class="site-footer">
        <div class="footer-inner">
            <span class="footer-links">
                © Government of Montenegro — eVisa Portal 2025 | 
                <a href="#">Privacy Policy</a> | 
                <a href="#">Terms of Service</a> | 
                <a href="#">Contact Us</a>
            </span>
        </div>
    </footer>

    <script>
        function toggleSearchField() {
            const select = document.getElementById('searchBySelect');
            const label = document.getElementById('searchFieldLabel');
            const input = document.getElementById('searchInput');

            if (select.value === 'app_id') {
                label.innerText = 'Application ID';
                input.placeholder = 'Enter Application ID.';
            } else {
                label.innerText = 'Visa Grant Number';
                input.placeholder = 'Enter Visa Grant Number.';
            }
        }

        function generateCaptcha() {
            const chars = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
            let code = '';
            for (let i = 0; i < 6; i++) {
                code += chars.charAt(Math.floor(Math.random() * chars.length));
            }
            document.getElementById('captchaBox').innerText = code;
        }

        generateCaptcha();
    </script>
</body>

</html>
