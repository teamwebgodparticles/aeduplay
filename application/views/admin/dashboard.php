<div class="content">
    <div class="row">
        <div class="col-xl-3 col-sm-6 col-12 d-flex">
            <a href="<?= base_url(); ?>admin/productlist" class="dashboard-link"
                style="display: block; width: 100%; height: 100%;">
                <div class="dash-count">
                    <div class="dash-counts">
                        <h4><?= $product_count; ?></h4>
                        <h5>Products</h5>
                    </div>
                    <div class="dash-imgs">
                        <i data-feather="box"></i>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-sm-6 col-12 d-flex ">
            <a href="<?= base_url(); ?>admin/category" class="dashboard-link"
                style="display: block; width: 100%; height: 100%;">
                <div class="dash-count das1">
                    <div class="dash-counts">
                        <h4><?= $category_count; ?></h4>
                        <h5>Categories</h5>
                    </div>
                    <div class="dash-imgs">
                        <i data-feather="tag"></i>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-sm-6 col-12 d-flex">
            <a href="<?= base_url(); ?>admin/testimonials" class="dashboard-link"
                style="display: block; width: 100%; height: 100%;">
                <div class="dash-count das2">
                    <div class="dash-counts">
                        <h4><?= $testimonial_count; ?></h4>
                        <h5>Testimonials</h5>
                    </div>
                    <div class="dash-imgs">
                        <i data-feather="message-square"></i>
                    </div>
                </div>
            </a>
        </div>
        <div class="col-xl-3 col-sm-6 col-12 d-flex">
            <a href="<?= base_url(); ?>admin/gallery" class="dashboard-link"
                style="display: block; width: 100%; height: 100%;">
                <div class="dash-count das3">
                    <div class="dash-counts">
                        <h4><?= $gallery_count; ?></h4>
                        <h5>Gallery</h5>
                    </div>
                    <div class="dash-imgs">
                        <i data-feather="image"></i>
                    </div>
                </div>
            </a>
        </div>
    </div>
    <div class="card table-list-card">
        <div class="card-body">
            <div class="table-top">
                <div class="search-set">
                    <div class="search-input">
                        <a href="javascript:void(0);" class="btn btn-searchset">
                            <i data-feather="search" class="feather-search"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="table-responsive product-list">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>id</th>
                            <th>First Name</th>
                            <th>Last Name</th>
                            <th>Email</th>
                            <th>Number</th>
                            <th>Message</th>
                            <th class="no-sort">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($contacts as $contact): ?>
                            <tr>
                                <td><?php echo $contact['id']; ?></td>
                                <td><?php echo $contact['firstname']; ?></td>
                                <td><?php echo $contact['lastname']; ?></td>
                                <td><?php echo $contact['email']; ?></td>
                                <td><?php echo $contact['number']; ?></td>
                                <td><?php echo $contact['message']; ?></td>
                                <td class="call">
                                    <div class="edit-delete-action">
                                        <a class="me-2 edit-icon p-2" href="tel:<?php echo $contact['number']; ?>">
                                            <i class="fa-solid fa-phone"></i>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>