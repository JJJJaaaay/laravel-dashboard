<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard</title>
    <style>
        body { font-family: 'Segoe UI'; margin: 0; background: #ecf0f1; }
        header { background: #2c3e50; color: white; padding: 15px; }
        a.logout { float: right; color: white; text-decoration: none; }
        a.logout:hover { text-decoration: underline; }
        main { padding: 20px; }
        .card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <header>
        <h2>Admin Dashboard 
            <a href="{{ route('admin.logout') }}" class="logout">Logout</a>
        </h2>
    </header>
    <main>
        <h3>Welcome, Admin!</h3>
        <div class="card">
            <p>This is the protected admin area. Only logged-in admins can view this page.</p>
        </div>
    </main>
</body>
</html>
