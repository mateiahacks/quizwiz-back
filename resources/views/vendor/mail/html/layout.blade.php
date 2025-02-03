<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Verify Your Email</title>
</head>
<body style="margin: 0; padding: 0; background-color: #f9f9f9; font-family: Arial, sans-serif;">

    <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="100%">
        <tr>
            <td align="center" style="padding: 20px;">
                
                <table role="presentation" border="0" cellpadding="0" cellspacing="0" width="450" style="background-color: #ffffff; text-align: center; padding: 20px;">
                    
                    <!-- Logo -->
                    <tr>
                        <td align="center">
                            <img src="{{ Illuminate\Support\Facades\Storage::url('logo.png') }}" alt="logo" width="100" style="display: block;">
                        </td>
                    </tr>

                    <!-- Header -->
                    <tr>
                        <td style="padding: 20px 0; font-size: 20px; font-weight: 700; line-height: 30px; color: #333333;">
                            Verify your email <br> address to get started
                        </td>
                    </tr>

                    <!-- Content -->
                    <tr>
                        <td style="padding: 20px; text-align: left; font-size: 16px; line-height: 25px; font-weight: 500; color: #555555;">
                            <p>Hi {{ $user->name }},</p>
                            <p>You're almost there! To complete your sign-up, please verify your email address.</p>
                        </td>
                    </tr>

                    <!-- Button -->
                    <tr>
                        <td align="center" style="padding: 20px;">
                            <a href="{{ $url }}" style="display: inline-block; background-color: #4B69FD; color: white; text-decoration: none; padding: 12px 40px; font-weight: 700; font-size: 16px; border-radius: 10px;">
                                Verify now
                            </a>
                        </td>
                    </tr>

                </table>
                
            </td>
        </tr>
    </table>

</body>
</html>
