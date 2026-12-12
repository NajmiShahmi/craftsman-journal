
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AESSS Fun Match</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #F8FAFC;
            color: #334155;
            min-height: 100vh;
            overflow: hidden;
        }

        .page {
            width: 100%;
            height: 100vh;
            padding: 18px 2%;
            display: flex;
            flex-direction: column;
            gap: 14px;
        }

        /* HEADER */

        .header {
            height: 76px;
            flex-shrink: 0;
            background: white;
            border-radius: 22px;
            padding: 10px 22px;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            align-items: center;
            box-shadow: 0 5px 20px rgba(80, 100, 130, 0.06);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            border-radius: 15px;
            background: #EEE8FA;
            display: flex;
            justify-content: center;
            align-items: center;
            font-size: 25px;
        }

        .brand-name {
            font-size: 18px;
            font-weight: 800;
        }

        .brand-subtitle {
            font-size: 11px;
            color: #94A3B8;
        }

        .progress-area {
            width: 100%;
            max-width: 325px;
            justify-self: center;
        }

        .progress-text {
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .progress-track {
            width: 100%;
            height: 8px;
            background: #EDF0F5;
            border-radius: 20px;
        }

        .progress-fill {
            width: 0%;
            height: 100%;
            background: #B9A5DF;
            border-radius: 20px;
        }

        .star-box {
            justify-self: end;
            background: #FFF5D9;
            padding: 12px 20px;
            border-radius: 17px;
            font-size: 18px;
            font-weight: 800;
            color: #A77C24;
        }

        /* BANNER */

        .banner {
            min-height: 150px;
            flex-shrink: 0;
            border-radius: 25px;
            padding: 22px 35px;
            background: linear-gradient(110deg, #EAE3FA, #E5F1FC);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .banner-small {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            color: #8979AF;
            margin-bottom: 9px;
        }

        .banner h1 {
            font-size: clamp(27px, 3vw, 36px);
            font-weight: 800;
            line-height: 1.3;
        }

        .banner h1 span {
            color: #8970B7;
        }

        .banner p {
            font-size: 13px;
            color: #7B8799;
            margin-top: 8px;
        }

        .banner-decorations {
            display: flex;
            align-items: center;
            gap: 30px;
            padding-right: 20px;
            font-size: 43px;
        }

        /* MAIN CONTENT */

        .main-card {
            flex: 1;
            min-height: 0;
            background: white;
            border-radius: 27px;
            padding: 25px 35px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            box-shadow: 0 5px 22px rgba(80, 100, 130, 0.05);
        }

        .welcome-title {
            font-size: clamp(27px, 3vw, 34px);
            font-weight: 800;
            text-align: center;
            margin-bottom: 12px;
            color: #334155;
        }

        .description {
            font-size: 13px;
            color: #8994A5;
            text-align: center;
            margin-bottom: 25px;
        }

        /* INSTRUCTION CARDS */

        .instructions {
            width: 100%;
            max-width: 790px;
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 14px;
        }

        .instruction-item {
            background: #FAFBFD;
            border: 1px solid #EDF0F5;
            border-radius: 18px;
            padding: 17px 10px;
            min-height: 140px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        .instruction-icon {
            width: 54px;
            height: 54px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 27px;
            margin-bottom: 9px;
        }

        .listen {
            background: #EEE8FA;
        }

        .look {
            background: #E5EFFB;
        }

        .tap {
            background: #FFF0E2;
        }

        .stars {
            background: #EAF5E8;
        }

        .instruction-item h3 {
            font-size: 13px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .instruction-item p {
            font-size: 10px;
            line-height: 1.6;
            color: #929BA9;
        }

        .question-note {
            font-size: 12px;
            font-weight: 600;
            color: #8974B1;
            margin-top: 20px;
            margin-bottom: 22px;
            text-align: center;
        }

        /* BIG PLAY BUTTON */

        .play-button {
            width: 340px;
            height: 95px;
            border: none;
            border-radius: 25px;
            background: linear-gradient(135deg, #75A9F0, #679BE5);
            color: white;
            font-family: 'Poppins', sans-serif;
            font-size: 27px;
            font-weight: 800;
            text-decoration: none;
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 16px;
            box-shadow: 0 9px 20px rgba(103, 155, 229, 0.30);
            transition: all 0.25s ease;
            animation: gentle-bounce 2.5s infinite;
        }

        .play-button:hover {
            background: linear-gradient(135deg, #679BE5, #5489D8);
            transform: scale(1.04);
            box-shadow: 0 12px 25px rgba(103, 155, 229, 0.38);
        }

        .play-button:active {
            transform: scale(0.96);
        }

        .play-icon {
            font-size: 32px;
        }

        @keyframes gentle-bounce {
            0%, 100% {
                transform: translateY(0);
            }
            50% {
                transform: translateY(-4px);
            }
        }

        .error-message {
            color: #B45353;
            font-size: 12px;
            margin-bottom: 8px;
        }

        /* FOOTER */

        .footer {
            height: 20px;
            flex-shrink: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 10px;
            color: #9AA4B2;
            padding: 0 10px;
        }

        /* DESKTOP SCREEN ADJUSTMENT */

        @media (max-height: 760px) {
            .page {
                padding-top: 10px;
                padding-bottom: 10px;
                gap: 9px;
            }

            .header {
                height: 65px;
            }

            .banner {
                min-height: 125px;
                padding: 15px 30px;
            }

            .main-card {
                padding: 15px 25px;
            }

            .description {
                margin-bottom: 15px;
            }

            .instruction-item {
                min-height: 115px;
                padding: 12px 8px;
            }

            .instruction-icon {
                width: 45px;
                height: 45px;
                font-size: 23px;
            }

            .question-note {
                margin-top: 12px;
                margin-bottom: 12px;
            }

            .play-button {
                width: 310px;
                height: 80px;
                font-size: 24px;
            }
        }

        @media (max-width: 900px) {
            body {
                overflow: auto;
            }

            .page {
                height: auto;
                min-height: 100vh;
            }

            .header {
                grid-template-columns: 1fr 1fr;
            }

            .progress-area {
                display: none;
            }

            .banner-decorations {
                font-size: 28px;
                gap: 10px;
            }

            .instructions {
                grid-template-columns: repeat(2, 1fr);
            }

            .main-card {
                padding: 30px 15px;
            }
        }
    </style>
</head>

<body>

<div class="page">

    <!-- HEADER -->
    <header class="header">

        <div class="brand">
            <div class="brand-icon">🧩</div>

            <div>
                <div class="brand-name">AESSS</div>
                <div class="brand-subtitle">Fun Match</div>
            </div>
        </div>

        <div class="progress-area">
            <div class="progress-text">Ready to play!</div>

            <div class="progress-track">
                <div class="progress-fill"></div>
            </div>
        </div>

        <div class="star-box">⭐ 0</div>

    </header>

    <!-- BANNER -->
    <section class="banner">

        <div>
            <div class="banner-small">
                LISTEN · LOOK · MATCH
            </div>

            <h1>
                Let's play <span>Fun Match!</span>
            </h1>

            <p>
                A friendly little game to practice listening and matching.
            </p>
        </div>

        <div class="banner-decorations">
            <span>🧸</span>
            <span>💜</span>
            <span>🧩</span>
        </div>

    </section>

    <!-- MAIN INSTRUCTION CONTENT -->
    <main class="main-card">

        <h2 class="welcome-title">
            Welcome to AESSS Fun Match
        </h2>

        <p class="description">
            Let's listen, look, and find the right picture with our friendly game buddy!
        </p>

        <!-- FOUR INSTRUCTION CARDS -->
        <div class="instructions">

            <div class="instruction-item">
                <div class="instruction-icon listen">👂</div>
                <h3>1. Listen</h3>
                <p>Your friend will say what they want.</p>
            </div>

            <div class="instruction-item">
                <div class="instruction-icon look">🖼️</div>
                <h3>2. Look</h3>
                <p>Look at the two picture choices.</p>
            </div>

            <div class="instruction-item">
                <div class="instruction-icon tap">👆</div>
                <h3>3. Tap</h3>
                <p>Tap the picture that matches.</p>
            </div>

            <div class="instruction-item">
                <div class="instruction-icon stars">⭐</div>
                <h3>4. Earn stars</h3>
                <p>Get one star for each correct answer.</p>
            </div>

        </div>

        <div class="question-note">
            There are 3 questions. Take your time and have fun! 💙
        </div>

        @if(session('error'))
            <div class="error-message">
                {{ session('error') }}
            </div>
        @endif

        <!-- BIG PLAY BUTTON -->
        <a href="{{ route('game.play') }}" class="play-button">
            <span class="play-icon">▶</span>
            <span>PLAY GAME!</span>
        </a>

    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <span>💙 AESSS · Fun Match</span>
        <span>Play, learn, and grow together</span>
    </footer>

</div>

</body>
</html>
