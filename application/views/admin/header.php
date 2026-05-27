<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0" />
    <meta name="description" content="" />
    <meta name="keywords" content="" />
    <meta name="author" content="" />
    <title>Admin Dashboard Aeduplay</title>
    <link rel="shortcut icon" type="image/x-icon" href="" />

    <link rel="stylesheet" href="<?= base_url(); ?>assets/admin/css/bootstrap.min.css">

    <link rel="stylesheet" href="<?= base_url(); ?>assets/admin/css/bootstrap-datetimepicker.min.css">

    <link rel="stylesheet" href="<?= base_url(); ?>assets/admin/css/animate.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets/admin/css/feather.css">

    <link rel="stylesheet" href="<?= base_url(); ?>assets/admin/plugins/select2/css/select2.min.css">

    <link rel="stylesheet" href="<?= base_url(); ?>assets/admin/plugins/bootstrap-tagsinput/bootstrap-tagsinput.css">

    <link rel="stylesheet" href="<?= base_url(); ?>assets/admin/css/dataTables.bootstrap5.min.css">

    <link rel="stylesheet" href="<?= base_url(); ?>assets/admin/plugins/fontawesome/css/fontawesome.min.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets/admin/plugins/fontawesome/css/all.min.css">

    <link rel="stylesheet" href="<?= base_url(); ?>assets/admin/css/style.css">
    <link rel="stylesheet" href="<?= base_url(); ?>assets/admin/plugins/toastr/toatr.css" />

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" />
</head>

<body>
    <div class="main-wrapper">
        <div class="header">
            <div class="header-left active">
                <a href="<?= base_url(); ?>admin/dashboard" class="logo logo-normal">
                    <img src="<?= base_url(); ?>assets/img/logo.png" style="padding: 5px;" alt />
                </a>
            </div>
            <?php if ($this->session->flashdata('success')): ?>
                <div class="toast-container position-fixed top-0 end-0 p-3">
                    <div id="primaryToast" class="toast colored-toast bg-primary-transparent" role="alert"
                        aria-live="assertive" aria-atomic="true">
                        <div class="toast-header bg-primary text-fixed-white">
                            <strong class="me-auto">Success</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                        <div class="toast-body">
                            <?php echo $this->session->flashdata('success'); ?>
                        </div>
                    </div>
                </div>

                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        var toastElement = document.getElementById('primaryToast');
                        var toast = new bootstrap.Toast(toastElement, {
                            delay: 5000 // Adjust the delay as needed
                        });
                        toast.show();
                    });
                </script>
            <?php endif; ?>
            <?php if ($this->session->flashdata('Deleted')): ?>
                <div class="toast-container position-fixed top-0 end-0 p-3">
                    <div id="dangerToast" class="toast colored-toast bg-danger-transparent" role="alert"
                        aria-live="assertive" aria-atomic="true">
                        <div class="toast-header bg-danger text-fixed-white">
                            <strong class="me-auto">Deleted !!</strong>
                            <button type="button" class="btn-close" data-bs-dismiss="toast" aria-label="Close"></button>
                        </div>
                        <div class="toast-body">
                            <?php echo $this->session->flashdata('Deleted'); ?>
                        </div>
                    </div>
                </div>
                <script>
                    document.addEventListener('DOMContentLoaded', function () {
                        var toastElement = document.getElementById('dangerToast');
                        var toast = new bootstrap.Toast(toastElement, {
                            delay: 5000
                        });
                        toast.show();
                    });
                </script>
            <?php endif; ?>
            <ul class="nav user-menu" style="justify-content: end;">
                <li class="nav-item dropdown has-arrow main-drop">
                    <a href="javascript:void(0);" class="dropdown-toggle nav-link userset" data-bs-toggle="dropdown">
                        <span class="user-info">
                            <span class="user-letter">
                                <img src="<?= base_url(); ?>assets/img/user.png" alt class="img-fluid" />
                            </span>
                            <span class="user-detail">
                                <span class="user-name">Super Admin</span>
                            </span>
                        </span>
                    </a>
                    <div class="dropdown-menu menu-drop-user">
                        <div class="profilename">
                            <hr class="m-0" />
                            <a class="dropdown-item" href="<?= base_url(); ?>" target="_blank"><i
                                    class="me-2 fa-solid fa-globe"></i>Website</a>
                            <hr class="m-0" />
                            <a class="dropdown-item logout pb-0" href="<?php echo base_url(); ?>admin/logout"><i
                                    class="me-2 fa-solid fa-right-from-bracket"></i>Logout</a>
                        </div>
                    </div>
                </li>
            </ul>
        </div>
        <div class="sidebar" id="sidebar">
            <div class="sidebar-inner slimscroll">
                <div id="sidebar-menu" class="sidebar-menu">
                    <ul>
                        <li class="submenu-open">
                            <h6 class="submenu-hdr">Main</h6>
                            <ul>
                                <li>
                                    <a href="<?= base_url(); ?>admin/dashboard"><i
                                            data-feather="grid"></i><span>Dashboard</span></a>
                                </li>
                            </ul>
                        </li>
                        <li class="submenu-open">
                            <h6 class="submenu-hdr">Inventory</h6>
                            <ul>
                                <li>
                                    <a href="<?= base_url(); ?>admin/productlist"><i
                                            class="fa-solid fa-cart-shopping"></i><span>Products</span></a>
                                </li>
                                <li>
                                    <a href="<?= base_url(); ?>admin/createproduct"><i
                                            class="fa-solid fa-cart-plus"></i><span>Create Product</span></a>
                                </li>
                                <li>
                                    <a href="<?= base_url(); ?>admin/category"><i
                                            class="fa-solid fa-tag"></i><span>Category</span></a>
                                </li>
                                <li>
                                    <a href="<?= base_url(); ?>admin/createcategory">
                                        <i class="fa-solid fa-tags"></i><span>Create Category</span>
                                    </a>
                                </li>
                            </ul>
                        </li>
                        <li class="submenu-open">
                            <h6 class="submenu-hdr">Website Data</h6>
                            <ul>
                                <li>
                                    <a href="<?= base_url(); ?>admin/website-banner"><i
                                            class="fa-solid fa-id-card-clip"></i><span>Website Banner</span></a>
                                </li>
                                <li>
                                    <a href="<?= base_url(); ?>admin/testimonials"><i
                                            class="fa-solid fa-id-card-clip"></i><span>Testimonials</span></a>
                                </li>
                                <li>
                                    <a href="<?= base_url(); ?>admin/addtestimonials"><i
                                            class="fa-solid fa-id-card"></i><span>Add Testimonials </span></a>
                                </li>
                                <li>
                                    <a href="<?= base_url(); ?>admin/gallery"><i
                                            class="fa-solid fa-image"></i><span>Gallery </span></a>
                                </li>
                                <li>
                                    <a href="<?= base_url(); ?>admin/brochure"><i
                                            class="fa-solid fa-file-pdf"></i><span>Brochure</span></a>
                                </li>
                            </ul>
                        </li>
                        <li class="submenu-open">
                            <h6 class="submenu-hdr">Settings</h6>
                            <ul>
                                <li>
                                    <a href="<?= base_url(); ?>admin/settings"><i
                                            class="fa-solid fa-gear"></i><span>Update Settings</span></a>
                                </li>
                            </ul>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="page-wrapper">
            <?php $this->load->view($viewpage); ?>
        </div>
    </div>

    <script src="<?= base_url(); ?>assets/admin/js/jquery-3.7.1.min.js" type="text/javascript"></script>
    <script src="<?= base_url(); ?>assets/admin/js/feather.min.js" type="text/javascript"></script>

    <script src="<?= base_url(); ?>assets/admin/js/jquery.slimscroll.min.js" type="text/javascript"></script>

    <script src="<?= base_url(); ?>assets/admin/js/jquery.dataTables.min.js" type="text/javascript"></script>
    <script src="<?= base_url(); ?>assets/admin/js/dataTables.bootstrap5.min.js" type="text/javascript"></script>


    <script src="<?= base_url(); ?>assets/admin/js/bootstrap.bundle.min.js" type="text/javascript"></script>

    <script src="<?= base_url(); ?>assets/admin/plugins/select2/js/select2.min.js" type="text/javascript"></script>

    <script src="<?= base_url(); ?>assets/admin/js/moment.min.js" type="text/javascript"></script>
    <script src="<?= base_url(); ?>assets/admin/js/bootstrap-datetimepicker.min.js" type="text/javascript"></script>

    <script src="<?= base_url(); ?>assets/admin/plugins/bootstrap-tagsinput/bootstrap-tagsinput.js"
        type="text/javascript"></script>

    <script src="<?= base_url(); ?>assets/admin/js/modal.js" type="text/javascript"></script>

    <script src="<?= base_url(); ?>assets/admin/plugins/toastr/toastr.min.js" type="text/javascript"></script>
    <script src="<?= base_url(); ?>assets/admin/plugins/toastr/toastr.js" type="text/javascript"></script>

    <script src="<?= base_url(); ?>assets/admin/js/theme-script.js" type="text/javascript"></script>
    <script src="<?= base_url(); ?>assets/admin/js/script.js" type="text/javascript"></script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/js/all.min.js"></script>
</body>

</html>