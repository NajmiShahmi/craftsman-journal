
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Game Question | AESSS</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #F8FAFC;
            color: #334155;
            padding: 35px;
        }

        .container {
            max-width: 850px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 35px;
            border-radius: 22px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.06);
        }

        h1 {
            color: #647FA5;
            font-size: 27px;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #8491A3;
            margin-bottom: 28px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-weight: 600;
            margin-bottom: 8px;
        }

        input, select {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #DCE4ED;
            border-radius: 12px;
            font-family: inherit;
            font-size: 14px;
            background: white;
        }

        input:focus, select:focus {
            outline: 2px solid #A7C7E7;
            border-color: #A7C7E7;
        }

        .hint {
            font-size: 12px;
            color: #94A3B8;
            margin-top: 6px;
        }

        .error {
            color: #DC6262;
            font-size: 13px;
            margin-top: 5px;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 28px;
        }

        button, .back-button {
            padding: 14px 25px;
            border: none;
            border-radius: 12px;
            font-family: inherit;
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            text-decoration: none;
        }

        button {
            background: #A7C7E7;
            color: #334155;
        }

        .back-button {
            background: #F1F5F9;
            color: #475569;
        }

        button:hover {
            background: #91B7DD;
        }

        .back-button:hover {
            background: #E2E8F0;
        }
    </style>
</head>

<body>

<div class="container">
    <div class="card">

        <h1>➕ Add Game Question</h1>
        <p class="subtitle">Create a new question for AESSS Fun Match.</p>

        <form action="{{ route('admin.questions.store') }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label>Question / Spoken Instruction</label>

                <input
                    type="text"
                    name="question_text"
                    value="{{ old('question_text') }}"
                    placeholder="Example: I want a ball!"
                    required
                >

                @error('question_text')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Option One</label>

                <input
                    type="text"
                    name="option_one"
                    id="option_one"
                    value="{{ old('option_one') }}"
                    placeholder="Example: Ball"
                    required
                >

                @error('option_one')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Option Two</label>

                <input
                    type="text"
                    name="option_two"
                    id="option_two"
                    value="{{ old('option_two') }}"
                    placeholder="Example: Apple"
                    required
                >

                @error('option_two')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Option One Image</label>

                <input
                    type="file"
                    name="image_one"
                    accept="image/*"
                    required
                >

                @error('image_one')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Option Two Image</label>

                <input
                    type="file"
                    name="image_two"
                    accept="image/*"
                    required
                >

                @error('image_two')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label>Correct Answer</label>

                <select name="correct_answer" id="correct_answer" required>
                    <option value="">Select correct answer</option>
                </select>

                <p class="hint">
                    Select the correct answer based on Option One or Option Two.
                </p>

                @error('correct_answer')
                    <p class="error">{{ $message }}</p>
                @enderror
            </div>

            <div class="buttons">
                <button type="submit">Save Question</button>

                <a href="{{ route('admin.questions.index') }}"
                   class="back-button">
                    Cancel
                </a>
            </div>

        </form>
    </div>
</div>

<script>
    const optionOne = document.getElementById('option_one');
    const optionTwo = document.getElementById('option_two');
    const correctAnswer = document.getElementById('correct_answer');

    function updateCorrectAnswers() {
        const previousValue = correctAnswer.value;

        correctAnswer.innerHTML =
            '<option value="">Select correct answer</option>';

        const options = [
            optionOne.value.trim(),
            optionTwo.value.trim()
        ];

        options.forEach(function(answer) {
            if (answer !== '') {
                const option = document.createElement('option');

                option.value = answer;
                option.textContent = answer;

                correctAnswer.appendChild(option);
            }
        });

        if (options.includes(previousValue)) {
            correctAnswer.value = previousValue;
        }
    }

    optionOne.addEventListener('input', updateCorrectAnswers);
    optionTwo.addEventListener('input', updateCorrectAnswers);

    updateCorrectAnswers();
</script>

</body>
</html>
