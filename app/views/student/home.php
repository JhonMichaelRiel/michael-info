<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Home | <?= htmlspecialchars($student['name']); ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@400;500;700;800&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --lava: #dd4814;
            --lava-dim: #b83a10;
            --lava-glow: rgba(221,72,20,0.15);
            --lava-glow-strong: rgba(221,72,20,0.25);
            --bg: #f5f3fb;
            --card-bg: #ffffff;
            --border: rgba(30,20,60,0.08);
            --border-hot: rgba(221,72,20,0.35);
            --text: #1e1b3a;
            --text-muted: #6b6980;
            --text-dim: #b4b0c8;
            --sans: 'Unbounded', 'Segoe UI', Arial, sans-serif;
        }

        body {
            font-family: var(--sans);
            background: var(--bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* subtle grid + glow, matches Welcome page */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image:
                linear-gradient(var(--border) 1px, transparent 1px),
                linear-gradient(90deg, var(--border) 1px, transparent 1px);
            background-size: 60px 60px;
            pointer-events: none;
            z-index: 0;
            mask-image: radial-gradient(ellipse 80% 60% at 50% 0%, black 30%, transparent 100%);
        }

        .orb {
            position: fixed;
            width: 500px; height: 500px;
            top: -180px; left: -120px;
            border-radius: 50%;
            filter: blur(120px);
            background: radial-gradient(circle, rgba(221,72,20,0.12) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

        .card {
            background: var(--card-bg);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 40px;
            max-width: 460px;
            width: 100%;
            box-shadow: 0 20px 40px rgba(30,20,60,0.12);
            text-align: center;
            position: relative;
            z-index: 1;
        }

        .badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(221,72,20,0.1);
            border: 1px solid var(--border-hot);
            color: #f97316;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 5px 16px;
            border-radius: 999px;
            margin-bottom: 20px;
        }

        .badge::before {
            content: '';
            width: 6px; height: 6px;
            background: var(--lava);
            border-radius: 50%;
            box-shadow: 0 0 8px var(--lava);
        }

        h1 {
            color: var(--text);
            font-weight: 800;
            font-size: 1.6rem;
            letter-spacing: -0.02em;
            margin-bottom: 10px;
        }

        p.sub {
            color: var(--text-muted);
            font-size: 0.9rem;
            line-height: 1.6;
            margin-bottom: 26px;
        }

        nav {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }

        nav a {
            display: inline-block;
            padding: 10px 22px;
            text-decoration: none;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            transition: all 0.2s;
        }

        nav a:first-child {
            background: var(--lava);
            color: #fff;
        }

        nav a:first-child:hover {
            background: var(--lava-dim);
            box-shadow: 0 0 20px var(--lava-glow-strong);
        }

        nav a:last-child {
            background: transparent;
            color: var(--text);
            border: 1px solid var(--border);
        }

        nav a:last-child:hover {
            border-color: var(--border-hot);
            color: var(--lava);
        }

        .note {
            margin-top: 22px;
            font-size: 12px;
            color: var(--text-dim);
            line-height: 1.6;
        }

        .note strong { color: var(--text-muted); }

        .note a {
            color: var(--lava);
            font-weight: 600;
            text-decoration: none;
        }

        .note a:hover { text-decoration: underline; }

        @media (max-width: 480px) {
            .card { padding: 30px 24px; }
            nav { flex-direction: column; }
            nav a { width: 100%; }
        }
    </style>
</head>
<body>

<div class="orb"></div>

<div class="card">
    <span class="badge">● Student Information Page</span>
    <h1>Welcome, <?= htmlspecialchars($student['name']); ?>!</h1>
    <p class="sub">This is the home page of the LavaLust Student Information System.</p>

    <nav>
        <a href="<?= site_url('student'); ?>">Home</a>
        <a href="<?= site_url('student/profile'); ?>">Student Profile</a>
    </nav>

    <p class="note">
        The Student Profile page is protected by <strong>StudentMiddleware</strong>.
        If you haven't unlocked access yet, click
        <a href="<?= site_url('student/access'); ?>">here to grant access</a>
        before opening the profile page.
    </p>
</div>

</body>
</html>