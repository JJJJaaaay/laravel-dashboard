<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Assessment Registration</title>

    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(to right, #6dd5fa, #2980b9);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .registration-container {
            background: white;
            padding: 40px;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            width: 400px;
        }

        h1 {
            text-align: center;
            color: #2c3e50;
            margin-bottom: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        input, select {
            padding: 10px;
            margin: 8px 0;
            border-radius: 6px;
            border: 1px solid #ccc;
            font-size: 15px;
        }

        input:focus, select:focus {
            outline: none;
            border-color: #2980b9;
            box-shadow: 0 0 5px rgba(41,128,185,0.5);
        }

        label {
            margin-top: 10px;
            color: #333;
            font-weight: 600;
        }

        button {
            background: #2980b9;
            color: white;
            border: none;
            padding: 12px;
            margin-top: 15px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
            transition: background 0.3s ease;
        }

        button:hover {
            background: #1f6694;
        }

        .success {
            color: green;
            text-align: center;
            font-weight: 600;
        }

        .error {
            color: red;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <div class="registration-container">
        <h1>Student Registration</h1>

        {{-- ✅ Success Message --}}
        @if(session('success'))
            <p class="success">{{ session('success') }}</p>
        @endif

        {{-- ✅ Display Validation Errors --}}
        @if ($errors->any())
            <div class="error">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ✅ Form --}}
        <form action="{{ url('/register-student') }}" method="POST">
            @csrf
            <input type="text" name="student_id" placeholder="Student ID" required>
            <input type="password" name="password" placeholder="Password" required>
            <input type="text" name="last_name" placeholder="Last Name" required>
            <input type="text" name="first_name" placeholder="First Name" required>
            <input type="text" name="middle_name" placeholder="Middle Name">
            <input type="email" name="email" placeholder="Email" required>
            <input type="number" name="age" placeholder="Age" required>

            <label for="year_level">Choose a Year Level:</label>
            <select name="year_level" id="year_level" required>
                <option value="">-- Select Year Level --</option>
                <option value="First Year">First Year</option>
                <option value="Second Year">Second Year</option>
                <option value="Third Year">Third Year</option>
                <option value="Fourth Year">Fourth Year</option>
            </select>

            <label for="course">Choose a Course:</label>
            <select name="course" id="course" required>
                <option value="">-- Select Course --</option>
                <option value="BSIT">Bachelor of Science in Information Technology</option>
                <option value="BSCS">Bachelor of Science in Computer Science</option>
                <option value="BSHM">Bachelor of Science in Hospitality Management</option>
                <option value="BSBA">Bachelor of Science in Business Administration</option>
                <option value="BSA">Bachelor of Science in Accountancy</option>
                <option value="BSED">Bachelor of Science in Education</option>
            </select>

            <button type="submit">Register</button>
        </form>
    </div>

</body>
</html>
