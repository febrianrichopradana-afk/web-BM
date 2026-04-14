<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>
        body {
            background-color: #f2f2f2;
        }

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0px 5px 10px rgba(0, 0, 0, 0.1);
        }

        .btn-blue {
            background-color: #3498db;
            color: white;
            border-radius: 5px;
        }

        .btn-blue:hover {
            background-color: #0000cc;
        }

        .social-icons .fa {
            font-size: 18px;
            padding: 10px;
            margin: 0 5px;
            border-radius: 50%;
            background-color: #f0f0f0;
            color: #007bff;
            cursor: pointer;
        }

        .footer {
            background-color: #0000cc;
            color: white;
            padding: 10px 20px;
            border-bottom-left-radius: 10px;
            border-bottom-right-radius: 10px;
        }

        .footer .fa {
            color: white;
            margin-right: 10px;
        }
    </style>
</head>

<body>

    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="col-md-6 col-lg-5">
            <div class="card p-4">
                <div class="container">
                    <h3 class="mb-3">Reset Password</h3>

                    @if (session('failed'))
                        <div class="alert alert-danger">{{ session('failed') }}</div>
                    @endif
                    @if (session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif

                    <form method="POST" action="{{ route('password.update', $unique_id) }}">
                        @csrf
                        <div class="mb-3">
                            <label for="otp">Kode OTP</label>
                            <input type="text" name="otp" id="otp" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="password">Password Baru</label>
                            <input type="password" name="password" id="password" class="form-control" required>
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" required>
                        </div>
                        <button class="btn btn-blue btn-block" type="submit">Reset Password</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
