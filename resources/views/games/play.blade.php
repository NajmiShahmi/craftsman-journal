
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AESSS Fun Match - Play</title>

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
            width: 33.33%;
            background: #B9A5DF;
            border-radius: 20px;
            transition: width .3s;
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

        .game-area {
            flex: 1;
            min-height: 0;
            display: grid;
            grid-template-columns: 0.8fr 1.2fr;
            gap: 18px;
        }

        .character-panel {
            background: linear-gradient(145deg, #FFFFFF, #F5F1FC);
            border-radius: 25px;
            padding: 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .character {
            width: 190px;
            height: 190px;
            object-fit: contain;
            margin-bottom: 12px;
        }

        .speech-bubble {
            background: white;
            border: 2px solid #E9E2F5;
            border-radius: 18px;
            padding: 13px 22px;
            font-size: 16px;
            font-weight: 800;
            text-align: center;
            box-shadow: 0 4px 12px rgba(80,100,130,.05);
            margin-bottom: 15px;
        }

        .listen-button {
            border: none;
            background: #EEE8FA;
            color: #806BAA;
            padding: 12px 22px;
            border-radius: 16px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 700;
            cursor: pointer;
        }

        .listen-button:hover {
            background: #E2D8F3;
        }

        .buddy-caption {
            font-size: 11px;
            color: #A0A9B7;
            margin-top: 12px;
        }

        .sparkle {
            position: absolute;
            color: #9B83C5;
            font-size: 22px;
        }

        .sparkle.left {
            top: 35px;
            left: 35px;
        }

        .sparkle.right {
            top: 75px;
            right: 35px;
        }

        .question-panel {
            background: white;
            border-radius: 25px;
            padding: 25px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            box-shadow: 0 5px 20px rgba(80,100,130,.04);
        }

        .question-heading {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 22px;
        }

        .question-icon {
            width: 52px;
            height: 52px;
            border-radius: 15px;
            background: #E5EFFB;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
        }

        .question-heading h2 {
            font-size: 19px;
            font-weight: 800;
        }

        .question-heading p {
            font-size: 12px;
            color: #929BA9;
            margin-top: 4px;
        }

        .options {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        .option-button {
            min-height: 185px;
            border: 2px solid #EDF0F5;
            background: #FFFFFF;
            border-radius: 22px;
            padding: 15px;
            font-family: inherit;
            cursor: pointer;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 12px;
            transition: .2s;
        }

        .option-button:hover:not(:disabled) {
            border-color: #B9A5DF;
            transform: translateY(-3px);
            box-shadow: 0 6px 15px rgba(137,112,183,.12);
        }

        .option-button:disabled {
            cursor: default;
        }

        .option-button.selected {
            border-color: #A88CCF;
            background: #F8F5FC;
        }

        .option-button.correct {
            border-color: #91C99A;
            background: #F0FAF0;
        }

        .option-button.wrong {
            border-color: #E7A6A6;
            background: #FFF5F5;
        }

        .option-image {
            width: 105px;
            height: 105px;
            border-radius: 22px;
            background: #EDF3FC;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .option-button:nth-child(2) .option-image {
            background: #FFF0E2;
        }

        .option-image img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        .option-label {
            font-size: 15px;
            font-weight: 800;
            color: #334155;
        }

        .hint {
            animation: pulse 1s infinite;
            border-color: #A88CCF;
        }

        @keyframes pulse {
            0%, 100% {
                box-shadow: 0 0 0 0 rgba(168,140,207,.15);
            }

            50% {
                box-shadow: 0 0 0 9px rgba(168,140,207,.22);
            }
        }

        .feedback {
            text-align: center;
            margin-top: 20px;
            min-height: 26px;
            font-size: 14px;
            font-weight: 700;
            color: #8974B1;
        }

        .small-note {
            text-align: center;
            color: #A0A9B7;
            font-size: 10px;
            margin-top: 8px;
        }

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

            .character {
                width: 155px;
                height: 155px;
            }

            .question-panel {
                padding: 16px;
            }

            .question-heading {
                margin-bottom: 12px;
            }

            .option-button {
                min-height: 150px;
            }

            .option-image {
                width: 85px;
                height: 85px;
            }

            .feedback {
                margin-top: 12px;
            }
        }
    </style>
</head>

<body data-storage-base="{{ asset('storage') }}">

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
            <div class="progress-text" id="progressText">
                Question 1 of 3
            </div>

            <div class="progress-track">
                <div class="progress-fill" id="progressFill"></div>
            </div>
        </div>

        <div class="star-box">
            ⭐ <span id="starCount">0</span>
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

    <!-- GAME AREA -->
    <main class="game-area">

        <section class="character-panel">

            <span class="sparkle left">✦</span>
            <span class="sparkle right">♡</span>

            <img
                src="{{ asset('storage/games/character.png') }}"
                alt="Friendly teddy bear"
                class="character"
            >

            <div class="speech-bubble" id="speechText">
                I want a ball!
            </div>

            <button type="button" class="listen-button" id="listenButton">
                🔊 Listen again
            </button>

            <div class="buddy-caption">
                Your friendly game buddy
            </div>

        </section>

        <section class="question-panel">

            <div class="question-heading">

                <div class="question-icon">👂</div>

                <div>
                    <h2>What does your friend want?</h2>
                    <p>Tap the matching picture below.</p>
                </div>

            </div>

            <div class="options">

                <button type="button" class="option-button" id="optionOne">
                    <div class="option-image">
                        <img id="imageOne" src="" alt="First answer">
                    </div>

                    <span class="option-label" id="labelOne">Ball</span>
                </button>

                <button type="button" class="option-button" id="optionTwo">
                    <div class="option-image">
                        <img id="imageTwo" src="" alt="Second answer">
                    </div>

                    <span class="option-label" id="labelTwo">Apple</span>
                </button>

            </div>

            <div class="feedback" id="feedback">
                Listen carefully. You can do it! 💜
            </div>

            <div class="small-note">
                Take your time. A little help is okay!
            </div>

        </section>

    </main>

    <footer class="footer">
        <span>💙 AESSS · Fun Match</span>
        <span>Play, learn, and grow together</span>
    </footer>

</div>

<!-- RESULT FORM -->
<form id="resultForm" method="POST" action="{{ route('game.result') }}" hidden>
    @csrf
    <input type="hidden" name="correct_answers" id="correctAnswers" value="0">
</form>

<!-- GAME QUESTIONS DATA -->
<script type="application/json" id="gameQuestions">
    @json($questions->values())
</script>

<script>
    const questions = JSON.parse(
        document.getElementById('gameQuestions').textContent
    );

    const storageBase = document.body.dataset.storageBase;

    let currentQuestion = 0;
    let correctAnswers = 0;
    let answered = false;
    let hintTimer;
    let nextTimer;

    const speechText = document.getElementById('speechText');
    const feedback = document.getElementById('feedback');

    const optionOne = document.getElementById('optionOne');
    const optionTwo = document.getElementById('optionTwo');

    // IMAGE URL
    function imageUrl(path) {
        if (!path) return '';

        if (path.startsWith('http://') || path.startsWith('https://')) {
            return path;
        }

        path = path.replace(/^\/+/, '');
        path = path.replace(/^storage\//, '');

        return storageBase + '/' + path;
    }

    // TEXT TO SPEECH
    function speak(text) {
        if (!('speechSynthesis' in window)) return;

        window.speechSynthesis.cancel();

        const message = new SpeechSynthesisUtterance(text);
        message.lang = 'en-US';
        message.rate = 0.85;
        message.pitch = 1.1;

        window.speechSynthesis.speak(message);
    }

    // GET CORRECT ANSWER OPTION
    function getCorrectOption(question) {
        const answer = String(question.correct_answer || '')
            .trim()
            .toLowerCase();

        const first = String(question.option_one || '')
            .trim()
            .toLowerCase();

        const second = String(question.option_two || '')
            .trim()
            .toLowerCase();

        if (answer === first && first !== '') {
            return optionOne;
        }

        if (answer === second && second !== '') {
            return optionTwo;
        }

        console.error(
            'Correct answer does not match either option:',
            question
        );

        return null;
    }

    // LOAD QUESTION
    function loadQuestion() {
        if (currentQuestion >= questions.length || currentQuestion >= 3) {
            finishGame();
            return;
        }

        clearTimeout(hintTimer);
        clearTimeout(nextTimer);

        answered = false;

        const question = questions[currentQuestion];

        speechText.textContent = question.question_text;

        document.getElementById('progressText').textContent =
            `Question ${currentQuestion + 1} of 3`;

        document.getElementById('progressFill').style.width =
            `${((currentQuestion + 1) / 3) * 100}%`;

        document.getElementById('starCount').textContent = correctAnswers;

        document.getElementById('imageOne').src =
            imageUrl(question.image_one);

        document.getElementById('imageTwo').src =
            imageUrl(question.image_two);

        document.getElementById('labelOne').textContent =
            question.option_one;

        document.getElementById('labelTwo').textContent =
            question.option_two;

        optionOne.className = 'option-button';
        optionTwo.className = 'option-button';

        optionOne.disabled = false;
        optionTwo.disabled = false;

        feedback.textContent = 'Listen carefully. You can do it! 💜';

        speak(question.question_text);

        // VISUAL HINT AFTER 5 SECONDS
        hintTimer = setTimeout(() => {
            if (!answered) {
                const correctOption = getCorrectOption(question);

                if (correctOption) {
                    correctOption.classList.add('hint');
                }
            }
        }, 5000);

        // AUTO NEXT AFTER 10 SECONDS
        nextTimer = setTimeout(() => {
            if (!answered) {
                answered = true;

                optionOne.disabled = true;
                optionTwo.disabled = true;

                feedback.textContent = 'Let’s try the next one! 💜';

                setTimeout(nextQuestion, 1200);
            }
        }, 10000);
    }

    // SELECT ANSWER
    function selectAnswer(selectedOption) {
        if (answered) return;

        const question = questions[currentQuestion];
        const correctOption = getCorrectOption(question);

        clearTimeout(hintTimer);
        clearTimeout(nextTimer);

        optionOne.classList.remove('hint');
        optionTwo.classList.remove('hint');

        // CHECK INVALID ANSWER
        if (!correctOption) {
            answered = true;

            optionOne.disabled = true;
            optionTwo.disabled = true;

            feedback.textContent = 'Question answer needs to be checked.';

            console.error('Invalid correct_answer in database:', question);

            setTimeout(nextQuestion, 1800);
            return;
        }

        answered = true;

        optionOne.disabled = true;
        optionTwo.disabled = true;

        if (selectedOption === correctOption) {
            correctAnswers++;

            selectedOption.classList.add('correct');

            feedback.textContent = 'Excellent! Great job! ⭐';

            speak('Great job!');
        } else {
            selectedOption.classList.add('wrong');
            correctOption.classList.add('correct');

            feedback.textContent = 'Good try! Let’s keep learning! 💜';

            speak('Good try!');
        }

        document.getElementById('starCount').textContent = correctAnswers;

        setTimeout(nextQuestion, 1800);
    }

    // NEXT QUESTION
    function nextQuestion() {
        clearTimeout(hintTimer);
        clearTimeout(nextTimer);

        currentQuestion++;

        loadQuestion();
    }

    // FINISH GAME
    function finishGame() {
        clearTimeout(hintTimer);
        clearTimeout(nextTimer);

        if ('speechSynthesis' in window) {
            window.speechSynthesis.cancel();
        }

        document.getElementById('correctAnswers').value = correctAnswers;

        document.getElementById('resultForm').submit();
    }

    // ANSWER BUTTONS
    optionOne.addEventListener('click', () => {
        selectAnswer(optionOne);
    });

    optionTwo.addEventListener('click', () => {
        selectAnswer(optionTwo);
    });

    // LISTEN AGAIN
    document.getElementById('listenButton').addEventListener('click', () => {
        speak(speechText.textContent);
    });

    // START GAME
    if (questions.length < 3) {
        feedback.textContent = 'Please add at least 3 game questions.';

        optionOne.disabled = true;
        optionTwo.disabled = true;
        document.getElementById('listenButton').disabled = true;
    } else {
        loadQuestion();
    }
</script>

</body>
</html>
