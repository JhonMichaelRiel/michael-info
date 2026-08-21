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
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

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
            --text-dim: #8f8ba3;
            --sans: 'Unbounded', 'Segoe UI', Arial, sans-serif;
        }

        html {
            width: 100%;
            min-height: 100%;
        }

        body {
            font-family: var(--sans);
            background: var(--bg);
            min-height: 100vh;
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            position: relative;
            overflow-x: hidden;
        }

        /* Background grid */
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

            mask-image: radial-gradient(
                ellipse 80% 60% at 50% 0%,
                black 30%,
                transparent 100%
            );
        }

        /* Orange glow */
        .orb {
            position: fixed;
            width: 500px;
            height: 500px;
            top: -180px;
            left: -120px;
            border-radius: 50%;
            filter: blur(120px);
            background: radial-gradient(
                circle,
                rgba(221,72,20,0.12) 0%,
                transparent 70%
            );
            pointer-events: none;
            z-index: 0;
        }

        /* Main card */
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

        /* Badge */
        .badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;

            background: rgba(221,72,20,0.1);
            border: 1px solid var(--border-hot);
            color: #f97316;

            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;

            padding: 6px 16px;
            border-radius: 999px;
            margin-bottom: 20px;
        }

        .badge::before {
            content: '';
            width: 6px;
            height: 6px;
            flex-shrink: 0;
            background: var(--lava);
            border-radius: 50%;
            box-shadow: 0 0 8px var(--lava);
        }

        /* Heading */
        h1 {
            color: var(--text);
            font-weight: 800;
            font-size: 1.6rem;
            line-height: 1.35;
            letter-spacing: -0.02em;
            margin-bottom: 10px;
            overflow-wrap: anywhere;
        }

        /* Description */
        p.sub {
            color: var(--text-muted);
            font-size: 0.9rem;
            line-height: 1.7;
            margin-bottom: 26px;
        }

        /* Navigation */
        nav {
            display: flex;
            gap: 10px;
            justify-content: center;
            flex-wrap: wrap;
        }

        nav a {
            display: inline-flex;
            align-items: center;
            justify-content: center;

            min-height: 44px;
            padding: 10px 22px;

            text-decoration: none;
            border-radius: 8px;

            font-size: 0.85rem;
            font-weight: 600;

            transition: all 0.2s ease;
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

        /* Note */
        .note {
            margin-top: 22px;
            font-size: 12px;
            color: var(--text-dim);
            line-height: 1.7;
        }

        .note strong {
            color: var(--text-muted);
        }

        .note a {
            color: var(--lava);
            font-weight: 600;
            text-decoration: none;
        }

        .note a:hover {
            text-decoration: underline;
        }

        /* =========================
           TABLET
        ========================= */
        @media (max-width: 768px) {
            body {
                padding: 16px;
            }

            .card {
                max-width: 520px;
                padding: 35px 28px;
            }

            h1 {
                font-size: 1.4rem;
            }

            p.sub {
                font-size: 0.85rem;
            }
        }

        /* =========================
           MOBILE
        ========================= */
        @media (max-width: 480px) {
            body {
                min-height: 100svh;
                padding: 14px;
                align-items: center;
            }

            .card {
                width: 100%;
                max-width: 100%;
                padding: 28px 20px;
                border-radius: 14px;
            }

            .badge {
                font-size: 9px;
                letter-spacing: 0.5px;
                padding: 6px 12px;
                margin-bottom: 17px;
                max-width: 100%;
            }

            h1 {
                font-size: 1.15rem;
                line-height: 1.5;
                margin-bottom: 10px;
            }

            p.sub {
                font-size: 0.78rem;
                line-height: 1.7;
                margin-bottom: 22px;
            }

            nav {
                width: 100%;
                flex-direction: column;
                gap: 9px;
            }

            nav a {
                width: 100%;
                min-height: 46px;
                padding: 11px 16px;
                font-size: 0.78rem;
            }

            .note {
                margin-top: 20px;
                font-size: 10px;
                line-height: 1.8;
            }

            .orb {
                width: 300px;
                height: 300px;
                top: -100px;
                left: -100px;
                filter: blur(90px);
            }
        }

        /* =========================
           VERY SMALL PHONES
        ========================= */
        @media (max-width: 360px) {
            body {
                padding: 10px;
            }

            .card {
                padding: 24px 16px;
            }

            .badge {
                font-size: 8px;
                padding: 5px 10px;
            }

            h1 {
                font-size: 1rem;
            }

            p.sub {
                font-size: 0.72rem;
            }

            nav a {
                font-size: 0.72rem;
                min-height: 44px;
            }

            .note {
                font-size: 9px;
            }
        }
    </style>
</head>

<body>

    <div class="orb"></div>

    <div class="card">

        <span class="badge">
            Student Information Page
        </span>

        <h1>
            Welcome, <?= htmlspecialchars($student['name']); ?>!
        </h1>

        <p class="sub">
            This is the home page of the LavaLust Student Information System.
        </p>

        <nav>
            <a href="<?= site_url('student'); ?>">
                Home
            </a>

            <a href="<?= site_url('student/profile'); ?>">
                Student Profile
            </a>
        </nav>

        <p class="note">
            The Student Profile page is protected by
            <strong>StudentMiddleware</strong>.

            If you haven't unlocked access yet, click
            <a href="<?= site_url('student/access'); ?>">
                here to grant access
            </a>
            before opening the profile page.
        </p>

    </div>

</body>
</html>