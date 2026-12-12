
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Game Questions | AESSS</title>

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
            max-width: 1150px;
            margin: auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        h1 {
            color: #647FA5;
            font-size: 27px;
        }

        .subtitle {
            color: #8491A3;
            margin-top: 5px;
        }

        .add-button {
            background: #A7C7E7;
            color: #334155;
            padding: 13px 22px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 600;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 20px;
            box-shadow: 0 8px 25px rgba(0,0,0,0.05);
            overflow-x: auto;
        }

        .success {
            background: #D5EAD8;
            padding: 13px;
            border-radius: 10px;
            margin-bottom: 20px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 850px;
        }

        th, td {
            padding: 16px 12px;
            text-align: left;
            border-bottom: 1px solid #EDF1F5;
        }

        th {
            color: #64748B;
            background: #F8FAFC;
            font-size: 13px;
        }

        td {
            font-size: 14px;
        }

        .question-image {
            width: 65px;
            height: 55px;
            object-fit: contain;
            background: #F8FAFC;
            border-radius: 10px;
        }

        .edit-button {
            display: inline-block;
            background: #C8B6E2;
            color: #334155;
            padding: 8px 16px;
            border-radius: 9px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            border: none;
            cursor: pointer;
        }

        .edit-button:hover {
            background: #B9A3D8;
        }

        .delete-button {
            background: #F9DCC4;
            color: #334155;
            padding: 8px 16px;
            border: none;
            border-radius: 9px;
            font-family: 'Poppins', sans-serif;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            margin-left: 5px;
        }

        .delete-button:hover {
            background: #F3C9A9;
        }

        .empty {
            text-align: center;
            padding: 40px;
            color: #94A3B8;
        }
    </style>
</head>

<body>

<div class="container">

    <div class="header">
        <div>
            <h1>Manage Game Questions</h1>
            <p class="subtitle">View all questions in AESSS Fun Match.</p>
        </div>

        <a href="{{ route('admin.questions.create') }}" class="add-button">
            + Add Question
        </a>
    </div>

    <div class="card">

        @if(session('success'))
            <div class="success">
                {{ session('success') }}
            </div>
        @endif

        <table>
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Question</th>
                    <th>Option One</th>
                    <th>Option Two</th>
                    <th>Correct Answer</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody>
                @forelse($questions as $question)
                    <tr>
                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $question->question_text }}</td>

                        <td>
                            <img
                                src="{{ asset('storage/' . $question->image_one) }}"
                                class="question-image"
                                alt="Option one"
                            >
                            <br>
                            {{ $question->option_one }}
                        </td>

                        <td>
                            <img
                                src="{{ asset('storage/' . $question->image_two) }}"
                                class="question-image"
                                alt="Option two"
                            >
                            <br>
                            {{ $question->option_two }}
                        </td>

                        <td>{{ $question->correct_answer }}</td>

                        <td>
                            <a
                                href="{{ route('admin.questions.edit', $question->id) }}"
                                class="edit-button"
                            >
                                Edit
                            </a>

                            <form
                                action="{{ route('admin.questions.destroy', $question->id) }}"
                                method="POST"
                                style="display: inline;"
                                onsubmit="return confirm('Are you sure you want to delete this question?');"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit" class="delete-button">
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>

                @empty
                    <tr>
                        <td colspan="6" class="empty">
                            No game questions found. Add your first question!
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>

</div>

</body>
</html>
