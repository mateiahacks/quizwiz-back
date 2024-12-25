<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html>
<head>
    <style>
    	@import url('https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap');
        * {
              font-family: "Raleway", serif;
              font-optical-sizing: auto;
              font-style: normal;
          }
        body {
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
            display: flex;
            align-items: center;
        }
        .email-container {
        	margin: 20px auto;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 450px;
        }
        .header {
        	font-size: 20px;
            line-height: 30px;
            font-weight: 700;
            margin-top: 30px;
        }
        .content {
            padding: 20px;
            text-align: left;
            line-height: 25px;
            font-weight: 500;
        }
        .button {
            display: inline-block;
            background-color: #4B69FD;
            color: white;
            text-decoration: none;
            padding: 10px 20px;
            width: 140px;
            font-weight: 700;
            border-radius: 10px;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <img src="{{ Illuminate\Support\Facades\Storage::url('logo.png') }}" alt="logo">
        <div class="header">
            <h1>Verify your email</h1>
            <h1>address to get started</h1>
        </div>
        <div class="content">
            <p>Hi {{ $user->name }},</p>
            <p>You're almost there! To complete your sign up, please verify your email address.</p>
        </div>
        <a href="{{ $url }}" class="button">Verify now</a>
    </div>
</body>
</html>
