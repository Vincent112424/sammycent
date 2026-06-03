<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Student Information Management</title>
    <style>
        :root {
            --bg: #f6f5f2;
            --card: #ffffff;
            --text: #1f2937;
            --muted: #6b7280;
            --accent: #0f766e;
            --accent-2: #f59e0b;
            --danger: #b91c1c;
            --border: #e5e7eb;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: "Georgia", "Times New Roman", serif;
            color: var(--text);
            background: radial-gradient(circle at top left, #fef3c7 0%, transparent 45%),
                        radial-gradient(circle at top right, #ccfbf1 0%, transparent 45%),
                        var(--bg);
        }
        .container {
            max-width: 980px;
            margin: 48px auto;
            padding: 0 16px 48px;
        }
        .header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            margin-bottom: 24px;
        }
        .title {
            font-size: 32px;
            letter-spacing: 0.5px;
            margin: 0;
        }
        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            box-shadow: 0 12px 30px rgba(15, 118, 110, 0.08);
        }
        .btn {
            display: inline-block;
            padding: 10px 16px;
            border-radius: 999px;
            text-decoration: none;
            border: 1px solid var(--accent);
            color: var(--accent);
            font-weight: 600;
        }
        .btn-primary {
            background: var(--accent);
            color: #ffffff;
        }
        .btn-danger {
            border-color: var(--danger);
            color: var(--danger);
            background: transparent;
        }
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 16px;
        }
        label {
            display: block;
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 6px;
        }
        input {
            width: 100%;
            padding: 10px 12px;
            border-radius: 12px;
            border: 1px solid var(--border);
            font-size: 15px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        th, td {
            text-align: left;
            padding: 12px 10px;
            border-bottom: 1px solid var(--border);
        }
        th {
            font-size: 13px;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }
        .notice {
            background: #ecfeff;
            border: 1px solid #99f6e4;
            color: #0f766e;
            padding: 10px 12px;
            border-radius: 12px;
            margin-bottom: 16px;
        }
        .error {
            color: var(--danger);
            font-size: 13px;
            margin-top: 6px;
        }
        .actions {
            display: flex;
            gap: 8px;
            align-items: center;
        }
        @media (max-width: 640px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
            }
            .actions {
                flex-wrap: wrap;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1 class="title">Student Information Management</h1>
            <a class="btn btn-primary" href="{{ route('students.create') }}">Add Student</a>
        </div>

        @if (session('status'))
            <div class="notice">{{ session('status') }}</div>
        @endif

        @yield('content')
    </div>
</body>
</html>
