<?php
class Reporter extends CI_Controller {

    public function submit() {
        $this->load->view('reporter/submit_news');
    }

    public function save_news() {
        $data = [
            'reporter_id' => $this->session->userdata('id'),
            'title' => $this->input->post('title'),
            'content' => $this->input->post('content'),
            'image' => $this->upload_image(),
        ];
        $this->db->insert('news', $data);
        redirect('reporter/my_news');
    }
}

