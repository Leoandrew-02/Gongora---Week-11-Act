<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form</title>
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
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 500px;
        }

        h1 {
            color: #dd4814;
            text-align: center;
            margin-bottom: 25px;
            font-size: 26px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 6px;
            font-weight: 600;
            color: #444;
        }

        input[type="text"] {
            width: 94%;
            padding: 11px 14px;
            border: 1.5px solid #ddd;
            border-radius: 6px;
            font-size: 15px;
        }

        input[type="text"]:focus {
            outline: none;
            border-color: #dd4814;
        }

        button {
            background: #dd4814;
            color: white;
            padding: 11px 25px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 15px;
            font-weight: 600;
            display: block;
            margin: 10px auto 0;
        }

        button:hover {
            background: #c63d10;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Form</h1>

        <form method="post">
            <?= csrf_field() ?>
            
            <div class="form-group">
                <label for="username">Enter your name:</label>
                <input type="text" id="username" name="username" placeholder="Enter name">
            </div>
            
            <button type="submit">Submit</button>
        </form>
    </div>
</body>
</html>