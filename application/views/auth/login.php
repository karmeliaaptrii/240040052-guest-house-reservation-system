<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Guest House</title>

    <link href="<?= base_url('assets/css/nucleo-icons.css'); ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/nucleo-svg.css'); ?>" rel="stylesheet">
    <link href="<?= base_url('assets/css/argon-dashboard.css'); ?>" rel="stylesheet">
</head>

<body class="bg-gray-100">

<div class="container position-sticky z-index-sticky top-0">
    <div class="row">
        <div class="col-12"></div>
    </div>
</div>

<main class="main-content mt-0">
    <section>
        <div class="page-header min-vh-100">
            <div class="container">
                <div class="row justify-content-center">
                    <div class="col-xl-4 col-lg-5 col-md-7">

                        <div class="card z-index-0">
                            <div class="card-header text-center pt-4">
                                <h4>Guest House</h4>
                                <p class="mb-0">Login Dashboard Pengelola</p>
                            </div>

                            <div class="card-body">

                                <?php if (isset($error)): ?>
                                    <div class="alert alert-danger text-white">
                                        <?= $error; ?>
                                    </div>
                                <?php endif; ?>

                                <?= validation_errors('<div class="alert alert-danger text-white">', '</div>'); ?>

                                <?= form_open('auth'); ?>

                                    <div class="mb-3">
                                        <input type="email"
                                               name="email"
                                               class="form-control"
                                               placeholder="Email"
                                               required>
                                    </div>

                                    <div class="mb-3">
                                        <input type="password"
                                               name="password"
                                               class="form-control"
                                               placeholder="Password"
                                               required>
                                    </div>

                                    <div class="text-center">
                                        <button type="submit"
                                                class="btn bg-gradient-primary w-100">
                                            Login
                                        </button>
                                    </div>

                                <?= form_close(); ?>

                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script src="<?= base_url('assets/js/core/popper.min.js'); ?>"></script>
<script src="<?= base_url('assets/js/core/bootstrap.min.js'); ?>"></script>
</body>
</html>
