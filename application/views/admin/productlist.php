<div class="content">
    <div class="page-header">
        <div class="add-item d-flex">
            <div class="page-title">
                <h4>Product List</h4>
                <h6>Manage your products</h6>
            </div>
        </div>
        <div class="page-btn">
            <a href="<?= base_url(); ?>admin/createproduct" class="btn btn-added"><i data-feather="plus-circle"
                    class="me-2"></i>Add New Product</a>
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
                            <th>Product image</th>
                            <th>SKU</th>
                            <th>Category-id</th>
                            <th>Created At</th>
                            <th class="no-sort">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td><?php echo $product['id']; ?></td>
                                <td>
                                    <div class="productimgname">
                                        <a href="javascript:void(0);" class="product-img stock-img">
                                            <img src="<?= base_url(); ?>assets/img/products/<?php echo $product['product_image']; ?>"
                                                alt="product" />
                                        </a>
                                        <a href="javascript:void(0);"><?php echo $product['product_name']; ?> </a>
                                    </div>
                                </td>
                                <td><?php echo $product['sku']; ?></td>
                                <td><?php echo $product['category_name']; ?></td>
                                <td><?php echo $product['created_at']; ?></td>
                                <td class="action-table-data">
                                    <div class="edit-delete-action">
                                        <a class="me-2 edit-icon p-2"
                                            href="<?= base_url(); ?>admin/viewproduct/<?php echo $product['id']; ?>">
                                            <i data-feather="eye" class="feather-eye"></i>
                                        </a>
                                        <a class="me-2 p-2"
                                            href="<?= base_url(); ?>admin/editproduct/<?php echo $product['id']; ?>">
                                            <i data-feather="edit" class="feather-edit"></i>
                                        </a>
                                        <a type="button" class="confirm-text p-2" data-bs-toggle="modal"
                                            data-bs-target="#info-alert-modal-<?php echo $product['id']; ?>">
                                            <i data-feather="trash-2" class="feather-trash-2"></i>
                                        </a>
                                        <div id="info-alert-modal-<?php echo $product['id']; ?>" class="modal fade"
                                            tabindex="-1" role="dialog" aria-hidden="true">
                                            <div class="modal-dialog modal-sm">
                                                <div class="modal-content">
                                                    <div class="modal-body p-4">
                                                        <div class="text-center">
                                                            <i class="dripicons-information h1 text-info"></i>
                                                            <h4 class="mt-2">Are you sure?</h4>
                                                            <p class="mt-3">You won't be able to revert this!</p>
                                                            <a type="button" class="btn btn-info my-2"
                                                                href="<?php echo base_url(); ?>admin/delete/<?php echo $product['id']; ?>?table=<?php echo base64_encode('products'); ?>">Yes,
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