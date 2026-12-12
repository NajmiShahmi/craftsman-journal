
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Game Question | AESSS</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 35px 20px;
            background: #F8FAFC;
            font-family: 'Poppins', sans-serif;
            color: #334155;
        }

        .container {
            max-width: 750px;
            margin: auto;
        }

        .card {
            background: white;
            padding: 35px;
            border-radius: 22px;
            box-shadow: 0 8px 25px rgba(51, 65, 85, 0.08);
        }

        h1 {
            margin: 0 0 8px;
            font-size: 27px;
        }

        .subtitle {
            color: #64748B;
            margin-bottom: 28px;
        }

        label {
            display: block;
            font-weight: 600;
            margin: 18px 0 8px;
        }

        input, select {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid #CBD5E1;
            border-radius: 12px;
            font-family: inherit;
            font-size: 14px;
        }

        input:focus, select:focus {
            outline: 2px solid #A7C7E7;
            border-color: #A7C7E7;
        }

        .current-image {
            width: 100px;
            height: 100px;
            object-fit: contain;
            display: block;
            margin: 10px 0;
            border-radius: 12px;
            background: #F8FAFC;
        }

        .hint {
            font-size: 12px;
            color: #64748B;
        }

        .error {
            color: #DC2626;
            font-size: 13px;
            margin-top: 5px;
        }

        .buttons {
            display: flex;
            gap: 12px;
            margin-top: 30px;
        }

        button, .cancel {
            flex: 1;
            padding: 14px;
            border: none;
            border-radius: 12px;
            font-family: inherit;
            font-size: 15px;
            font-weight: 600;
            text-align: center;
            text-decoration: none;
            cursor: pointer;
        }

        button {
            background: #A7C7E7;
            color: #334155;
        }

        .cancel {
            background: #E2E8F0;
            color: #334155;
        }

        button:hover {
            background: #91B9DF;
        }
    </style>
</head>

<body>
<div class="container">
    <div class="card">
        <h1>Edit Game Question</h1>
        <p class="subtitle">Update your AESSS Fun Match question.</p>

        <form action="{{ route('admin.questions.update', $question->id) }}"
              method="POST"
              enctype="multipart/form-data">

            @csrf
            @method('PUT')

            <label>Question</label>
            <input type="text"
                   name="question_text"
                   value="{{ old('question_text', $question->question_text) }}"
                   required>

            <label>Option One</label>
            <input type="text"
                   id="option_one"
                   name="option_one"
                   value="{{ old('option_one', $question->option_one) }}"
                   required>

            <label>Option Two</label>
            <input type="text"
                   id="option_two"
                   name="option_two"
                   value="{{ old('option_two', $question->option_two) }}"
                   required>

            <label>Image One</label>
            <img src="{{ asset('storage/' . $question->image_one) }}"
                 class="current-image"
                 alt="Current option one image">
            <input type="file" name="image_one" accept="image/*">
            <p class="hint">Leave empty to keep the current image.</p>

            <label>Image Two</label>
            <img src="{{ asset('storage/' . $question->image_two) }}"
                 class="current-image"
                 alt="Current option two image">
            <input type="file" name="image_two" accept="image/*">
            <p class="hint">Leave empty to keep the current image.</p>

            <label>Correct Answer</label>
            <select name="correct_answer" id="correct_answer" required>
                <option value="">Select correct answer</option>
            </select>

            @if ($errors->any())
                <div class="error">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="buttons">
                <a href="{{ route('admin.questions.index') }}" class="cancel">
                    Cancel
                </a>

                <button type="submit">Save Changes</button>
            </div>
        </form>

        <input
            type="hidden"
            id="savedCorrectAnswer"
            value="{{ old('correct_answer', $question->correct_answer) }}"
        >
    </div>
</div>

<script>
    const optionOne = document.getElementById('option_one');
    const optionTwo = document.getElementById('option_two');
    const correctAnswer = document.getElementById('correct_answer');

    const savedAnswer = document.getElementById('savedCorrectAnswer').value;

    function updateCorrectAnswers() {
        correctAnswer.innerHTML =
            '<option value="">Select correct answer</option>';

        [optionOne.value.trim(), optionTwo.value.trim()].forEach(function(answer) {
            if (answer !== '') {
                const option = document.createElement('option');
                option.value = answer;
                option.textContent = answer;

                correctAnswer.appendChild(option);
            }
        });

        correctAnswer.value = savedAnswer;
    }

    optionOne.addEventListener('input', updateCorrectAnswers);
    optionTwo.addEventListener('input', updateCorrectAnswers);

    updateCorrectAnswers();
</script>
</body>
</html>
