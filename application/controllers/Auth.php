<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller{

   public function __construct() {
        parent::__construct();
        $this->load->library('session');
        $this->load->helper('form');
        $this->load->library('form_validation');
        $this->load->database();   // <<--- ADD THIS
    }

    public function index(){
        // If already logged in, redirect to dashboard
       
        
        $this->load->view('auth/login');
    }

    public function login(){
        // If already logged in, redirect to dashboard
     
        if ($this->session->userdata('logged_in')) {
            $this->redirectToDashboard();
        }

        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == TRUE) {
            $email = $this->input->post('email');
            $pass  = md5($this->input->post('password'));

            $q = $this->db->get_where('users',[
                'email' => $email,
                'password' => $pass,
                'status' => 1
            ]);

            if($q->num_rows()){
                $u = $q->row();
                $this->session->set_userdata([
                    'user_id' => $u->id,
                    'name' => $u->name,
                    'email' => $u->email,
                    'role' => $u->role,
                    'logged_in' => true
                ]);

                $this->redirectToDashboard();

            } else {
                $this->session->set_flashdata('err','Invalid Email or Password');
                redirect('auth');
            }
        } else {
            // Show login page with validation errors
            $this->load->view('auth/login');
        }
    }

    public function register(){
        // If already logged in, redirect to dashboard
        

        // Load form validation library
        $this->load->library('form_validation');

        // Set validation rules
        $this->form_validation->set_rules('name', 'Full Name', 'required|trim|min_length[3]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');
        $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[password]');
        $this->form_validation->set_rules('role', 'Role', 'required|in_list[admin,reporter]');

        if ($this->form_validation->run() == TRUE) {
            // Prepare user data
            $user_data = array(
                'name' => $this->input->post('name'),
                'email' => $this->input->post('email'),
                'password' => md5($this->input->post('password')),
                'role' => $this->input->post('role'),
                'status' => 1, // Active by default
                'created_at' => date('Y-m-d H:i:s')
            );

            // Insert into database
            $this->db->insert('users', $user_data);

            // Get the newly created user
            $user_id = $this->db->insert_id();
            $user = $this->db->get_where('users', ['id' => $user_id])->row();

            // Auto login after registration
            $this->session->set_userdata([
                'user_id' => $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'role' => $user->role,
                'logged_in' => true
            ]);

            // Set success message
            $this->session->set_flashdata('success', 'Registration successful! Welcome to E-Paper Admin.');

            // Redirect to dashboard
            $this->redirectToDashboard();

        } else {
            // Load registration view with validation errors
            $this->load->view('auth/register');
        }
    }

    public function logout(){
        $this->session->sess_destroy();
        redirect('auth');
    }

    private function redirectToDashboard(){
       
        $role = $this->session->userdata('role');
        
      
        if($role == "admin") {
            redirect('admin/dashboard');
        } else {
            redirect('reporter/dashboard');
        }
    }
}