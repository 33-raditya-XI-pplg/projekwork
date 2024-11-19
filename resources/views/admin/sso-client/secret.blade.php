<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SSO Client Secret Information</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
            background-color: #f4f4f9;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            background-color: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1 {
            color: #333;
        }
        p {
            margin: 0 0 10px;
        }
        .token {
            background-color: #e6e6e6;
            padding: 10px;
            border-radius: 5px;
            font-family: monospace;
            word-wrap: break-word;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>SSO Client Secret Information</h1>
        <p>Hello,</p>
        <p>Please find your SSO Client Secret token below:</p>
        <div class="token">
            Client Name: {{ $data['client']->name }}
        </div>
        <div class="token">
            Client ID: {{ $data['client']->id }}
        </div>
        <div class="token">
            Client Secret: {{ $data['secret'] }}
        </div>
        <p>Thank you!</p>
    </div>
</body>
</html>

