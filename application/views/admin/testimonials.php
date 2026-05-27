<div class="content">
    <div class="page-header">
        <div class="add-item d-flex">
            <div class="page-title">
                <h4>Testimonials</h4>
                <h6>Manage your testimonials</h6>
            </div>
        </div>
        <div class="page-btn">
            <a href="<?= base_url(); ?>admin/addtestimonials" class="btn btn-added"><i data-feather="plus-circle"
                    class="me-2"></i>Add New Testimonials</a>
        </div>
    </div>
    <div class="container">
        <div class="row">
            <?php foreach ($testimonials as $testimonial): ?>
                <div class="col-xl-4">
                    <div class="card">
                        <div class="card-body">
                            <p class="card-text">
                                <?php echo $testimonial['testimonial']; ?>
                            </p>
                        </div>
                        <div class="card-footer">
                            <p class="card-text d-inline">
                                <?php echo $testimonial['company']; ?>
                            </p>
                            <a href="" class="btn btn-danger card-link float-end"  data-bs-toggle="modal"
                                data-bs-target="#info-alert-modal-<?php echo $testimonial['id']; ?>">Delete</a>
                            </a>
                            <div id="info-alert-modal-<?php echo $testimonial['id']; ?>" class="modal fade" tabindex="-1"
                                role="dialog" aria-hidden="true">
                                <div class="modal-dialog modal-sm">
                                    <div class="modal-content">
                                        <div class="modal-body p-4">
                                            <div class="text-center">
                                                <i class="dripicons-information h1 text-info"></i>
                                                <h4 class="mt-2">Are you sure?</h4>
                                                <p class="mt-3">You won't be able to revert this!</p>
                                                <a type="button" class="btn btn-info my-2"
                                                    href="<?php echo base_url(); ?>admin/delete/<?php echo $testimonial['id']; ?>?table=<?php echo base64_encode('testimonials'); ?>">Yes,
                                                    Delete it</a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>