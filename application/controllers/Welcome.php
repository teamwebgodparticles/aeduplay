<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Welcome extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper("url", "form");
        $this->load->model("GetData");
    }

    public function index()
    {
        $categories = $this->GetData->getcategory();
        usort($categories, function ($a, $b) {
            return $a['sorting'] - $b['sorting'];
        });
        $data["categories"] = $categories;
        $data["products"] = $this->GetData->getproducts();
        $data["testimonials"] = $this->GetData->gettestimonials();
        $data["banners"] = $this->GetData->getbanner();
        $data["why"] = array(
            "Premium Quality Raw Material used in manufacturing",
            "Attractive colours resistant to intense weather conditions for a longer period",
            "Better durability and sturdiness ensures longer product life",
            "Smooth finishing thus enhancing the look of the product"
        );
        $data['contact_info'] = $this->GetData->get_contact_info();
        $data["view_page"] = "index";
        $this->load->view("welcome_message", $data);
    }
    public function about()
    {
        $data['contact_info'] = $this->GetData->get_contact_info();
        $data["categories"] = $this->GetData->getcategory();
        $data["title"] = "About us";
        $data["titledescripition"] = "Lorem ipsum dolor sit amet consectetur adipisicing.";
        $data["view_page"] = "about";
        $this->load->view("welcome_message", $data);
    }
    public function navshilp_products()
    {
        $data['contact_info'] = $this->GetData->get_contact_info();
        $categories = $this->GetData->getcategory();
        usort($categories, function ($a, $b) {
            return $a['sorting'] - $b['sorting'];
        });
        $data["categories"] = $categories;
        $data["title"] = "navshilp";
        $data["titledescription"] = "Lorem ipsum dolor sit amet consectetur adipisicing.";
        $data["view_page"] = "navshilp-products";

        $this->load->view("welcome_message", $data);
    }
    public function aeduplay_products()
    {
        $data['contact_info'] = $this->GetData->get_contact_info();
        $categories = $this->GetData->getcategory();
        usort($categories, function ($a, $b) {
            return $a['sorting'] - $b['sorting'];
        });
        $data["categories"] = $categories;
        $data["adeuplay"] = $this->GetData->getadeuplayimage();
        $data["title"] = "Aeduplay";
        $data["titledescripition"] = "Lorem ipsum dolor sit amet consectetur adipisicing.";
        $data["view_page"] = "aeduplay-products";
        $this->load->view("welcome_message", $data);
    }

    public function category($category_id)
    {
        $data['contact_info'] = $this->GetData->get_contact_info();
        $data["categories"] = $this->GetData->getcategory();
        $data["products"] = $this->GetData->get_products_by_category($category_id);
        $category = $this->GetData->getcategory_by_id($category_id);

        if ($category) {
            $data["title"] = $category['name'];
        } else {
            $data["title"] = "Category not found";
        }

        $data["category"] = $category;
        $data["titledescripition"] = "Lorem ipsum dolor sit amet consectetur adipisicing.";
        $data["view_page"] = "category-products";

        $this->load->view("welcome_message", $data);
    }
    public function product_details($productId)
    {
        $data['contact_info'] = $this->GetData->get_contact_info();
        $data["categories"] = $this->GetData->getcategory();
        $this->load->model('GetData');
        $data['product'] = $this->GetData->getProductById($productId);
        $data['title'] = '';
        $data['view_page'] = 'product-details';
        $this->load->view('welcome_message', $data);
    }
    public function gallery()
    {
        $data['contact_info'] = $this->GetData->get_contact_info();
        $data["categories"] = $this->GetData->getcategory();
        $data["gallery"] = $this->GetData->getgallery();
        $data["title"] = "Gallery";
        $data["titledescripition"] = "Lorem ipsum dolor sit amet consectetur adipisicing.";
        $data['view_page'] = 'gallery';
        $this->load->view('welcome_message', $data);
    }
    public function contact()
    {
        $data['contact_info'] = $this->GetData->get_contact_info();
        $data["categories"] = $this->GetData->getcategory();
        $data["title"] = "Reach Us";
        $data["titledescripition"] = "Lorem ipsum dolor sit amet consectetur adipisicing.";
        $data['view_page'] = 'contact';

        $this->form_validation->set_rules("fname", "fname", "required");
        $this->form_validation->set_rules("email", "email", "required");
        $this->form_validation->set_rules("number", "number", "required");

        if ($this->form_validation->run() === false) {

            $this->load->view('welcome_message', $data);
        } else {
            $this->GetData->contact();
            //Set Message
            $this->session->set_flashdata(
                "success",
                "Thank you for reaching out. Our team will contact you."
            );
            redirect(base_url() . "index");
        }
    }
    public function downloads()
    {
        $data['brochures'] = $this->GetData->getbrochure();
        $data['contact_info'] = $this->GetData->get_contact_info();
        $data["categories"] = $this->GetData->getcategory();
        $data["title"] = "Downloads";
        $data["titledescripition"] = "";
        $data['view_page'] = 'downloads';
        $this->load->view('welcome_message', $data);
    }
    public function quote()
    {
        $data["view_page"] = "index";

        $this->form_validation->set_rules("fname", "fname", "required");
        $this->form_validation->set_rules("email", "email", "required");
        $this->form_validation->set_rules("number", "number", "required");

        if ($this->form_validation->run() === false) {

            $this->load->view('welcome_message', $data);
        } else {
            $this->GetData->contact();
            //Set Message
            $this->session->set_flashdata(
                "success",
                "Thank you for reaching out. Our team will contact you."
            );
            redirect(base_url() . "index");
        }
    }
}