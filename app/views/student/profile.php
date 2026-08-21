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
        * { box-sizing: border-box; margin: 0; padding: 0; }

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
            top: -180px; right: -150px;
            border-radius: 50%;
            filter: blur(120px);
            background: radial-gradient(circle, rgba(221,72,20,0.10) 0%, transparent 70%);
            pointer-events: none;
            z-index: 0;
        }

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

        .lock-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background: rgba(22,163,74,0.1);
            border: 1px solid rgba(22,163,74,0.35);
            color: var(--green);
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 1px;
            text-transform: uppercase;
            padding: 5px 16px;
            border-radius: 999px;
            margin-bottom: 20px;
        }

        h1 {
            color: var(--text);
            font-weight: 800;
            font-size: 1.5rem;
            letter-spacing: -0.02em;
            margin-bottom: 20px;
            border-bottom: 3px solid var(--lava);
            padding-bottom: 12px;
        }

        table { width: 100%; border-collapse: collapse; }

        table td {
            padding: 12px 6px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
            color: var(--text);
        }

        table tr:last-child td { border-bottom: none; }

        table td.label {
            font-weight: 600;
            color: var(--lava);
            width: 40%;
        }

        nav { margin-top: 26px; text-align: center; display: flex; gap: 10px; justify-content: center; flex-wrap: wrap; }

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
            background: transparent;
            color: var(--text);
            border: 1px solid var(--border);
        }

        nav a:first-child:hover {
            border-color: var(--border-hot);
            color: var(--lava);
        }

        nav a:last-child {
            background: var(--lava);
            color: #fff;
        }

        nav a:last-child:hover {
            background: var(--lava-dim);
            box-shadow: 0 0 20px var(--lava-glow-strong);
        }

        @media (max-width: 480px) {
            .card { padding: 30px 24px; }
            table td { font-size: 13px; }
            nav { flex-direction: column; }
            nav a { width: 100%; text-align: center; }
        }
    </style>
</head>
<body>

<div class="orb"></div>

<div class="card">
    <span class="lock-badge">🔓 Access Granted by StudentMiddleware</span>
    <h1>Student Information</h1>
    <table>
        <tr><td class="label">Student ID</td><td><?= htmlspecialchars($student['student_id']); ?></td></tr>
        <tr><td class="label">Name</td><td><?= htmlspecialchars($student['name']); ?></td></tr>
        <tr><td class="label">Course</td><td><?= htmlspecialchars($student['course']); ?></td></tr>
        <tr><td class="label">Year Level</td><td><?= htmlspecialchars($student['year']); ?></td></tr>
        <tr><td class="label">Section</td><td><?= htmlspecialchars($student['section']); ?></td></tr>
        <tr><td class="label">Email</td><td><?= htmlspecialchars($student['email']); ?></td></tr>
        <tr><td class="label">Address</td><td><?= htmlspecialchars($student['address']); ?></td></tr>
        <tr><td class="label">Contact No.</td><td><?= htmlspecialchars($student['contact_no']); ?></td></tr>
        <tr><td class="label">Hobbies</td><td><?= htmlspecialchars($student['hobbies']); ?></td></tr>
        <tr><td class="label">About</td><td><?= htmlspecialchars($student['description']); ?></td></tr>
    </table>

    <nav>
        <a href="<?= site_url('student'); ?>">Home</a>
        <a href="<?= site_url('student/logout'); ?>">Revoke Access</a>
    </nav>
</div>

</body>
</html>