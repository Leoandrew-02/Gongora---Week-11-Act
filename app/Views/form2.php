<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Result</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            padding: 20px;
            background: #f4f5f7;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .container {
            background-color: white;
            padding: 35px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1); /* softer */
            width: 100%;
            max-width: 500px;
        }

        h1 {
            color: #dd4814;
            text-align: center;
            margin-bottom: 25px;
            font-size: 26px;
        }

        .result {
            margin-top: 15px;
            padding: 20px;
            background-color: #f8f9fa;
            border-radius: 8px;
            border-left: 4px solid #dd4814;
        }

        .result p {
            margin: 8px 0;
            font-size: 16px;
            color: #333;
        }

        .result strong {
            color: #444;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            color: white;
            text-decoration: none;
            font-weight: 600;
            background: #dd4814;
            padding: 10px 25px;
            border-radius: 6px;
        }

        .back-link:hover {
            background: #c63d10; 
        }

        .center {
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Result</h1>
        
        <div class="result">
            <p><strong>Submitted Data:</strong></p>
            <p><?= esc($user_input) ?></p>
        </div>
        
        <div class="center">
            <a href="/form" class="back-link">← Back to Form</a>
        </div>
    </div>
</body>
</html>