<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Reporter extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url','form']);
        $this->load->library(['session','form_validation']);
    }

    /* =======================
       REPORTER LIST (INDEX)
    ======================== */
    public function index() {

        $filters = $this->input->get();

        $this->db->select('r.*,
            COUNT(n.id) as articles_count,
            MAX(n.created_at) as last_article_date');
        $this->db->from('reporters r');
        $this->db->join('news n', 'n.reporter_id = r.id', 'left');
        $this->db->group_by('r.id');

        // Filters
        if (!empty($filters['reporter_id']))
            $this->db->where('r.id', $filters['reporter_id']);

        if (!empty($filters['state']))
            $this->db->where('r.state', $filters['state']);

        if (!empty($filters['city']))
            $this->db->where('r.city', $filters['city']);

        if (isset($filters['status']) && $filters['status'] !== '') 
            $this->db->where('r.status', (int)$filters['status']);



        if (!empty($filters['date_from']))
            $this->db->where('DATE(r.created_at) >=', $filters['date_from']);

        if (!empty($filters['date_to']))
            $this->db->where('DATE(r.created_at) <=', $filters['date_to']);

        $data['reporters'] = $this->db->get()->result_array();

        $data['states'] = $this->db->select('state')->group_by('state')->get('reporters')->result_array();
        $data['cities'] = $this->db->select('city')->group_by('city')->get('reporters')->result_array();
        $data['filters'] = $filters;

        $this->load->view('admin/header');
        $this->load->view('reporter/list', $data);
        $this->load->view('admin/footer');
    }

    /* =======================
       ADD REPORTER
    ======================== */
    public function create() {

        if ($this->input->post()) {

            $this->form_validation->set_rules('name','Name','required');
            $this->form_validation->set_rules('email','Email','required|valid_email|is_unique[reporters.email]');

            if ($this->form_validation->run()) {

                $data = [
                    'name' => $this->input->post('name'),
                    'email' => $this->input->post('email'),
                    'mobile' => $this->input->post('phone'),
                    'state' => $this->input->post('state'),
                    'city' => $this->input->post('city'),
                    'status' => 1,
                    'created_at' => date('Y-m-d H:i:s')
                ];

                $this->db->insert('reporters', $data);
                $this->session->set_flashdata('success','Reporter added successfully');
                redirect('reporter');
            }
        }

        $this->load->view('admin/header');
        $this->load->view('reporter/create');
        $this->load->view('admin/footer');
    }

    /* =======================
       VIEW REPORTER
    ======================== */
    public function view($id) {

        $data['reporter'] = $this->db->get_where('reporters',['id'=>$id])->row_array();

        if (!$data['reporter']) {
            show_404();
        }

        $data['articles'] = $this->db
            ->where('reporter_id',$id)
            ->get('news')
            ->result_array();

        $this->load->view('admin/header');
        $this->load->view('reporter/view', $data);
        $this->load->view('admin/footer');
    }

    /* =======================
       EDIT REPORTER
    ======================== */
    public function edit($id) {

        $data['reporter'] = $this->db->get_where('reporters',['id'=>$id])->row_array();

        if (!$data['reporter']) {
            show_404();
        }

        if ($this->input->post()) {

            $this->form_validation->set_rules('name','Name','required');

            if ($this->form_validation->run()) {

                $update = [
                    'name' => $this->input->post('name'),
                    'mobile' => $this->input->post('phone'),
                    'state' => $this->input->post('state'),
                    'city' => $this->input->post('city'),
                    'status' => $this->input->post('status')
                ];

                $this->db->where('id',$id)->update('reporters',$update);
                $this->session->set_flashdata('success','Reporter updated successfully');
                redirect('reporter');
            }
        }

        $this->load->view('admin/header');
        $this->load->view('reporter/edit', $data);
        $this->load->view('admin/footer');
    }

    /* =======================
       ASSIGN NEWS
    ======================== */
    public function assign_news($reporter_id = null) {

        if ($this->input->post()) {

            $data = [
                'reporter_id' => $this->input->post('reporter_id'),
                'title' => $this->input->post('title'),
                'content' => $this->input->post('content'),
                'created_at' => date('Y-m-d H:i:s')
            ];

            $this->db->insert('news', $data);
            $this->session->set_flashdata('success','News assigned successfully');
            redirect('reporter');
        }

        $data['reporters'] = $this->db->get('reporters')->result_array();
        $data['selected_reporter'] = $reporter_id;

        $this->load->view('admin/header');
        $this->load->view('reporter/assign_news', $data);
        $this->load->view('admin/footer');
    }

    /* =======================
       DELETE REPORTER
    ======================== */
    public function delete($id) {

        $this->db->delete('reporters',['id'=>$id]);
        $this->session->set_flashdata('success','Reporter deleted successfully');
        redirect('reporter');
    }

    /* =======================
       AJAX: GET CITIES
    ======================== */
    public function get_cities_by_state() {

        $state = $this->input->post('state');
        $cities = $this->db
            ->where('state',$state)
            ->group_by('city')
            ->get('reporters')
            ->result_array();

        echo json_encode($cities);
    }
}
