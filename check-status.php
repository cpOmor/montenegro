<?php
require_once __DIR__ . '/api/config.php';
require_once __DIR__ . '/api/common.php';

$base = montenegro_verify_base_path();
$homePath = $base . '/index.php';
$checkPath = $base . '/check-status.php';

$keyword     = trim((string) ($_GET['keyword'] ?? $_GET['visa_grant_number'] ?? $_GET['app_id'] ?? $_GET['grant'] ?? ''));
$passport    = trim((string) ($_GET['passport'] ?? $_GET['passport_number'] ?? ''));
$dob         = trim((string) ($_GET['dob'] ?? ''));
$nationality = trim((string) ($_GET['nationality'] ?? ''));
$id          = (int) ($_GET['id'] ?? 0);

$record = null;
$error = '';

if ($id > 0) {
    $record = montenegro_verify_find_by_id($id);
}

if ($record === null && ($keyword !== '' || $passport !== '')) {
    $record = montenegro_verify_search($keyword, $passport, $dob, $nationality);
}

if ($record === null && $id <= 0 && $keyword === '' && $passport === '') {
    $record = montenegro_verify_find_latest();
}

if ($record === null) {
    $error = 'No valid Montenegro E-Visa record found matching your query. Please verify your Travel Document Number, Visa Grant Number, or Application ID and try again.';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visa Application Status Result — Government of Montenegro</title>
    <link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --montenegro-blue-gradient: linear-gradient(135deg, #1e5ba8 0%, #2563eb 50%, #1d4ed8 100%);
            --navy-header: #08172c;
            --navy-active-underline: #38bdf8;
            --text-dark: #0f172a;
            --text-muted: #475569;
            --bg-light: #ebf1f7;
            --border-color: #cbd5e1;
            --status-green: #10b981;
            --status-red: #ef4444;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Open Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--bg-light);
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

        /* MAIN CONTAINER */
        .main-container {
            max-width: 1100px;
            margin: 30px auto 60px;
            padding: 0 24px;
            flex: 1;
            width: 100%;
        }

        /* SEARCH CARD BAR */
        .search-card {
            background: #ffffff;
            padding: 24px 30px;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
            margin-bottom: 30px;
            border: 1px solid #cbd5e1;
        }

        .search-title {
            font-size: 16px;
            font-weight: 800;
            color: #0b2545;
            margin-bottom: 14px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .search-form {
            display: flex;
            gap: 12px;
        }

        .search-input {
            flex: 1;
            padding: 11px 16px;
            border: 1px solid #cbd5e1;
            border-radius: 6px;
            font-size: 14px;
            outline: none;
            background: #f8fafc;
        }

        .btn-search {
            background-color: #0b2545;
            color: #ffffff;
            border: none;
            padding: 0 26px;
            border-radius: 6px;
            font-weight: 700;
            font-size: 14px;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        /* DETAILS RESULT CARD */
        .result-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid #cbd5e1;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.05);
            overflow: hidden;
        }

        .result-header {
            background: linear-gradient(135deg, #0b2545 0%, #1e3a8a 100%);
            color: #ffffff;
            padding: 25px 35px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .result-header-left h2 {
            font-size: 20px;
            font-weight: 800;
            margin-bottom: 4px;
        }

        .result-header-left p {
            font-size: 13.5px;
            color: #93c5fd;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: rgba(16, 185, 129, 0.15);
            border: 1.5px solid var(--status-green);
            color: #10b981;
            padding: 8px 20px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 800;
            text-transform: uppercase;
        }

        .status-badge.expired {
            background: rgba(239, 68, 68, 0.15);
            border-color: var(--status-red);
            color: var(--status-red);
        }

        .result-body {
            padding: 35px;
        }

        /* APPLICANT TOP PROFILE ROW */
        .profile-row {
            display: flex;
            gap: 30px;
            align-items: center;
            padding-bottom: 30px;
            border-bottom: 1px solid #e2e8f0;
            margin-bottom: 30px;
        }

        .profile-img-box {
            width: 125px;
            height: 155px;
            border-radius: 8px;
            border: 2px solid #cbd5e1;
            object-fit: cover;
            background: #f1f5f9;
            flex-shrink: 0;
        }

        .profile-main-info h3 {
            font-size: 24px;
            font-weight: 900;
            color: #0b2545;
            margin-bottom: 8px;
        }

        .profile-meta-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-top: 10px;
        }

        .meta-tag {
            background: #f1f5f9;
            padding: 6px 14px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 700;
            color: #334155;
            border: 1px solid #e2e8f0;
        }

        /* SECTION HEADLINE */
        .section-headline {
            font-size: 16px;
            font-weight: 800;
            color: #0b2545;
            margin-bottom: 18px;
            padding-bottom: 8px;
            border-bottom: 2px solid #e2e8f0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        /* DATA GRID BOXES */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 35px;
        }

        .info-box {
            background: #f8fafc;
            padding: 16px 20px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
        }

        .info-label {
            font-size: 11.5px;
            font-weight: 700;
            text-transform: uppercase;
            color: #64748b;
            letter-spacing: 0.5px;
            margin-bottom: 4px;
        }

        .info-value {
            font-size: 15.5px;
            font-weight: 800;
            color: #0b2545;
        }

        /* QR CODE & FOOTER CARD ROW */
        .result-footer-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            background: #f8fafc;
            padding: 20px 25px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            margin-top: 10px;
        }

        .qr-box-wrap {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .qr-code-img {
            width: 90px;
            height: 90px;
            border: 1px solid #cbd5e1;
            padding: 3px;
            background: #fff;
            border-radius: 6px;
        }

        /* ERROR CARD */
        .error-card {
            background: #ffffff;
            border-radius: 8px;
            padding: 45px 30px;
            text-align: center;
            border: 1px solid #fee2e2;
            box-shadow: 0 4px 15px rgba(239, 68, 68, 0.05);
        }

        .error-icon {
            width: 60px;
            height: 60px;
            background: #fee2e2;
            color: #ef4444;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin: 0 auto 18px;
        }

        .error-card h3 {
            font-size: 20px;
            font-weight: 800;
            color: #991b1b;
            margin-bottom: 10px;
        }

        .error-card p {
            font-size: 14px;
            color: #64748b;
            max-width: 600px;
            margin: 0 auto 25px;
        }

        /* FOOTER */
        .site-footer {
            background-color: var(--navy-header);
            color: #cbd5e1;
            padding: 18px 0;
            font-size: 13px;
            text-align: center;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: 50px;
        }

        .footer-inner {
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 24px;
        }

        .footer-links a {
            color: #f59e0b;
            font-weight: 600;
        }

        @media (max-width: 850px) {
            .info-grid {
                grid-template-columns: 1fr;
            }

            .profile-row {
                flex-direction: column;
                text-align: center;
            }

            .search-form {
                flex-direction: column;
            }

            .btn-search {
                justify-content: center;
                padding: 12px;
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
                <li><a href="<?php echo htmlspecialchars($homePath); ?>">Home</a></li>
                <li><a href="<?php echo htmlspecialchars($homePath); ?>" class="active">Visa Status Check</a></li>
                <li><a href="#">FAQ</a></li>
                <li><a href="#">Contact Us</a></li>
            </ul>

            <ul class="nav-right-menu">
                <li><a href="#">Employer Login</a></li>
                <li><a href="#">Job Seeker</a></li>
            </ul>
        </div>
    </nav>

    <!-- MAIN CONTAINER -->
    <main class="main-container">

        <!-- SEARCH FORM BAR -->
        <div class="search-card">
            <div class="search-title">
                <i class="fa-solid fa-magnifying-glass-location" style="color: #2563eb;"></i>
                Search by Travel Document Number, Visa Grant Number or Application ID
            </div>
            <form action="<?php echo htmlspecialchars($checkPath); ?>" method="get" class="search-form">
                <input type="text" name="keyword" value="<?php echo htmlspecialchars($keyword ?: $passport); ?>" class="search-input" placeholder="Enter Travel Document Number, Visa Grant Number or Application ID...">
                <button type="submit" class="btn-search"><i class="fa-solid fa-search"></i> Check Visa Status</button>
            </form>
        </div>

        <?php if ($record !== null): ?>
            <?php
            $surname           = montenegro_h($record['surname'] ?? 'ALAM');
            $givenNames        = montenegro_h($record['given_names'] ?? 'MOHAMMAD RASHED');
            $fullName          = montenegro_h($record['full_name'] ?? 'MOHAMMAD RASHED ALAM');
            $sex               = montenegro_h($record['sex'] ?? 'MALE');
            $dateOfBirth       = montenegro_h($record['date_of_birth'] ?? '25 JUL 1995');
            $nationality       = montenegro_h($record['nationality'] ?? 'BANGLADESH');
            $passportNumber    = montenegro_h($record['passport_number'] ?? 'A22095686');
            $applicationId     = montenegro_h($record['application_id'] ?? '196544596708316599');
            $applicationDate   = montenegro_h($record['application_date'] ?? '24 JUNE 2026');
            $toVisitTerritory  = montenegro_h($record['to_visit_territory'] ?? 'MONTENEGRO');
            $employerName      = montenegro_h($record['employer_name'] ?? 'KARUCKI KRS SEOSKO DOMACINSTVO');
            $category          = montenegro_h($record['category'] ?? 'TOURISM(C)');
            $visaGrantNumber   = montenegro_h($record['visa_grant_number'] ?? '32749840');
            $visaGrantDate     = montenegro_h($record['visa_grant_date'] ?? '29 JUNE 2026');
            $visaValidity      = montenegro_h($record['visa_validity'] ?? '27 SEPTEMBER 2026');
            $status            = montenegro_h($record['status'] ?? 'Active');
            $photo             = montenegro_h($record['applicant_image'] ?? '');

            $visaCategoryType  = montenegro_h($record['visa_category_type'] ?? $category ?? 'ENTRY PERMIT (C/D)');

            $photoUrl = '';
            if ($photo !== '') {
                if (str_starts_with($photo, 'http://') || str_starts_with($photo, 'https://')) {
                    $photoUrl = $photo;
                } else {
                    $photoUrl = 'https://visaguro.com/api/uploads/applicants/' . $photo;
                }
            }

            $isExpired = strtolower($status) === 'expired' || strtolower($status) === 'cancelled';
            $domain = rtrim(montenegro_verify_env('MONTENEGRO_DOMAIN', 'https://montenegro.evisa.legalentry.me'), '/');
            $verifyUrl = $domain . '/check-status.php?passport=' . urlencode($passportNumber ?: $visaGrantNumber);
            $qrCodeUrl = 'https://api.qrserver.com/v1/create-qr-code/?size=150x150&margin=0&data=' . rawurlencode($verifyUrl);
            ?>

            <!-- VERIFIED DETAILS RESULT CARD -->
            <div class="result-card">
                <div class="result-header">
                    <div class="result-header-left">
                        <h2>Government of Montenegro — Verified E-Visa Record</h2>
                        <p>Ministarstvo vanjskih poslova Crne Gore / Ministry of Foreign Affairs of Montenegro</p>
                    </div>
                    <div class="status-badge <?php echo $isExpired ? 'expired' : ''; ?>">
                        <i class="fa-solid <?php echo $isExpired ? 'fa-triangle-exclamation' : 'fa-circle-check'; ?>"></i>
                        <?php echo strtoupper($status === 'Active' ? 'GRANTED' : $status); ?>
                    </div>
                </div>

                <div class="result-body">

                    <!-- APPLICANT PROFILE TOP ROW -->
                    <div class="profile-row">
                        <?php if ($photoUrl): ?>
                            <img src="<?php echo htmlspecialchars($photoUrl); ?>" class="profile-img-box" alt="Applicant Photo">
                        <?php else: ?>
                            <div class="profile-img-box" style="display:flex;align-items:center;justify-content:center;color:#64748b;font-size:12px;font-weight:700;">No Photo</div>
                        <?php endif; ?>

                        <div class="profile-main-info">
                            <h3><?php echo strtoupper($fullName); ?></h3>
                            <div style="font-size: 14.5px; color: #475569; font-weight: 600;">
                                Passport No: <strong style="color: #0b2545;"><?php echo $passportNumber; ?></strong> | Nationality: <strong><?php echo strtoupper($nationality); ?></strong>
                            </div>
                            <div class="profile-meta-tags">
                                <span class="meta-tag"><i class="fa-solid fa-passport" style="color: #2563eb;"></i> Travel Doc: <?php echo $passportNumber; ?></span>
                                <span class="meta-tag"><i class="fa-solid fa-file-invoice" style="color: #2563eb;"></i> Grant No: <?php echo $visaGrantNumber; ?></span>
                                <span class="meta-tag"><i class="fa-solid fa-id-card" style="color: #2563eb;"></i> App ID: <?php echo $applicationId; ?></span>
                            </div>
                        </div>
                    </div>

                    <!-- PERSONAL DETAILS SECTION -->
                    <div class="section-headline">
                        <i class="fa-solid fa-user-check" style="color: #2563eb;"></i>
                        Applicant Personal Details
                    </div>

                    <div class="info-grid">
                        <div class="info-box">
                            <div class="info-label">Surname (Prezime)</div>
                            <div class="info-value"><?php echo strtoupper($surname); ?></div>
                        </div>

                        <div class="info-box">
                            <div class="info-label">Given Name(s) (Ime)</div>
                            <div class="info-value"><?php echo strtoupper($givenNames); ?></div>
                        </div>

                        <div class="info-box">
                            <div class="info-label">Date of Birth (Datum rođenja)</div>
                            <div class="info-value"><?php echo $dateOfBirth; ?></div>
                        </div>

                        <div class="info-box">
                            <div class="info-label">Sex (Pol)</div>
                            <div class="info-value"><?php echo strtoupper($sex); ?></div>
                        </div>

                        <div class="info-box">
                            <div class="info-label">Nationality (Državljanstvo)</div>
                            <div class="info-value"><?php echo strtoupper($nationality); ?></div>
                        </div>

                        <div class="info-box">
                            <div class="info-label">Travel Document Number</div>
                            <div class="info-value" style="color: #2563eb;"><?php echo $passportNumber; ?></div>
                        </div>
                    </div>

                    <!-- APPLICATION & VISA AUTHORIZATION DETAILS -->
                    <div class="section-headline">
                        <i class="fa-solid fa-briefcase" style="color: #2563eb;"></i>
                        Application & E-Visa Grant Authorization Details
                    </div>

                    <div class="info-grid">
                        <div class="info-box">
                            <div class="info-label">Application ID</div>
                            <div class="info-value"><?php echo $applicationId; ?></div>
                        </div>

                        <div class="info-box">
                            <div class="info-label">Date of Application</div>
                            <div class="info-value"><?php echo $applicationDate; ?></div>
                        </div>

                        <div class="info-box">
                            <div class="info-label">To Visit the Territory</div>
                            <div class="info-value"><?php echo strtoupper($toVisitTerritory); ?></div>
                        </div>

                        <div class="info-box">
                            <div class="info-label">E-Visa Category & Type</div>
                            <div class="info-value" style="color: #2563eb;"><?php echo $visaCategoryType; ?></div>
                        </div>

                        <div class="info-box">
                            <div class="info-label">E-Visa Grant Number</div>
                            <div class="info-value" style="color: #2563eb;"><?php echo $visaGrantNumber; ?></div>
                        </div>

                        <div class="info-box">
                            <div class="info-label">E-Visa Grant Date</div>
                            <div class="info-value"><?php echo $visaGrantDate; ?></div>
                        </div>

                        <div class="info-box">
                            <div class="info-label">Employer (Poslodavac)</div>
                            <div class="info-value"><?php echo strtoupper($employerName); ?></div>
                        </div>

                        <div class="info-box">
                            <div class="info-label">Category / Occupation</div>
                            <div class="info-value"><?php echo strtoupper($category); ?></div>
                        </div>

                        <div class="info-box">
                            <div class="info-label">E-Visa Validity Period</div>
                            <div class="info-value" style="color: #10b981;"><?php echo $visaValidity; ?></div>
                        </div>
                    </div>

                    <!-- VERIFICATION QR CODE ROW -->
                    <div class="result-footer-row">
                        <div class="qr-box-wrap">
                            <img src="<?php echo $qrCodeUrl; ?>" class="qr-code-img" alt="QR Code">
                            <div>
                                <div style="font-size: 14px; font-weight: 800; color: #0b2545;">Verified via Government of Montenegro eVisa Portal</div>
                                <div style="font-size: 12.5px; color: #64748b;">Record ID: #<?php echo (int)$record['id']; ?> | Status: GRANTED</div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        <?php else: ?>

            <!-- ERROR CARD -->
            <div class="error-card">
                <div class="error-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <h3>Visa Verification Record Not Found</h3>
                <p><?php echo htmlspecialchars($error); ?></p>
                <a href="<?php echo htmlspecialchars($homePath); ?>" class="btn-search" style="display: inline-block; padding: 12px 28px; text-decoration: none;">Return to Status Check</a>
            </div>

        <?php endif; ?>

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

</body>

</html>
