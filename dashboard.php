<?php
session_start();
include("config.php");

if(!isset($_SESSION['username'])){
    header("Location: login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard — ChatSpace</title>

    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@400;600;700;800&family=DM+Sans:wght@300;400;500&display=swap" rel="stylesheet">

    <style>
        *, *::before, *::after {
            margin: 0; padding: 0;
            box-sizing: border-box;
        }

        :root {
            --accent:  #7c6af7;
            --accent2: #f76a8c;
            --dark:    #0d0d14;
            --card:    #13131f;
            --card2:   #1a1a2e;
            --border:  rgba(255,255,255,0.07);
            --text:    #e8e8f0;
            --muted:   #6b6b80;
        }

        body {
            min-height: 100vh;
            background: var(--dark);
            font-family: 'DM Sans', sans-serif;
            color: var(--text);
            overflow-x: hidden;
        }

        /* ── Background orbs ── */
        body::before, body::after {
            content: "";
            position: fixed;
            border-radius: 50%;
            filter: blur(100px);
            opacity: 0.15;
            pointer-events: none;
            animation: drift 12s ease-in-out infinite alternate;
        }
        body::before {
            width: 500px; height: 500px;
            background: var(--accent);
            top: -200px; left: -100px;
        }
        body::after {
            width: 400px; height: 400px;
            background: var(--accent2);
            bottom: -150px; right: -100px;
            animation-delay: -6s;
        }

        @keyframes drift {
            from { transform: translate(0,0) scale(1); }
            to   { transform: translate(30px,20px) scale(1.06); }
        }

        /* ── Grid texture ── */
        .grid-bg {
            position: fixed; inset: 0;
            background-image:
                linear-gradient(rgba(255,255,255,0.02) 1px, transparent 1px),
                linear-gradient(90deg, rgba(255,255,255,0.02) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
            z-index: 0;
        }

        /* ── Navbar ── */
        .navbar {
            position: sticky; top: 0;
            z-index: 100;
            background: rgba(13,13,20,0.85);
            backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            padding: 0 40px;
            height: 64px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-icon {
            width: 36px; height: 36px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border-radius: 9px;
            display: flex; align-items: center; justify-content: center;
            font-size: 16px;
        }

        .brand-name {
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 18px;
            letter-spacing: -0.5px;
            color: var(--text);
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .user-chip {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--card2);
            border: 1px solid var(--border);
            border-radius: 50px;
            padding: 6px 14px 6px 8px;
            font-size: 13px;
            color: var(--text);
        }

        .avatar {
            width: 28px; height: 28px;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 12px;
            color: white;
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 6px;
            padding: 8px 16px;
            background: rgba(247,106,140,0.1);
            border: 1px solid rgba(247,106,140,0.25);
            border-radius: 8px;
            color: #f76a8c;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: background 0.2s, transform 0.15s;
        }

        .logout-btn:hover {
            background: rgba(247,106,140,0.2);
            transform: translateY(-1px);
        }

        /* ── Main content ── */
        .main {
            position: relative;
            z-index: 1;
            max-width: 900px;
            margin: 0 auto;
            padding: 48px 24px;
        }

        .page-header {
            margin-bottom: 40px;
            animation: fadeUp 0.5s ease both;
        }

        .page-header h1 {
            font-family: 'Syne', sans-serif;
            font-size: 32px;
            font-weight: 800;
            letter-spacing: -1px;
            color: var(--text);
            margin-bottom: 6px;
        }

        .page-header p {
            color: var(--muted);
            font-size: 15px;
        }

        .highlight {
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        /* ── Subject grid ── */
        .subjects-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(260px, 1fr));
            gap: 18px;
        }

        /* Subject card emojis */
        .subject-card {
            position: relative;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 28px 24px;
            text-decoration: none;
            color: var(--text);
            display: flex;
            flex-direction: column;
            gap: 12px;
            overflow: hidden;
            transition: transform 0.25s, border-color 0.25s, box-shadow 0.25s;
            animation: fadeUp 0.5s ease both;
        }

        .subject-card:nth-child(1) { animation-delay: 0.05s; }
        .subject-card:nth-child(2) { animation-delay: 0.10s; }
        .subject-card:nth-child(3) { animation-delay: 0.15s; }
        .subject-card:nth-child(4) { animation-delay: 0.20s; }
        .subject-card:nth-child(5) { animation-delay: 0.25s; }
        .subject-card:nth-child(6) { animation-delay: 0.30s; }

        .subject-card::before {
            content: "";
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 3px;
            background: linear-gradient(90deg, var(--accent), var(--accent2));
            opacity: 0;
            transition: opacity 0.25s;
        }

        .subject-card:hover {
            transform: translateY(-5px);
            border-color: rgba(124,106,247,0.35);
            box-shadow: 0 20px 50px rgba(0,0,0,0.4), 0 0 0 1px rgba(124,106,247,0.1);
        }

        .subject-card:hover::before { opacity: 1; }

        .card-icon {
            width: 44px; height: 44px;
            background: rgba(124,106,247,0.12);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 20px;
        }

        .card-title {
            font-family: 'Syne', sans-serif;
            font-size: 17px;
            font-weight: 700;
            color: var(--text);
            letter-spacing: -0.3px;
        }

        .card-meta {
            font-size: 12px;
            color: var(--muted);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        .card-arrow {
            margin-top: auto;
            font-size: 13px;
            color: var(--accent);
            font-weight: 500;
            opacity: 0;
            transform: translateX(-6px);
            transition: opacity 0.2s, transform 0.2s;
        }

        .subject-card:hover .card-arrow {
            opacity: 1;
            transform: translateX(0);
        }

        /* Empty state */
        .empty {
            grid-column: 1/-1;
            text-align: center;
            padding: 60px 20px;
            color: var(--muted);
        }

        .empty-icon { font-size: 40px; margin-bottom: 12px; }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(20px); }
            to   { opacity: 1; transform: translateY(0);    }
        }

        /* ── Stats bar ── */
        .stats-bar {
            display: flex;
            gap: 16px;
            margin-bottom: 36px;
            animation: fadeUp 0.4s ease both;
        }

        .stat {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 16px 22px;
            flex: 1;
            text-align: center;
        }

        .stat-num {
            font-family: 'Syne', sans-serif;
            font-size: 24px;
            font-weight: 800;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .stat-label {
            font-size: 12px;
            color: var(--muted);
            margin-top: 2px;
        }
    </style>
</head>

<body>
<div class="grid-bg"></div>

<!-- Navbar -->
<nav class="navbar">
    <div class="brand">
        <div class="brand-icon">💬</div>
        <div class="brand-name">ChatSpace</div>
    </div>

    <div class="nav-right">
        <div class="user-chip">
            <div class="avatar"><?php echo strtoupper(substr($_SESSION['username'], 0, 1)); ?></div>
            <?php echo $_SESSION['username']; ?>
        </div>
        <a href="logout.php" class="logout-btn">
            <svg width="14" height="14" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                <polyline points="16 17 21 12 16 7"/>
                <line x1="21" y1="12" x2="9" y2="12"/>
            </svg>
            Logout
        </a>
    </div>
</nav>

<!-- Main -->
<div class="main">

    <div class="page-header">
        <h1>Hey, <span class="highlight"><?php echo $_SESSION['username']; ?></span> 👋</h1>
        <p>Pick a subject room and start chatting with your classmates.</p>
    </div>

    <!-- Stats -->
    <?php
    $total_subjects = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM subjects"));
    $total_messages = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM messages"));
    $total_users    = mysqli_num_rows(mysqli_query($conn, "SELECT * FROM users"));
    ?>
    <div class="stats-bar">
        <div class="stat">
            <div class="stat-num"><?php echo $total_subjects; ?></div>
            <div class="stat-label">Chat Rooms</div>
        </div>
        <div class="stat">
            <div class="stat-num"><?php echo $total_messages; ?></div>
            <div class="stat-label">Messages Sent</div>
        </div>
        <div class="stat">
            <div class="stat-num"><?php echo $total_users; ?></div>
            <div class="stat-label">Members</div>
        </div>
    </div>

    <!-- Subject Cards -->
    <div class="subjects-grid">
        <?php
        $icons = ['📐','🔬','⚗️','🌐','💻','📚','🧠','🎯','📊','🔭'];
        $i = 0;

        $sql    = "SELECT * FROM subjects";
        $result = mysqli_query($conn, $sql);

        if(mysqli_num_rows($result) == 0){
            echo "<div class='empty'>
                    <div class='empty-icon'>💬</div>
                    <p>No chat rooms available yet.</p>
                  </div>";
        }

        while($row = mysqli_fetch_assoc($result)){
            $icon = $icons[$i % count($icons)];
            echo "
            <a href='chat.php?subject_id={$row['id']}' class='subject-card'>
                <div class='card-icon'>{$icon}</div>
                <div class='card-title'>{$row['subject_name']}</div>
                <div class='card-meta'>
                    <svg width='12' height='12' fill='none' viewBox='0 0 24 24' stroke='currentColor' stroke-width='2'>
                        <path d='M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z'/>
                    </svg>
                    Click to enter room
                </div>
                <div class='card-arrow'>Enter room →</div>
            </a>";
            $i++;
        }
        ?>
    </div>

</div>

</body>
</html>