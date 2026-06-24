<!DOCTYPE html>
<html>
<head>

    <meta charset="utf-8">

    <title>Certificate</title>

    <style>

        body{
            font-family: DejaVu Sans, sans-serif;
            text-align:center;
            border:15px solid #4f46e5;
            padding:60px;
        }

        .title{
            font-size:42px;
            font-weight:bold;
            color:#4f46e5;
        }

        .name{
            font-size:36px;
            font-weight:bold;
            margin:30px 0;
        }

        .course{
            font-size:28px;
            color:#2563eb;
            margin:20px 0;
        }

        .footer{
            margin-top:60px;
        }

    </style>

</head>

<body>

    <div class="title">
        CERTIFICATE OF COMPLETION
    </div>

    <p>
        This certificate is proudly awarded to
    </p>

    <div class="name">

        {{ $certificate->user->name }}

    </div>

    <p>
        For successfully completing
    </p>

    <div class="course">

        {{ $certificate->topic->title }}

    </div>

    <div class="footer">

        Certificate No:
        {{ $certificate->certificate_number }}

        <br><br>

        Date:
        {{ $certificate->issued_at->format('d M Y') }}

    </div>

</body>

</html>