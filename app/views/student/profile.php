<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Student Information | <?= htmlspecialchars($student['name']); ?></title>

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
            --lava-glow-strong: rgba(221,72,20,0.25);

            --bg: #f5f3fb;
            --card-bg: #ffffff;

            --border: rgba(30,20,60,0.08);
            --border-hot: rgba(221,72,20,0.35);

            --text: #1e1b3a;
            --text-muted: #6b6980;

            --green: #16a34a;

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
            right: -150px;

            border-radius: 50%;

            filter: blur(120px);

            background: radial-gradient(
                circle,
                rgba(221,72,20,0.10) 0%,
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

            max-width: 520px;
            width: 100%;

            box-shadow: 0 20px 40px rgba(30,20,60,0.12);

            position: relative;
            z-index: 1;
        }

        /* Access badge */
        .lock-badge {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;

            background: rgba(22,163,74,0.1);
            border: 1px solid rgba(22,163,74,0.35);

            color: var(--green);

            font-size: 12px;
            font-weight: 600;

            letter-spacing: 1px;
            text-transform: uppercase;

            padding: 6px 16px;

            border-radius: 999px;

            margin-bottom: 20px;

            max-width: 100%;
        }

        /* Heading */
        h1 {
            color: var(--text);

            font-weight: 800;

            font-size: 1.5rem;
            line-height: 1.4;

            letter-spacing: -0.02em;

            margin-bottom: 20px;

            border-bottom: 3px solid var(--lava);

            padding-bottom: 12px;
        }

        /* Table wrapper */
        .table-container {
            width: 100%;
            overflow-x: auto;
            -webkit-overflow-scrolling: touch;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        table td {
            padding: 12px 6px;

            border-bottom: 1px solid var(--border);

            font-size: 14px;

            color: var(--text);

            line-height: 1.6;

            vertical-align: top;

            overflow-wrap: anywhere;
            word-break: break-word;
        }

        table tr:last-child td {
            border-bottom: none;
        }

        table td.label {
            font-weight: 600;

            color: var(--lava);

            width: 40%;

            white-space: nowrap;
        }

        /* Navigation */
        nav {
            margin-top: 26px;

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

        /* Home */
        nav a:first-child {
            background: transparent;

            color: var(--text);

            border: 1px solid var(--border);
        }

        nav a:first-child:hover {
            border-color: var(--border-hot);
            color: var(--lava);
        }

        /* Revoke */
        nav a:last-child {
            background: var(--lava);

            color: #fff;
        }

        nav a:last-child:hover {
            background: var(--lava-dim);

            box-shadow:
                0 0 20px var(--lava-glow-strong);
        }

        /* =========================
           TABLET
        ========================= */
        @media (max-width: 768px) {

            body {
                padding: 16px;
            }

            .card {
                max-width: 600px;

                padding: 34px 28px;
            }

            h1 {
                font-size: 1.35rem;
            }

            table td {
                font-size: 13px;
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

                padding: 26px 18px;

                border-radius: 14px;
            }

            .lock-badge {
                width: 100%;

                font-size: 8px;

                letter-spacing: 0.4px;

                padding: 7px 10px;

                text-align: center;

                line-height: 1.5;
            }

            h1 {
                font-size: 1.1rem;

                line-height: 1.5;

                margin-bottom: 18px;

                padding-bottom: 10px;
            }

            /* Student information table */
            table {
                width: 100%;
                table-layout: fixed;
            }

            table td {
                padding: 10px 4px;

                font-size: 10px;

                line-height: 1.7;

                vertical-align: top;
            }

            table td.label {
                width: 38%;

                font-size: 10px;

                white-space: normal;

                padding-right: 8px;
            }

            table td:not(.label) {
                width: 62%;

                overflow-wrap: anywhere;
                word-break: break-word;
            }

            /* Buttons */
            nav {
                width: 100%;

                flex-direction: column;

                gap: 9px;

                margin-top: 22px;
            }

            nav a {
                width: 100%;

                min-height: 46px;

                padding: 11px 16px;

                font-size: 0.75rem;
            }

            .orb {
                width: 300px;
                height: 300px;

                top: -100px;
                right: -100px;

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
                padding: 22px 14px;
            }

            .lock-badge {
                font-size: 7px;

                padding: 6px 8px;
            }

            h1 {
                font-size: 1rem;
            }

            table td {
                font-size: 9px;

                padding: 8px 3px;
            }

            table td.label {
                font-size: 9px;
            }

            nav a {
                font-size: 0.7rem;

                min-height: 44px;
            }
        }
    </style>
</head>

<body>

    <div class="orb"></div>

    <div class="card">

        <span class="lock-badge">
            🔓 Access Granted by StudentMiddleware
        </span>

        <h1>
            Student Information
        </h1>

        <div class="table-container">

            <table>

                <tr>
                    <td class="label">Student ID</td>
                    <td><?= htmlspecialchars($student['student_id']); ?></td>
                </tr>

                <tr>
                    <td class="label">Name</td>
                    <td><?= htmlspecialchars($student['name']); ?></td>
                </tr>

                <tr>
                    <td class="label">Course</td>
                    <td><?= htmlspecialchars($student['course']); ?></td>
                </tr>

                <tr>
                    <td class="label">Year Level</td>
                    <td><?= htmlspecialchars($student['year']); ?></td>
                </tr>

                <tr>
                    <td class="label">Section</td>
                    <td><?= htmlspecialchars($student['section']); ?></td>
                </tr>

                <tr>
                    <td class="label">Email</td>
                    <td><?= htmlspecialchars($student['email']); ?></td>
                </tr>

                <tr>
                    <td class="label">Address</td>
                    <td><?= htmlspecialchars($student['address']); ?></td>
                </tr>

                <tr>
                    <td class="label">Contact No.</td>
                    <td><?= htmlspecialchars($student['contact_no']); ?></td>
                </tr>

                <tr>
                    <td class="label">Hobbies</td>
                    <td><?= htmlspecialchars($student['hobbies']); ?></td>
                </tr>

                <tr>
                    <td class="label">About</td>
                    <td><?= htmlspecialchars($student['description']); ?></td>
                </tr>

            </table>

        </div>

        <nav>
            <a href="<?= site_url('student'); ?>">
                Home
            </a>

            <a href="<?= site_url('student/logout'); ?>">
                Revoke Access
            </a>
        </nav>

    </div>

</body>
</html>