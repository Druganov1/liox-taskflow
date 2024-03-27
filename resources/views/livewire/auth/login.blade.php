<div>
    <style>
        html,
        body {
            height: 100%;
        }

        body {
            display: flex;
            align-items: center;
            padding-top: 40px;
            padding-bottom: 40px;
            background-color: #f5f5f5;
        }

        .form-signin {
            width: 100%;
            max-width: 330px;
            padding: 15px;
            margin: auto;
        }

        .form-signin .checkbox {
            font-weight: 400;
        }

        .form-signin .form-floating:focus-within {
            z-index: 2;
        }

        .form-signin input[type="email"] {
            margin-bottom: -1px;
            border-bottom-right-radius: 0;
            border-bottom-left-radius: 0;
        }

        .form-signin input[type="password"] {
            margin-bottom: 10px;
            border-top-left-radius: 0;
            border-top-right-radius: 0;
        }
    </style>
    <div class="card mx-auto mt-5" style="max-width: 400px;">
        <div class="card-body">
            <main class="form-signin">
                <img class="mb-4" src="{{ URL('images/TaskFlow.svg') }}" alt="Logo" width="100%" height="100%">
                <div class="text-center">
                    <h1 class="h3 mb-3 fw-normal">Inloggen</h1>
                    <a class="btn btn-dark" href="/authenticate/google/redirect">
                        <img src="https://img.icons8.com/color/16/000000/google-logo.png">
                        Inloggen met Google
                    </a>
                </div>

                <p class="text-center mt-5 mb-3 text-muted">&copy; {{ \Carbon\Carbon::now()->format('Y') }} Stichting
                    Liox</p>
            </main>
        </div>
    </div>

</div>
