<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<body width="100%" style="
font-family: Arial, 'Helvetica Neue', Helvetica, sans-serif;
margin: 0; 
padding: 0; 
background-color: #fff;">
    <div style="max-width: 700px; margin: 0 auto; padding:0.5rem 1rem;">

        <table cellspacing="0" cellpadding="0" border="0" width="100%">
            <tr>
                <td valign="top" style="padding:0.5em 0 0.5rem 0">
                    <table border="0" cellpadding="0" cellspacing="0" width="100%">
                        <tr>
                            <td style="padding:10px 0 15px 0">
                                <a href="{{ config('app.url') }}" target="_blank"><img src="https://res.cloudinary.com/web900/image/upload/v1748986439/supalytic_b83mvh.png" width="120"></a>
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
            <tr>
                <td>
                    <table border="0" cellpadding="0" cellspacing="0" width="100%">
                        <tr>
                            <td style="font-size:1rem;">
                                {!! $content !!}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>


        </table>

    </div>

</body>

</html>