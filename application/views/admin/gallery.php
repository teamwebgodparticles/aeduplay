<div class="content">
    <div class="page-header">
        <div class="add-item d-flex">
            <div class="page-title">
                <h4>Gallery Page Image</h4>
                <h6>Manage your Aeduplay Gallery Page</h6>
            </div>
        </div>
        <div class="page-btn">
            <a href="#" class="btn btn-added" data-bs-toggle="modal" data-bs-target="#uploadModal"><i
                    data-feather="plus-circle" class="me-2"></i>Add New Gallery</a>
        </div>
        <div class="modal fade" id="uploadModal" tabindex="-1" aria-labelledby="uploadModalLabel" aria-hidden="true">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="uploadModalLabel">Upload New Image</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body">
                        <?php echo form_open_multipart('admin/gallery'); ?>
                        <div class="mb-3">
                            <label for="image" class="form-label">Select Image</label>
                            <input type="file" class="form-control" id="image" name="userfile">
                        </div>
                        <button type="submit" class="btn btn-primary">Upload</button>
                        <?php echo form_close(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="card table-list-card">
        <div class="card-body">
            <div class="table-top">
                <div class="search-set">
                    <div class="search-input">
                        <a href="javascript:void(0);" class="btn btn-searchset"><i data-feather="search"
                                class="feather-search"></i></a>
                    </div>
                </div>
            </div>
            <div class="table-responsive product-list">
                <table class="table datanew">
                    <thead>
                        <tr>
                            <th>id</th>
                            <th>Banner image</th>
                            <th class="no-sort">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($images as $gallery): ?>
                            <tr style="border-bottom: white">
                                <td><?php echo $gallery['id']; ?></td>
                                <td>
                                    <div class="productimgname">
                                        <a href="javascript:void(0);" class="">
                                            <img src="<?= base_url(); ?>assets/img/gallery/<?= $gallery['image']; ?>"
                                                alt="product" width="400px" height="200px" />
                                        </a>
                                    </div>
                                </td>
                                <td class="action-table-data">
                                    <div class="edit-delete-action">
                                        <a type="button" class="confirm-text p-2" data-bs-toggle="modal"
                                            data-bs-target="#info-alert-modal-<?php echo $gallery['id']; ?>">
                                            <i data-feather="trash-2" class="feather-trash-2"></i>
                                        </a>
                                        <div id="info-alert-modal-<?php echo $gallery['id']; ?>" class="modal fade"
                                            tabindex="-1" role="dialog" aria-hidden="true">
                                            <div class="modal-dialog modal-sm">
                                                <div class="modal-content">
                                                    <div class="modal-body p-4">
                                                        <div class="text-center">
                                                            <i class="dripicons-information h1 text-info"></i>
                                                            <h4 class="mt-2">Are you sure?</h4>
                                                            <p class="mt-3">You won't be able to revert this!</p>
                                                            <a type="button" class="btn btn-info my-2"
                                                                href="<?php echo base_url(); ?>admin/delete/<?php echo $gallery['id']; ?>?table=<?php echo base64_encode('gallery'); ?>">Yes,
                                                                Delete it</a>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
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