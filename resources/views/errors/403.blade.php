
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>403 - Access Forbidden | Pocket Office</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, Helvetica, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: linear-gradient(135deg, #f5f7ff, #eef3ff);
            padding: 20px;
            color: #172554;
        }

        .error-container {
            width: 100%;
            max-width: 650px;
            text-align: center;
            background: #ffffff;
            padding: 55px 35px;
            border-radius: 22px;
            box-shadow: 0 15px 50px rgba(30, 64, 175, 0.08);
        }

        .logo {
            width: 210px;
            max-width: 80%;
            height: auto;
            margin-bottom: 45px;
        }

        .error-icon {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: #fff1f2;
            color: #e11d48;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 25px;
            font-size: 52px;
            font-weight: 700;
        }

        .error-code {
            font-size: 75px;
            font-weight: 800;
            color: #e11d48;
            margin-bottom: 10px;
        }

        h1 {
            font-size: 29px;
            margin-bottom: 15px;
            color: #172554;
        }

        .description {
            font-size: 16px;
            line-height: 1.7;
            color: #64748b;
            max-width: 430px;
            margin: 0 auto 30px;
        }

        .button {
            display: inline-block;
            padding: 14px 30px;
            background: linear-gradient(135deg, #2563eb, #6d45db);
            color: white;
            text-decoration: none;
            border-radius: 9px;
            font-size: 15px;
            font-weight: 600;
            transition: opacity .2s;
        }

        .button:hover {
            opacity: .88;
        }

        .footer {
            margin-top: 40px;
            color: #94a3b8;
            font-size: 13px;
        }

        @media(max-width: 480px) {
            .error-container {
                padding: 40px 20px;
            }

            h1 {
                font-size: 23px;
            }
        }
    </style>
</head>

<body>

    <main class="error-container">

        <img
            src="https://customerlogin.pocket-office.ai/images/pocketoffice-logo.png"
            alt="Pocket Office Logo"
            class="logo"
        >

        <div class="error-icon">!</div>

        <div class="error-code">403</div>

        <h1>Access Forbidden</h1>

        <p class="description">
            Sorry! You don't have permission to access this page.
            This area may be restricted or require additional
            authorization. Please contact your administrator
            if you believe this is a mistake.
        </p>

        <a href="https://pocket-office.ai/" class="button">
            Back to Homepage
        </a>

        <div class="footer">
            © {{ date('Y') }} Pocket Office. All rights reserved.
        </div>

    </main>

</body>
</html>
