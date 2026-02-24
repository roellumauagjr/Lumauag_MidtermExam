<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Features</title>
    <style>
        body {
            font-family: "Times New Roman", Times, serif; /* Matches the screenshot's font */
            margin: 20px;
            color: black;
        }
        .top-link {
            color: blue;
            text-decoration: underline;
            display: block;
            margin-bottom: 20px;
            font-size: 16px;
        }
        h1 {
            font-size: 32px;
            margin-bottom: 20px;
        }
        table {
            width: 100%;
            max-width: 800px; /* Keeps the table from stretching too far */
            border-collapse: collapse;
        }
        th, td {
            border: 1px solid black;
            padding: 10px;
            text-align: left;
        }
        th {
            text-align: center;
            font-weight: bold;
        }
        .center-text {
            text-align: center;
            font-weight: bold;
        }
        .footer {
            margin-top: 20px;
            font-size: 14px;
        }
    </style>
</head>
<body>

    <a href="/features" class="top-link">Features</a>

    <h1>Laravel Features</h1>

    <table>
        <thead>
            <tr>
                <th style="width: 50px;">ID</th>
                <th style="width: 150px;">Feature Name</th>
                <th>Description</th>
            </tr>
        </thead>
        <tbody>
            @foreach($features as $feature)
                <tr>
                    <td class="center-text">{{ $feature->id }}</td>
                    <td>{{ $feature->name }}</td>
                    <td>{{ $feature->description }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="footer">
        ©2025 Web Development Technologies - Midterm Exam
    </div>

</body>
</html>
