<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Thank You | GTIA</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">

    <!-- Bootstrap CDN -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background: linear-gradient(135deg, #1b4d89, #142850);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            color: #fff;
        }

        .thank-container {
            text-align: center;
            background: rgba(255, 255, 255, 0.1);
            padding: 50px;
            border-radius: 15px;
            backdrop-filter: blur(10px);
            box-shadow: 0px 0px 18px rgba(0,0,0,0.4);
            animation: fadeIn 1s ease-in-out;
        }

        .thank-icon {
            font-size: 85px;
           
            animation: bounce 1.5s infinite;
        }

        @keyframes bounce {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .btn-back {
            background: #ffce00;
            color: #000;
            font-weight: 600;
            border-radius: 50px;
            padding: 12px 30px;
            transition: 0.3s;
        }

        .btn-back:hover {
            background: #fff;
            color: #000;
            transform: scale(1.05);
        }
    </style>
</head>

<body>
    <div class="thank-container">
        <div class="thank-icon">🎓</div>
        <h1>Thank You for Your Interest!</h1>
        <p class="mt-3">Your enquiry has been received successfully.<br>
        Our academic counsellor will reach out to you shortly to guide you<br>
        on the best learning pathway for your career.</p>

       <a href="<?= base_url('/assets/pdf/leader.pdf') ?>" download="leader.pdf" class="btn btn-back mt-4">
    Download Brochure
</a>
    </div>
</body>
</html>
