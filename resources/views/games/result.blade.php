
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AESSS Fun Match - Result</title>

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
            overflow: hidden;
        }

        .page {
            height: 100vh;
            padding: 15px 2%;
            display: flex;
            flex-direction: column;
            gap: 13px;
        }

        /* HEADER */

        .header {
            height: 75px;
            flex-shrink: 0;
            background: white;
            border-radius: 22px;
            padding: 10px 22px;
            display: grid;
            grid-template-columns: 1fr 1fr 1fr;
            align-items: center;
            box-shadow: 0 5px 20px rgba(80,100,130,.06);
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .brand-icon {
            width: 48px;
            height: 48px;
            background: #EEE8FA;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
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
            max-width: 340px;
            justify-self: center;
        }

        .progress-text {
            font-size: 11px;
            font-weight: 700;
            margin-bottom: 7px;
        }

        .progress-track {
            height: 8px;
            width: 100%;
            background: #EDF0F5;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-fill {
            height: 100%;
            width: 100%;
            background: #B9A5DF;
            border-radius: 20px;
        }

        .star-box {
            justify-self: end;
            background: #FFF5D9;
            color: #A77C24;
            padding: 12px 20px;
            border-radius: 17px;
            font-size: 18px;
            font-weight: 800;
        }

        /* BANNER */

        .banner {
            min-height: 135px;
            flex-shrink: 0;
            border-radius: 25px;
            padding: 20px 35px;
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
            margin-bottom: 8px;
        }

        .banner h1 {
            font-size: clamp(26px, 3vw, 35px);
            font-weight: 800;
        }

        .banner h1 span {
            color: #8970B7;
        }

        .banner p {
            font-size: 13px;
            color: #7B8799;
            margin-top: 7px;
        }

        .banner-decorations {
            display: flex;
            align-items: center;
            gap: 30px;
            padding-right: 20px;
            font-size: 43px;
        }

        /* RESULT CARD */

        .result-card {
            flex: 1;
            min-height: 0;
            background: white;
            border-radius: 25px;
            padding: 25px 4%;
            display: grid;
            grid-template-columns: 1fr 1.2fr 1fr;
            align-items: center;
            gap: 25px;
            box-shadow: 0 5px 20px rgba(80,100,130,.04);
        }

        /* LEFT INFORMATION */

        .result-info {
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: flex-start;
            gap: 17px;
            padding-left: 15px;
        }

        .info-label {
            font-size: 12px;
            font-weight: 800;
            letter-spacing: 1.5px;
            color: #8979AF;
        }

        .info-title {
            font-size: 25px;
            font-weight: 800;
        }

        .info-description {
            font-size: 14px;
            line-height: 1.8;
            color: #929BA9;
            max-width: 280px;
        }

        .score-box {
            background: #F5F1FC;
            border-radius: 20px;
            padding: 18px 22px;
            width: 100%;
            max-width: 270px;
        }

        .score-number {
            font-size: 30px;
            font-weight: 800;
            color: #8970B7;
        }

        .score-caption {
            font-size: 12px;
            color: #81769B;
            font-weight: 600;
        }

        /* CENTER CELEBRATION */

        .result-center {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            text-align: center;
        }

        .celebration {
            font-size: 34px;
            letter-spacing: 7px;
            margin-bottom: 12px;
        }

        .character {
            width: 145px;
            height: 145px;
            object-fit: contain;
            margin-bottom: 10px;
        }

        .result-label {
            font-size: 10px;
            font-weight: 800;
            letter-spacing: 2px;
            color: #8979AF;
            margin-bottom: 8px;
        }

        .result-title {
            font-size: clamp(27px, 3vw, 36px);
            font-weight: 800;
            color: #334155;
        }

        .stars {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin: 20px 0 12px;
        }

        .star {
            font-size: 46px;
            color: #E5E7EB;
        }

        .star.earned {
            color: #F2B83F;
            animation: pop .5s ease;
        }

        @keyframes pop {
            0% { transform: scale(.5); }
            70% { transform: scale(1.2); }
            100% { transform: scale(1); }
        }

        .earned-text {
            font-size: 14px;
            font-weight: 700;
            color: #7B8799;
        }

        /* RIGHT BUTTONS */

        .result-actions {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 20px;
            padding-right: 10px;
        }

        .action-title {
            font-size: 17px;
            font-weight: 800;
            color: #8979AF;
            margin-bottom: 5px;
        }

        .button {
            width: 100%;
            max-width: 260px;
            min-height: 75px;
            padding: 18px 20px;
            border-radius: 22px;
            font-family: inherit;
            font-size: 19px;
            font-weight: 800;
            text-decoration: none;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: .2s;
        }

        .button:hover {
            transform: translateY(-4px);
        }

        .try-button {
            background: #6D9FE8;
            color: white;
            box-shadow: 0 8px 18px rgba(109,159,232,.25);
        }

        .try-button:hover {
            background: #568BD9;
        }

        .exit-button {
            background: #EEE8FA;
            color: #705D99;
            box-shadow: 0 8px 18px rgba(150,130,190,.12);
        }

        .exit-button:hover {
            background: #E2D8F3;
        }

        .button-icon {
            font-size: 25px;
        }

        /* FOOTER */

        .footer {
            height: 20px;
            flex-shrink: 0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 0 10px;
            font-size: 10px;
            color: #9AA4B2;
        }

        /* SMALL DESKTOP */

        @media (max-height: 760px) {
            .page {
                padding-top: 9px;
                padding-bottom: 9px;
                gap: 9px;
            }

            .header {
                height: 63px;
            }

            .banner {
                min-height: 110px;
            }

            .result-card {
                padding: 15px 3%;
                gap: 15px;
            }

            .character {
                width: 110px;
                height: 110px;
            }

            .celebration {
                margin-bottom: 5px;
                font-size: 28px;
            }

            .stars {
                margin: 12px 0;
            }

            .star {
                font-size: 36px;
            }

            .button {
                min-height: 62px;
                font-size: 16px;
            }

            .result-actions {
                gap: 13px;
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
            <div class="progress-text">Question 3 of 3</div>
            <div class="progress-track">
                <div class="progress-fill"></div>
            </div>
        </div>

        <div class="star-box">
            ⭐ {{ $result->total_stars }}
        </div>

    </header>

    <!-- BANNER -->
    <section class="banner">

        <div>
            <div class="banner-small">LISTEN · LOOK · MATCH</div>
            <h1>Let's play <span>Fun Match!</span></h1>
            <p>A friendly little game to practice listening and matching.</p>
        </div>

        <div class="banner-decorations">
            <span>🧸</span>
            <span>💜</span>
            <span>🧩</span>
        </div>

    </section>

    <!-- RESULT CARD -->
    <main class="result-card">

        <!-- LEFT: RESULT INFORMATION -->
        <section class="result-info">

            <div class="info-label">YOUR GAME RESULT</div>

            <h2 class="info-title">Well Done! 🎈</h2>

            <p class="info-description">
                @if($result->correct_answers == 3)
                    You matched every picture. Amazing listening!
                @elseif($result->correct_answers == 2)
                    Great effort! You matched most of the pictures!
                @elseif($result->correct_answers == 1)
                    You are learning! Keep practising and have fun!
                @else
                    Every try helps you learn. Let's play again!
                @endif
            </p>

            <div class="score-box">
                <div class="score-number">
                    {{ $result->correct_answers }} / 3
                </div>
                <div class="score-caption">
                    Correct Answers
                </div>
            </div>

        </section>

        <!-- CENTER: EMOJI, CHARACTER AND STARS -->
        <section class="result-center">

            <div class="celebration">
                🎉 ✨ 💜 ⭐ 🎉
            </div>

            <img
                src="{{ asset('storage/games/character.png') }}"
                alt="Friendly teddy bear"
                class="character"
            >

            <div class="result-label">
                YOU FINISHED FUN MATCH!
            </div>

            <h1 class="result-title">
                {{ $result->result_message }}
            </h1>

            <div class="stars">

                @for($i = 1; $i <= 3; $i++)
                    <span class="star {{ $i <= $result->total_stars ? 'earned' : '' }}">
                        ★
                    </span>
                @endfor

            </div>

            <div class="earned-text">
                You earned {{ $result->total_stars }} out of 3 stars!
            </div>

        </section>

        <!-- RIGHT: BIG BUTTONS -->
        <section class="result-actions">

            <div class="action-title">
                What would you like to do?
            </div>

            <a href="{{ route('game.play') }}" class="button try-button">
                <span class="button-icon">🔄</span>
                <span>Try Again</span>
            </a>

            <a href="{{ route('game.instruction') }}" class="button exit-button">
                <span class="button-icon">🏠</span>
                <span>Exit Game</span>
            </a>

        </section>

    </main>

    <!-- FOOTER -->
    <footer class="footer">
        <span>💙 AESSS · Fun Match</span>
        <span>Play, learn, and grow together</span>
    </footer>

</div>

</body>
</html>
