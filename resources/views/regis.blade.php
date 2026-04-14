<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Register Page</title>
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
            background-color: #007bff;
        }

        .social-icons .fa {
            font-size: 18px;
            padding: 10px;
            margin: 0 5px;
            border-radius: 50%;
            background-color: #f0f0f0;
            color: #3498db;
            cursor: pointer;
        }

        .footer {
            background-color: #1a1aff;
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
            <div class="card">
                <div class="card-body px-4 py-5">
                    <h5 class="text-center mb-4">Register with</h5>

                    <form action="{{ route('regis') }}" method="post">
                        @csrf
                        @error('name')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                        <div class="form-group">
                            <label>Full Name</label>
                            <input type="text" name="name" class="form-control" placeholder="Enter your full name"
                                value="{{ old('name') }}">
                        </div>

                        @error('email')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                        <div class="form-group">
                            <label>Email Address</label>
                            <input type="email" name="email" class="form-control" placeholder="Enter your email"
                                value="{{ old('email') }}">
                        </div>

                        @error('password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                        <div class="form-group">
                            <label>Create Password</label>
                            <input type="password" name="password" class="form-control" placeholder="Create a password">
                        </div>

                        @error('confirm_password')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                        <div class="form-group">
                            <label>Confirm Password</label>
                            <input type="password" name="confirm_password" class="form-control"
                                placeholder="Confirm your password">
                        </div>
                        <button type="submit" class="btn btn-blue btn-block">Register</button>
                    </form>

                    <div class="text-center mt-3">
                        <small>Already have an account?
                            <a href="{{ route('login') }}" class="text-primary">Login</a>
                        </small>
                    </div>
                </div>

                <div class="footer d-flex justify-content-between align-items-center">
                    <div>
                        <span class="fa fa-facebook"></span>
                        <span class="fa fa-google-plus"></span>
                        <span class="fa fa-linkedin"></span>
                        <span class="fa fa-twitter"></span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
</body>

</html>
