<?php
class GetData extends CI_Model
{
    public function getproducts($id = false, $limit = false, $offset = false)
    {
        $this->load->database();

        if ($limit) {
            $this->db->limit($limit, $offset);
        }

        $this->db->select('products.*, category.name as category_name');
        $this->db->from('products');
        $this->db->join('category', 'products.category_id = category.id', 'left');

        if ($id === false) {
            $query = $this->db->get();
            return $query->result_array();
        }

        $this->db->where('products.id', $id);
        $query = $this->db->get();
        return $query->row_array();
    }

    public function get_products_by_category($category_id)
    {
        $this->load->database();
        $this->db->where('category_id', $category_id);
        return $this->db->get("products")->result_array();
    }
    public function getProductById($id)
    {
        $this->db->where('id', $id);
        return $this->db->get('products')->row_array();
    }


    public function updateproduct($uploaded_image)
    {
        $this->load->database();
        $data = [
            "product_name" => $this->input->post("product_name"),
            "sku" => $this->input->post("sku"),
            "description" => $this->input->post("description"),
            "features" => $this->input->post("features"),
            "color" => $this->input->post("color"),
            "material" => $this->input->post("material"),
            "type" => $this->input->post("type"),
            "sizes" => $this->input->post("sizes"),
            "product_image" => $uploaded_image,
        ];
        $this->db->where("id", $this->input->post("id"));
        return $this->db->update("products", $data);
    }

    public function createproduct($uploaded_image)
    {
        $this->load->database();

        $data = [
            "category_id" => $this->input->post("category_id"),
            "product_name" => $this->input->post("product_name"),
            "sku" => $this->input->post("sku"),
            "specification" => $this->input->post("specification"),
            "description" => $this->input->post("description"),
            "features" => $this->input->post("features"),
            "color" => $this->input->post("color"),
            "material" => $this->input->post("material"),
            "type" => $this->input->post("type"),
            "sizes" => $this->input->post("sizes"),
            "product_image" => $uploaded_image,
        ];
        return $this->db->insert("products", $data);
    }

    public function getcategory_by_id($category_id)
    {
        $this->db->where('id', $category_id);
        $query = $this->db->get('category');
        return $query->row_array(); // Assuming it returns a single row
    }
    public function getcategory($id = false, $limit = false, $offset = false)
    {
        $this->load->database();
        if ($limit) {
            $this->db->limit($limit, $offset);
        }

        if ($id === false) {
            $query = $this->db->get("category");
            return $query->result_array();
        }

        $query = $this->db->get_where("category", ["id" => $id]);
        return $query->row_array();
    }

    public function getCategoryById($id)
    {
        $this->db->where('id', $id);
        return $this->db->get('category')->row_array();
    }

    public function updateCategory($uploaded_image)
    {
        $this->load->database();
        $data = [
            "name" => $this->input->post("name"),
            "brand" => $this->input->post("brand"),
            "category_image" => $uploaded_image,
        ];
        $this->db->where("id", $this->input->post("id"));
        return $this->db->update("category", $data);
    }

    public function addCategory($uploaded_image)
    {
        $this->load->database();
        $data = [
            "name" => $this->input->post("name"),
            "brand" => $this->input->post("brand"),
            "category_image" => $uploaded_image,
        ];
        return $this->db->insert("category", $data);
    }

    public function gettestimonials()
    {
        $this->load->database();
        return $this->db->get("testimonials")->result_array();
    }
    public function getbanner()
    {
        $this->load->database();
        return $this->db->get("banner")->result_array();
    }
    public function addbanner($uploaded_image)
    {
        $this->load->database();
        $data = [
            "image" => $uploaded_image,
        ];
        return $this->db->insert("banner", $data);
    }




    public function addtestimonials()
    {
        $this->load->database();
        $data = [

            "testimonial" => $this->input->post("testimonial"),
            "company" => $this->input->post("company"),
        ];
        return $this->db->insert("testimonials", $data);
    }

    public function getgallery()
    {
        $query = $this->db->get('gallery');
        return $query->result_array();
    }

    public function addgallery($uploaded_image)
    {
        $this->load->database();
        $data = [
            "image" => $uploaded_image,
        ];
        return $this->db->insert("gallery", $data);
    }



    public function getadeuplayimage()
    {
        $query = $this->db->get('aeduplay-image');
        return $query->result_array();
    }

    public function get_recent_users()
    {
        $this->db->order_by('created_at', 'desc');
        $this->db->limit(5);
        $query = $this->db->get('products');
        return $query->result_array();
    }

    public function getImages()
    {
        $query = $this->db->get('gallery');
        return $query->result_array();
    }

    public function adminLogin($email, $encrypt_password)
    {
        $this->load->database();
        //Validate
        $this->db->where("email", $email);
        $this->db->where("password", $encrypt_password);

        $result = $this->db->get("user");

        if ($result->num_rows() == 1) {
            return $result->row(0);
        } else {
            return false;
        }
    }

    public function getProductCount()
    {
        return $this->db->count_all('products');
    }

    public function getCategoryCount()
    {
        return $this->db->count_all('category');
    }

    public function getTestimonialCount()
    {
        return $this->db->count_all('testimonials');
    }

    public function getGalleryCount()
    {
        return $this->db->count_all('gallery');
    }

    public function getcontacts()
    {
        $query = $this->db->get('contacts');
        return $query->result_array();
    }

    public function contact()
    {
        $this->load->database();
        $data = [
            "firstname" => $this->input->post("fname"),
            "lastname" => $this->input->post("lname"),
            "email" => $this->input->post("email"),
            "number" => $this->input->post("number"),
            "message" => $this->input->post("message"),
        ];
        return $this->db->insert("contacts", $data);
    }

    public function delete($id, $table)
    {
        $this->load->database();
        $this->db->where("id", $id);
        $this->db->delete($table);
        return true;
    }

    public function get_company_data()
    {
        $query = $this->db->get('company');
        return $query->result();
    }
    public function get_contact_info()
    {
        $this->db->where('heading', 'Phone');
        $query_phone = $this->db->get('company');
        $phone = $query_phone->row()->content;

        $this->db->where('heading', 'email');
        $query_email = $this->db->get('company');
        $email = $query_email->row()->content;

        $this->db->where('heading', 'landline');
        $query_landline = $this->db->get('company');
        $landline = $query_landline->row()->content;

        $this->db->where('heading', 'address');
        $query_address = $this->db->get('company');
        $address = $query_address->row()->content;

        $this->db->where('heading', 'facebook');
        $query_facebook = $this->db->get('company');
        $facebook = $query_facebook->row()->content;

        $this->db->where('heading', 'instagram');
        $query_instagram = $this->db->get('company');
        $instagram = $query_instagram->row()->content;

        $this->db->where('heading', 'youtube');
        $query_youtube = $this->db->get('company');
        $youtube = $query_youtube->row()->content;

        return array(
            'phone' => $phone,
            'email' => $email,
            'landline' => $landline,
            'address' => $address,
            'facebook' => $facebook,
            'instagram' => $instagram,
            'youtube' => $youtube
        );
    }

    public function update_company_data($data)
    {
        $this->load->database();

        foreach ($data as $heading => $content) {
            $this->db->where('LOWER(heading)', strtolower($heading));
            if (!$this->db->update('company', array('content' => $content))) {
                // Log the error
                $error = $this->db->error();
                log_message('error', 'Database Update Error: ' . $error['message']);
            }
        }
    }

    public function getbrochure()
    {
        $query = $this->db->get('brochure');
        return $query->result_array();
    }

    public function addbrochure($file_name, $title)
    {
        $data = array(
            'brochure' => $file_name,
            'title' => $title,
        );
        return $this->db->insert('brochure', $data);
    }

}