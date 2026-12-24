<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport"
          content="width=device-width, initial-scale=1">

    <title>My Card - Staff Login</title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet">

    <script
        src="https://challenges.cloudflare.com/turnstile/v0/api.js"
        async defer>
    </script>
</head>

<body class="bg-light">

<div class="container">

    <div class="row justify-content-center align-items-center min-vh-100">

        <div class="col-md-5 col-lg-4">

            <div class="card shadow-sm">

                <div class="card-body p-4">

                    <h3 class="text-center mb-2">
                        My Card
                    </h3>

                    <p class="text-center text-muted mb-4">
                        Staff Login
                    </p>

                    <?php if (!empty($error)): ?>

                        <div class="alert alert-danger">
                            <?= htmlspecialchars($error) ?>
                        </div>

                    <?php endif; ?>

                    <form method="post"
                          action="<?= BASE_URL ?>logincontroller/authenticate">

                        <div class="mb-3">

                            <label class="form-label"
                                   for="username">
                                Staff ID
                            </label>

                            <input type="text"
                                   name="username"
                                   id="username"
                                   class="form-control"
                                   required>

                        </div>

                        <div class="mb-3">

                            <label class="form-label"
                                   for="password">
                                Password
                            </label>

                            <input type="password"
                                   name="password"
                                   id="password"
                                   class="form-control"
                                   required>

                        </div>

                        <div class="cf-turnstile mb-3"
                             data-sitekey="0x4AAAAAAG7wpv9IMhBCYRMQ">
                        </div>

                        <button type="submit"
                                class="btn btn-primary w-100">
                            Login
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</div>

</body>

</html>