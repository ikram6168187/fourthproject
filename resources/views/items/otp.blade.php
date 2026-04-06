<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>OTP Verification</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #4e73df, #1cc88a);
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .otp-container {
            background: #ffffff;
            padding: 30px 35px;
            width: 360px;
            border-radius: 10px;
            box-shadow: 0 15px 30px rgba(0,0,0,0.15);
            text-align: center;
        }

        .otp-container h2 {
            margin-bottom: 10px;
            color: #333;
        }

        .otp-container p {
            font-size: 14px;
            color: #666;
            margin-bottom: 20px;
        }

        .otp-input {
            width: 100%;
            padding: 12px;
            font-size: 18px;
            letter-spacing: 8px;
            text-align: center;
            border: 1px solid #ccc;
            border-radius: 6px;
            margin-bottom: 15px;
            outline: none;
        }

        .otp-input:focus {
            border-color: #4e73df;
        }

        .btn-verify {
            width: 100%;
            padding: 12px;
            background: #4e73df;
            border: none;
            color: #fff;
            font-size: 16px;
            border-radius: 6px;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-verify:hover {
            background: #2e59d9;
        }

        .error {
            color: #e74a3b;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .success {
            color: #1cc88a;
            font-size: 14px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>

<div class="otp-container">
    <h2>OTP Verification</h2>
    <p>Please enter the 4-digit code sent to your email</p>

    {{-- Error Message --}}
    @if($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- Success Message --}}
    @if(session('success'))
        <div class="success">
            {{ session('success') }}
        </div>
    @endif

    <form method="POST" action="{{ route('otp.verify') }}">
        @csrf

        <input type="text"
               name="otp"
               maxlength="4"
               class="otp-input"
               placeholder="____"
               required>

        <button type="submit" class="btn-verify">
            Verify OTP
        </button>
    </form>
</div>

</body>
</html>
