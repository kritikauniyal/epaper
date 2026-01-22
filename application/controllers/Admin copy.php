<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

   public function __construct(){
      parent::__construct();
      $this->load->database();
      $this->load->helper('url');
   }

   public function dashboard(){
      $this->load->view('admin/dashboard');
   }

   // SAVE REPORTER
   public function saveReporter(){
       $data = array(
          "name"=>$this->input->post('name'),
          "mobile"=>$this->input->post('mobile'),
          "email"=>$this->input->post('email'),
          "aadhar"=>$this->input->post('aadhar'),
          "state"=>$this->input->post('state'),
          "city"=>$this->input->post('city'),
          "designation"=>$this->input->post('designation'),
          "address"=>$this->input->post('address')
       );

       $this->db->insert("reporters",$data);

       echo "Reporter Saved Successfully";
   }

   // SAVE PAGE FIELD CONTENT
   public function saveField(){

        $data = array(
            "date"      => $this->input->post("date"),
            "state"     => $this->input->post("state"),
            "city"      => $this->input->post("city"),
            "page_no"   => $this->input->post("page"),
            "field_id"  => $this->input->post("field"),
            "title"     => $this->input->post("title"),
            "category"  => $this->input->post("category"),
            "reporter"  => $this->input->post("reporter"),
            "content"   => $this->input->post("content"),
            "image"     => $this->input->post("image")
        );

        // delete old field then insert new
        $this->db->where("date",$data['date']);
        $this->db->where("page_no",$data['page_no']);
        $this->db->where("field_id",$data['field_id']);
        $this->db->delete("pages");

        $this->db->insert("pages",$data);

        echo "Field Saved Successfully";
   }

   // LOAD SAVED PAGE DATA
   public function loadFields(){

        $date  = $this->input->post("date");
        $state = $this->input->post("state");
        $city  = $this->input->post("city");
        $page  = $this->input->post("page");

        $query = $this->db->get_where("pages",[
            "date"=>$date,
            "state"=>$state,
            "city"=>$city,
            "page_no"=>$page
        ]);

        echo json_encode($query->result());
   }

}
