<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Login - Aeduplay</title>
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/plugins/fontawesome/css/all.min.css">
    <link rel="stylesheet" href="<?php echo base_url(); ?>assets/admin/css/style.css">
</head>
<body class="account-page">
    <div class="main-wrapper">
        <div class="account-content">
            <div class="login-wrapper login-new">
                <div class="container">
                    <div class="login-content user-login">
                        <div class="login-logo">
                            <img src="<?= base_url(); ?>assets/img/logo.png" alt="img">
                        </div>
                        <?php if ($this->session->flashdata('danger')): ?>
                            <?php echo '
                                <div class="alert alert-danger solid alert-dismissible fade show">
									<svg class="alert-icon me-2" viewBox="0 0 24 24" width="24 " height="24" stroke="currentColor" stroke-width="2" fill="none" stroke-linecap="round" stroke-linejoin="round" ><polygon points="7.86 2 16.14 2 22 7.86 22 16.14 16.14 22 7.86 22 2 16.14 2 7.86 7.86 2"></polygon><line x1="15" y1="9" x2="9" y2="15"></line><line x1="9" y1="9" x2="15" y2="15"></line></svg>
									<strong>Error!</strong> ' . $this->session->flashdata('danger') . '
									<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="btn-close">
                                    </button>
                                </div>'; ?>
                        <?php endif; ?>
                        <?php echo form_open(base_url('admin/adminLogin')); ?>
                        <div class="login-userset">
                            <div class="login-userheading text-center">
                                <h3 class="text-center">Sign In</h3>
                                <h4 class="text-center">Access the Aeduplay Admin panel using your login id and
                                    passcode.</h4>
                            </div>

                            <div class="form-login">
                                <label class="form-label" for="email">User Name</label>
                                <input type="text" class="form-control" placeholder="Enter User Name" id="email"
                                    name="email" required />
                            </div>
                            <div class="form-login">
                                <label class="form-label">Password</label>
                                <div class="position-relative">
                                    <input type="password" id="dz-password" class="form-control"
                                        placeholder="Enter Password" name="password" required />
                                </div>
                            </div>
                            <div class="form-login">
                                <button class="btn btn-login" type="submit">Sign In</button>
                            </div>
                        </div>
                        </form>
                    </div>
                    <div class="my-4 d-flex justify-content-center align-items-center copyright-text">
                        <p>Copyright &copy; 2024 Aeduplay. All rights reserved</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="customizer-links" id="setdata">
        <ul class="sticky-sidebar">
            <li class="sidebar-icons">
                <a href="#" class="navigation-add" data-bs-toggle="tooltip" data-bs-placement="left"
                    data-bs-original-title="Theme">
                    <i data-feather="settings" class="feather-five"></i>
                </a>
            </li>
        </ul>
    </div>
    <script src="<?php echo base_url(); ?>assets/admin/js/jquery-3.7.1.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/admin/js/feather.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/admin/js/bootstrap.bundle.min.js"></script>
    <script src="<?php echo base_url(); ?>assets/admin/js/theme-script.js"></script>
    <script src="<?php echo base_url(); ?>assets/admin/js/script.js"></script>
</body>
</html>