<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper("url", "form");
        $this->load->model("GetData");
        $this->load->library('upload');
        $this->load->library('form_validation');
        $this->load->helper(array('form', 'url'));
    }

    public function index()
    {
        $this->form_validation->set_rules("email", "Email", "required");
        $this->form_validation->set_rules("password", "Password", "required");
        if ($this->form_validation->run() === false) {
            $this->load->view("admin/login");
        } else {
            $this->load->model("GetData");
            $email = $this->input->post("email");
            $password = $this->input->post("password");
            $check_login = $this->GetData->user($email, $password);
            if ($check_login) {
                $this->session->set_userdata("user_id", $check_login["id"]);
                redirect(base_url() . "dashboard");
            } else {
                $this->session->set_flashdata(
                    "error_msg",
                    "Invalid email or password. Please try again."
                );
                $this->load->view("admin/index");
            }
        }
    }

    public function adminLogin()
    {
        $this->form_validation->set_rules("email", "Email", "required");
        $this->form_validation->set_rules("password", "Password", "required");

        if ($this->form_validation->run() === false) {
            $this->load->view("admin/login");
        } else {
            // get email and Encrypt Password
            $email = $this->input->post("email");
            $encrypt_password = md5($this->input->post("password"));

            $user_id = $this->GetData->adminLogin($email, $encrypt_password);

            if ($user_id && $user_id->status == 1) {
                //Create Session
                $user_data = [
                    "name" => $user_id->name,
                    "user_id" => $user_id->id,
                    "email" => $user_id->email,
                    "login" => true,
                    "role" => $user_id->role_id,
                ];

                $this->session->set_userdata($user_data);

                //Set Message
                $this->session->set_flashdata(
                    "success",
                    "Welcome to Aeduplay Admin Dashboard."
                );
                redirect(base_url() . "admin/dashboard");
            } else {
                $this->session->set_flashdata(
                    "danger",
                    "Login Credential in invalid!"
                );
                redirect(base_url() . "admin/index");
            }
        }
    }
    public function logout()
    {
        // unset user data
        $this->session->unset_userdata("login");
        $this->session->unset_userdata("user_id");
        $this->session->unset_userdata("username");
        $this->session->unset_userdata("role_id");
        $this->session->unset_userdata("email");
        $this->session->unset_userdata("image");
        $this->session->unset_userdata("site_logo");

        //Set Message
        $this->session->set_flashdata("success", "You are logged out.");
        redirect(base_url() . "admin/index");
    }

    public function dashboard()
    {
        if (!$this->session->userdata("login")) {
            redirect(base_url("admin/index"));
        }

        $data['contacts'] = $this->GetData->getcontacts();
        $data['product_count'] = $this->GetData->getProductCount();
        $data['category_count'] = $this->GetData->getCategoryCount();
        $data['testimonial_count'] = $this->GetData->getTestimonialCount();
        $data['gallery_count'] = $this->GetData->getGalleryCount();
        $data['viewpage'] = 'admin/dashboard';
        $this->load->view('admin/header', $data);
    }
    public function productlist()
    {
        if (!$this->session->userdata("login")) {
            redirect(base_url("admin/index"));
        }

        $data['products'] = $this->GetData->getproducts();
        $data['viewpage'] = 'admin/productlist';
        $this->load->view('admin/header', $data);
    }

    public function viewproduct($id)
    {
        if (!$this->session->userdata("login")) {
            redirect(base_url("admin/index"));
        }

        $this->load->model('GetData');
        $data['product'] = $this->GetData->getproducts($id);
        $data['viewpage'] = 'admin/viewproduct';
        $this->load->view('admin/header', $data);
    }

    public function editproduct($id)
    {
        if (!$this->session->userdata("login")) {
            redirect(base_url("admin/index"));
        }

        $data["product"] = $this->GetData->getproducts($id);
        $data['viewpage'] = 'admin/editproduct';

        $this->form_validation->set_rules("product_name", "product_name", "required");

        if ($this->form_validation->run() === false) {
            $this->load->view('admin/header', $data);
        } else {
            $existing_image_name = $data["product"]["product_image"]; // Get the existing image name

            // Configure upload settings
            $config["upload_path"] = "./assets/img/products";
            $config["allowed_types"] = "gif|jpg|png|jpeg";
            $config["overwrite"] = true; // Allow overwriting the existing file
            $config["file_name"] = $existing_image_name; // Set the file name to be the same as existing image

            $this->load->library("upload", $config);

            // Initialize upload library
            $this->upload->initialize($config);

            $uploaded_image = $existing_image_name; // Default to existing image

            // Check if a new file was uploaded
            if (!empty($_FILES['userfile']['name'])) {
                if (!$this->upload->do_upload("userfile")) {
                    $errors = ["error" => $this->upload->display_errors()];
                    log_message('error', 'File upload failed: ' . print_r($errors, true));
                    $this->session->set_flashdata('error', $errors['error']);
                } else {
                    $upload_data = $this->upload->data();
                    $uploaded_image = $upload_data['file_name'];
                    log_message('info', 'File uploaded successfully: ' . $uploaded_image);
                }
            } else {
                log_message('info', 'No new file uploaded. Using existing image.');
            }

            $this->GetData->updateproduct($uploaded_image, $id);

            $this->session->set_flashdata("success", "Product Details Updated Successfully.");
            redirect(base_url() . "admin/productlist");
        }
    }
    private function handle_file_upload($path, $file_name, $input_name)
    {
        $config = [
            'upload_path' => $path,
            'allowed_types' => 'gif|jpg|png|jpeg',
            'file_name' => $file_name,
            'overwrite' => true,
        ];
        $this->upload->initialize($config);

        if (!$this->upload->do_upload($input_name)) {
            return $this->upload->display_errors(); // Return or log the error
        } else {
            return $this->upload->data('file_name');
        }
    }


    public function createproduct()
    {
        if (!$this->session->userdata("login")) {
            redirect(base_url("admin/index"));
        }
        // Use forward slashes

        $data['viewpage'] = 'admin/createproduct';
        $data['category'] = $this->GetData->getcategory();

        $this->form_validation->set_rules("product_name", "Product Name", "required");

        if ($this->form_validation->run() === false) {
            $this->load->view('admin/header', $data);
        } else {
            $upload_path = FCPATH . "assets/img/products";
            $file_name = $this->get_next_image_id() . ".png";
            $uploaded_image = $this->handle_file_upload($upload_path, $file_name, 'userfile');

            $this->GetData->createproduct($uploaded_image);
            $this->session->set_flashdata("success", "Product Details Created.");
            redirect(base_url() . "admin/productlist");
        }
    }


    private function get_next_image_id()
    {
        // Assuming you are using CodeIgniter's database library for database operations
        $query = $this->db->query("SELECT MAX(id) AS max_id FROM products");
        $row = $query->row();

        // Check if any row is returned
        if ($row) {
            // If there are existing rows, return the next ID
            return $row->max_id + 1;
        } else {
            // If no rows are returned (i.e., no existing images), start from 1
            return 1;
        }
    }

    private function rename_uploaded_image($full_path, $new_name)
    {
        // Check login
        if (!$this->session->userdata("login")) {
            redirect(base_url() . "index");
        }

        // Rename the uploaded image with the new name
        $new_path = pathinfo($full_path, PATHINFO_DIRNAME) . "/" . $new_name;
        rename($full_path, $new_path);
    }



    public function category()
    {
        if (!$this->session->userdata("login")) {
            redirect(base_url("admin/index"));
        }
        $data['category'] = $this->GetData->getcategory();
        $data['viewpage'] = 'admin/category';
        $this->load->view('admin/header', $data);
    }

    public function editcategory($id)
    {
        if (!$this->session->userdata("login")) {
            redirect(base_url("admin/index"));
        }

        $this->load->helper("form");
        $data['category'] = $this->GetData->getcategory($id);
        $data['viewpage'] = 'admin/editcategory';

        $this->form_validation->set_rules("name", "name", "required");
        $this->form_validation->set_rules("brand", "brand", "required");

        if ($this->form_validation->run() === false) {
            $this->load->view('admin/header', $data);
        } else {
            $existing_image_name = $data["category"]["category_image"];

            // Check if a new file is being uploaded
            if (!empty($_FILES['userfile']['name'])) {
                $upload_result = $this->upload_category_image('./assets/img/category', $existing_image_name, 'userfile');

                if (isset($upload_result['error'])) {
                    // Handle upload error
                    log_message('error', 'File upload failed: ' . $upload_result['error']);
                    $this->session->set_flashdata('error', $upload_result['error']);
                    $uploaded_image = $existing_image_name; // Use existing image if upload fails
                } else {
                    // File uploaded successfully
                    $uploaded_image = $upload_result['file_name'];
                    log_message('info', 'File uploaded successfully: ' . $uploaded_image);
                }
            } else {
                $uploaded_image = $existing_image_name; // No new file uploaded, use existing image
            }

            $this->GetData->updateCategory($uploaded_image, $id);

            $this->session->set_flashdata("success", "Category Details Updated Successfully.");
            redirect(base_url() . "admin/category");
        }
    }
    private function upload_category_image($path, $file_name, $input_name)
    {
        $config = [
            'upload_path' => $path,
            'allowed_types' => 'gif|jpg|png|jpeg',
            'file_name' => $file_name,
            'overwrite' => true,
        ];
        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        log_message('info', 'Attempting to upload file to path: ' . $path);
        log_message('info', 'File name: ' . $file_name);
        log_message('info', 'Input name: ' . $input_name);

        if (!$this->upload->do_upload($input_name)) {
            $error = $this->upload->display_errors();
            log_message('error', 'File upload failed: ' . $error);
            return ['error' => $error];
        } else {
            $file_name = $this->upload->data('file_name');
            log_message('info', 'File uploaded successfully: ' . $file_name);
            return ['file_name' => $file_name];
        }
    }
    public function createcategory()
    {
        if (!$this->session->userdata("login")) {
            redirect(base_url("admin/index"));
        }

        $data['viewpage'] = 'admin/createcategory';

        $this->form_validation->set_rules("name", "Category Name", "required");
        $this->form_validation->set_rules("brand", "Brand", "required");

        if ($this->form_validation->run() === false) {
            $this->load->view('admin/header', $data);
        } else {
            $config['upload_path'] = './assets/img/category/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $config['max_size'] = 2048; // 2MB
            $config['file_name'] = time() . '_' . $_FILES['userfile']['name'];

            $this->upload->initialize($config);

            if (!$this->upload->do_upload('userfile')) {
                $uploaded_image = 'noimage.png'; // Default image if upload fails
                $errors = $this->upload->display_errors();
                log_message('error', 'File upload error: ' . $errors);
            } else {
                $upload_data = $this->upload->data();
                $uploaded_image = $upload_data['file_name'];
            }

            $this->GetData->addCategory($uploaded_image);
            $this->session->set_flashdata("success", "Category has been created.");
            redirect(base_url() . "admin/category");
        }
    }

    public function testimonials()
    {
        // Check login
        if (!$this->session->userdata("login")) {
            redirect(base_url("admin/index"));
        }
        $data["viewpage"] = "admin/testimonials";

        $data["testimonials"] = $this->GetData->gettestimonials();
        $this->load->view("admin/header", $data);
    }

    public function addtestimonials()
    {
        // Check login
        if (!$this->session->userdata("login")) {
            redirect(base_url("admin/index"));
        }

        $data["viewpage"] = "admin/addtestimonials";

        $this->form_validation->set_rules("userfile", "userfile", "required");

        if ($this->form_validation->run() === false) {
            $this->load->view("admin/header", $data);
        } else {
            $this->GetData->addtestimonials();
            //Set Message
            $this->session->set_flashdata(
                "success",
                "Testimonials Content has been created."
            );
            redirect(base_url() . "admin/testimonials");
        }
    }

    public function gallery()
    {
        if (!$this->session->userdata("login")) {
            redirect(base_url("admin/index"));
        }

        $data['images'] = $this->GetData->getgallery();
        $data['viewpage'] = 'admin/gallery';

        // Set validation rule for the file input
        if (!empty($_FILES['userfile']['name'])) {
            $upload_path = FCPATH . "assets/img/gallery/";
            $file_name = $this->get_next_gallery_image_id() . ".png";
            $uploaded_image = $this->handle_gallery_file_upload($upload_path, $file_name, 'userfile');

            if ($uploaded_image) {
                // Save the image details to the database
                $this->GetData->addgallery($uploaded_image);
                $this->session->set_flashdata("success", "Gallery image has been uploaded successfully.");
                redirect(base_url() . "admin/gallery");
            } else {
                // Handle upload error
                $data['error'] = $this->upload->display_errors();
                $this->load->view('admin/header', $data);
            }
        } else {
            // If no file is uploaded, simply load the view
            $this->load->view('admin/header', $data);
        }
    }

    private function get_next_gallery_image_id()
    {
        // Check login
        if (!$this->session->userdata("login")) {
            redirect(base_url() . "index");
        }

        // Assuming you are using CodeIgniter's database library for database operations
        $query = $this->db->query("SELECT MAX(id) AS max_id FROM gallery");
        $row = $query->row();

        // Check if any row is returned
        if ($row) {
            // If there are existing rows, return the next ID
            return $row->max_id + 1;
        } else {
            // If no rows are returned (i.e., no existing images), start from 1
            return 1;
        }
    }

    private function handle_gallery_file_upload($path, $file_name, $input_name)
    {
        $config = [
            'upload_path' => $path,
            'allowed_types' => 'gif|jpg|png|jpeg',
            'file_name' => $file_name,
            'overwrite' => true,
        ];
        $this->upload->initialize($config);

        if (!$this->upload->do_upload($input_name)) {
            return $this->upload->display_errors(); // Return or log the error
        } else {
            return $this->upload->data('file_name');
        }
    }

    public function delete($id)
    {
        // Check login
        if (!$this->session->userdata("login")) {
            redirect(base_url() . "index");
        }

        $table = base64_decode($this->input->get("table"));
        $this->GetData->delete($id, $table);
        $this->session->set_flashdata(
            "Deleted",
            "Data has been deleted Successfully."
        );
        header("Location: " . $_SERVER["HTTP_REFERER"]);
    }

    public function settings()
    {
        if (!$this->session->userdata("login")) {
            redirect(base_url("admin/index"));
        }
        $data['company_data'] = $this->GetData->get_company_data();

        $data['viewpage'] = 'admin/settings';

        $this->form_validation->set_rules("image", "image", "required");

        if ($this->form_validation->run() === false) {
            $this->load->view("admin/header", $data);
        } else {
            $this->GetData->addgallery();
            //Set Message
            $this->session->set_flashdata(
                "success",
                "Image has been Updated."
            );
            redirect(base_url() . "admin/gallery");
        }
    }
    public function update()
    {
        $data = $this->input->post();

        // Check if a new logo is uploaded
        if (!empty($_FILES['logo']['name'])) {
            // Load the upload library if not already loaded
            $this->load->library('upload');

            // Set up upload config
            $config['upload_path'] = './assets/img/';
            $config['allowed_types'] = 'jpg|jpeg|png|gif';
            $config['file_name'] = 'logo_tmp'; // Temporary file name

            $this->upload->initialize($config);

            if ($this->upload->do_upload('logo')) {
                $uploadData = $this->upload->data();

                // Path to the uploaded temporary file
                $temp_file_path = $uploadData['full_path'];
                $png_file_path = './assets/img/logo.png'; // Final path to save as PNG

                // Convert the uploaded image to PNG
                $this->convert_to_png($temp_file_path, $png_file_path);

                // Remove the temporary file after conversion
                unlink($temp_file_path);

                // Set the new logo path in the data array
                $data['logo'] = 'assets/img/logo.png';
            } else {
                // Log the error for debugging
                $error = $this->upload->display_errors();
                log_message('error', 'File Upload Error: ' . $error);
                $data['logo'] = ''; // Handle the error or use a default value
            }
        }

        // Update company data in the database
        $this->GetData->update_company_data($data);

        // Set flash data for success message
        $this->session->set_flashdata("success", "Company settings updated.");

        // Redirect to settings page
        redirect('admin/settings');
    }

    // Function to convert image to PNG
    private function convert_to_png($source_path, $destination_path)
    {
        // Get image type
        $image_info = getimagesize($source_path);
        $image_type = $image_info[2];

        // Load the image based on its type
        switch ($image_type) {
            case IMAGETYPE_JPEG:
                $image = imagecreatefromjpeg($source_path);
                break;
            case IMAGETYPE_GIF:
                $image = imagecreatefromgif($source_path);
                break;
            case IMAGETYPE_PNG:
                $image = imagecreatefrompng($source_path);
                break;
            default:
                return false; // Unsupported image type
        }

        // Convert to PNG
        imagepng($image, $destination_path);
        imagedestroy($image); // Free memory

        return true;
    }
    public function website_banner()
    {
        if (!$this->session->userdata("login")) {
            redirect(base_url("admin/index"));
        }
        $data['banners'] = $this->GetData->getbanner();
        $data['viewpage'] = 'admin/website-banner';
        if (!empty($_FILES['userfile']['name'])) {
            $upload_path = FCPATH . "assets/img/banner/";
            $file_name = $this->get_next_banner_image_id() . ".png";
            $uploaded_image = $this->handle_gallery_file_upload($upload_path, $file_name, 'userfile');

            if ($uploaded_image) {
                // Save the image details to the database
                $this->GetData->addbanner($uploaded_image);
                $this->session->set_flashdata("success", "Banner image has been uploaded successfully.");
                redirect(base_url() . "admin/website-banner");
            } else {
                // Handle upload error
                $data['error'] = $this->upload->display_errors();
                $this->load->view('admin/header', $data);
            }
        } else {
            // If no file is uploaded, simply load the view
            $this->load->view("admin/header", $data);
        }
    }

    private function get_next_banner_image_id()
    {
        // Check login
        if (!$this->session->userdata("login")) {
            redirect(base_url() . "index");
        }

        // Assuming you are using CodeIgniter's database library for database operations
        $query = $this->db->query("SELECT MAX(id) AS max_id FROM banner");
        $row = $query->row();

        // Check if any row is returned
        if ($row) {
            // If there are existing rows, return the next ID
            return $row->max_id + 1;
        } else {
            // If no rows are returned (i.e., no existing images), start from 1
            return 1;
        }
    }


    public function brochure()
    {
        if (!$this->session->userdata("login")) {
            redirect(base_url("admin/index"));
        }

        $data['brochures'] = $this->GetData->getbrochure();
        $data['viewpage'] = 'admin/brochure';

        // Load form validation library
        $this->load->library('form_validation');

        // Set validation rules for 'title' and 'userfile'
        $this->form_validation->set_rules('title', 'title', 'required');
        $this->form_validation->set_rules('userfile', 'userfile', 'callback_file_check');

        if ($this->form_validation->run() == FALSE) {
            // Validation failed, load the view with errors
            $this->load->view('admin/header', $data);
        } else {
            // Validation passed, proceed with file upload
            $upload_path = FCPATH . "assets/";
            $file_name = $this->get_next_pdf_image_id() . ".pdf";
            $uploaded_image = $this->handle_pdf_file_upload($upload_path, $file_name, 'userfile');

            if ($uploaded_image) {
                // Save the brochure details to the database
                $this->GetData->addbrochure($uploaded_image, $this->input->post('title'));
                $this->session->set_flashdata("success", "Brochure has been uploaded successfully.");
                redirect(base_url() . "admin/brochure");
            } else {
                // Handle upload error
                $data['error'] = $this->upload->display_errors();
                $this->load->view('admin/header', $data);
            }
        }
    }
    public function file_check($str)
    {
        if (empty($_FILES['userfile']['name'])) {
            $this->form_validation->set_message('file_check', 'The {field} field is required.');
            return FALSE;
        } else {
            return TRUE;
        }
    }

    private function handle_pdf_file_upload($path, $file_name, $input_name)
    {
        $config = [
            'upload_path' => $path,
            'allowed_types' => 'pdf',
            'file_name' => $file_name,
            'overwrite' => true,
        ];
        $this->upload->initialize($config);

        if (!$this->upload->do_upload($input_name)) {
            return $this->upload->display_errors(); // Return or log the error
        } else {
            return $this->upload->data('file_name');
        }
    }

    private function get_next_pdf_image_id()
    {
        // Check login
        if (!$this->session->userdata("login")) {
            redirect(base_url() . "index");
        }

        // Assuming you are using CodeIgniter's database library for database operations
        $query = $this->db->query("SELECT MAX(id) AS max_id FROM brochure");
        $row = $query->row();

        // Check if any row is returned
        if ($row) {
            // If there are existing rows, return the next ID
            return $row->max_id + 1;
        } else {
            // If no rows are returned (i.e., no existing images), start from 1
            return 1;
        }
    }
}
