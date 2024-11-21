<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name') }} - Authorization</title>

    <!-- Styles -->
    <link href="{{ asset('/css/app.css') }}" rel="stylesheet">

    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f5f5f5;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .authorization-container {
            width: 100%;
            max-width: 450px;
            background: #fff;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            overflow: hidden;
            text-align: center;
        }

        .header {
            background-color: #4285f4;
            color: white;
            padding: 20px;
            font-size: 18px;
        }

        .content {
            padding: 20px;
        }

        .content p {
            font-size: 14px;
            margin-bottom: 15px;
            color: #555;
        }

        .content .app-logo {
            width: 50px;
            height: 50px;
            margin: 0 auto 10px auto;
            display: block;
        }

        .content h2 {
            font-size: 18px;
            margin: 10px 0;
        }

        .scope-list {
            text-align: left;
            margin-top: 15px;
        }

        .scope-list p {
            font-weight: bold;
            color: #333;
        }

        .scope-list ul {
            padding-left: 20px;
            font-size: 14px;
            color: #555;
        }

        .actions {
            padding: 20px;
            background-color: #f9f9f9;
            border-top: 1px solid #eee;
            display: flex;
            justify-content: space-between;
        }

        .actions form {
            margin: 0;
        }

        .actions .btn {
            width: 48%;
            padding: 10px 15px;
            font-size: 14px;
            border-radius: 4px;
            border: none;
            cursor: pointer;
        }

        .actions .btn-approve {
            background-color: #4285f4;
            color: white;
        }

        .actions .btn-cancel {
            background-color: #e0e0e0;
            color: #333;
        }

        .footer {
            font-size: 12px;
            color: #999;
            padding: 10px;
            background-color: #f9f9f9;
            border-top: 1px solid #eee;
        }
    </style>
</head>
<body>
    <div class="authorization-container">
        <!-- Header -->
        <div class="header">
            <span>{{ config('app.name') }}</span>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- Application Logo -->
            <img src="{{ asset('images/app-logo.png') }}" alt="App Logo" class="app-logo">

            <!-- Application Request Information -->
            <h2>{{ $client->name }} wants to access your account</h2>
            <p>This application is requesting access to your account. Please review the permissions below.</p>

            <!-- Scopes -->
            @if (count($scopes) > 0)
                <div class="scope-list">
                    <p>It will be able to:</p>
                    <ul>
                        @foreach ($scopes as $scope)
                            <li>{{ $scope->description }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>

        <!-- Actions -->
        <div class="actions">
            <!-- Approve Button -->
            <form method="post" action="{{ route('passport.authorizations.approve') }}">
                @csrf
                <input type="hidden" name="state" value="{{ $request->state }}">
                <input type="hidden" name="client_id" value="{{ $client->getKey() }}">
                <input type="hidden" name="auth_token" value="{{ $authToken }}">
                <button type="submit" class="btn btn-approve">Allow</button>
            </form>

            <!-- Deny Button -->
            <form method="post" action="{{ route('passport.authorizations.deny') }}">
                @csrf
                @method('DELETE')
                <input type="hidden" name="state" value="{{ $request->state }}">
                <input type="hidden" name="client_id" value="{{ $client->getKey() }}">
                <input type="hidden" name="auth_token" value="{{ $authToken }}">
                <button class="btn btn-cancel">Deny</button>
            </form>
        </div>

        <!-- Footer -->
        <div class="footer">
            You are signing in to {{ $client->name }} using your {{ config('app.name') }} account.
        </div>
    </div>
</body>
</html>
