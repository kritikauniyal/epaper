<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Editor extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->helper('url');
        $this->load->library('session');
        
        // Check if user is logged in
        if (!$this->session->userdata('logged_in')) {
            redirect('login');
        }
    }

  public function index() {
    // Initialize filters array
    $filters = [];
    
    // Get filter values from GET request
    $filters['reporter_id'] = $this->input->get('reporter_id') ?? '';
    $filters['city'] = $this->input->get('city') ?? '';
    $filters['date'] = $this->input->get('date') ?? '';
    $filters['status'] = $this->input->get('status') ?? '';
    $filters['headline'] = $this->input->get('headline') ?? '';

    
    // Get page number from GET, default to 1
    $page = $this->input->get('page') ? (int)$this->input->get('page') : 1;
    if ($page < 1) $page = 1;
    
    // Items per page
    $per_page = 20;
    $offset = ($page - 1) * $per_page;
    
    // Build query for news
    $this->db->select('SQL_CALC_FOUND_ROWS news.*, reporters.name as reporter_name', false);
    $this->db->from('news');
    $this->db->join('reporters', 'reporters.id = news.reporter_id', 'left');
    
    // Apply filters
    if (!empty($filters['reporter_id'])) {
        $this->db->where('news.reporter_id', $filters['reporter_id']);
    }
    if (!empty($filters['city'])) {
        $this->db->where('news.city', $filters['city']);
    }
    if (!empty($filters['date'])) {
        $this->db->where('DATE(news.created_at)', $filters['date']);
    }
    if (isset($filters['status']) && $filters['status'] !== '') {
        $this->db->where('news.status', $filters['status']);
    }
    if (!empty($filters['headline'])) {
        $this->db->where('news.title', $filters['headline']);
    }
    
    // Order by
    $this->db->order_by('news.created_at', 'DESC');
    
    // Apply pagination
    $this->db->limit($per_page, $offset);
    
    $query = $this->db->get();
    $list = $query->result_array();
    
    // Get total count
    $total_query = $this->db->query("SELECT FOUND_ROWS() as total");
    $total_row = $total_query->row();
    $total_records = $total_row->total;
    $total_pages = ceil($total_records / $per_page);
    
    // Get unique cities for filter dropdown
    $cities_query = $this->db->select('DISTINCT(city)')->from('reporters')->where('city !=', '')->order_by('city', 'ASC')->get();
    $cities = $cities_query->result_array();
    
    // Get reporters for filter dropdown
    $reporters = $this->db->select('id, name')->from('reporters')->order_by('name', 'ASC')->get()->result_array();
    
    // Get headlines for filter dropdown - include reporter_id for modal filtering
    $headlines = $this->db
        ->select('news.id, news.title, news.reporter_id, news.content, news.image, reporters.name as reporter_name, news.city')
        ->from('news')
        ->join('reporters', 'reporters.id = news.reporter_id', 'left')
        ->where('news.title !=', '')
        ->order_by('news.title', 'ASC')
        ->get()
        ->result_array();

    // Prepare data for view
    $data = [
        'page_title' => 'E-Paper Editor',
        'list' => $list,
        'filters' => $filters,
        'page' => $page,
        'total_pages' => $total_pages,
        'total_records' => $total_records,
        'cities' => $cities,
        'reporters' => $reporters,
        'headlines' => $headlines
    ];
    
    // Load views
    $this->load->view('admin/header');
    $this->load->view('editor/list', $data);
    $this->load->view('admin/footer');
}
    
    // Alternative method if you're getting $list as an object instead of array
    public function index_alternative() {
        // Initialize filters array
        $filters = [];
        
        // Get filter values from GET request
        $filters['reporter_id'] = $this->input->get('reporter_id') ?? '';
        $filters['city'] = $this->input->get('city') ?? '';
        $filters['date'] = $this->input->get('date') ?? '';
        $filters['status'] = $this->input->get('status') ?? '';
        
        // Get page number from GET, default to 1
        $page = $this->input->get('page') ? (int)$this->input->get('page') : 1;
        if ($page < 1) $page = 1;
        
        // Items per page
        $per_page = 20;
        $offset = ($page - 1) * $per_page;
        
        // Build query for news
        $this->db->select('SQL_CALC_FOUND_ROWS news.*, reporters.name as reporter_name', false);
        $this->db->from('news');
        $this->db->join('reporters', 'reporters.id = news.reporter_id', 'left');
        
        // Apply filters
        if (!empty($filters['reporter_id'])) {
            $this->db->where('news.reporter_id', $filters['reporter_id']);
        }
        if (!empty($filters['city'])) {
            $this->db->where('news.city', $filters['city']);
        }
        if (!empty($filters['date'])) {
            $this->db->where('DATE(news.created_at)', $filters['date']);
        }
        if (isset($filters['status']) && $filters['status'] !== '') {
            $this->db->where('news.status', $filters['status']);
        }
        
        // Order by
        $this->db->order_by('news.created_at', 'DESC');
        
        // Apply pagination
        $this->db->limit($per_page, $offset);
        
        $query = $this->db->get();
        $list = $query->result(); // This returns objects
        
        // Get total count
        $total_query = $this->db->query("SELECT FOUND_ROWS() as total");
        $total_row = $total_query->row();
        $total_records = $total_row->total;
        $total_pages = ceil($total_records / $per_page);
        
        // Get unique cities for filter dropdown
        $cities_query = $this->db->select('DISTINCT(city)')->from('news')->where('city !=', '')->order_by('city', 'ASC')->get();
        $cities = $cities_query->result_array();
        
        // Get reporters for filter dropdown
        $reporters = $this->db->select('id, name')->from('reporters')->order_by('name', 'ASC')->get()->result_array();
        
        // Prepare data for view
        $data = [
            'page_title' => 'E-Paper Editor',
            'list' => $list, // This is now an array of objects
            'filters' => $filters,
            'page' => $page,
            'total_pages' => $total_pages,
            'total_records' => $total_records,
            'cities' => $cities,
            'reporters' => $reporters
        ];
        
        // Load views
        $this->load->view('admin/header', );
        $this->load->view('editor/list', $data);
        $this->load->view('admin/footer');
    }
    
    // If you need to debug, add this method temporarily
    public function debug() {
        echo "<pre>";
        echo "GET Parameters:\n";
        print_r($_GET);
        echo "\n\nPOST Parameters:\n";
        print_r($_POST);
        echo "\n\nSession Data:\n";
        print_r($this->session->userdata());
        echo "</pre>";
    }

public function download_pdf()
{
    $this->load->library('pdf');
    $this->load->database(); // IMPORTANT

    // 🔥 Example: news table se data
    $news = $this->db
        ->order_by('id', 'DESC')
        ->limit(1)
        ->get('news')
        ->row_array();

    $side_news = $this->db
        ->order_by('id', 'DESC')
        ->limit(3, 1)
        ->get('news')
        ->result_array();

    $bottom_news = $this->db
        ->order_by('id', 'DESC')
        ->limit(3, 4)
        ->get('news')
        ->result_array();
        


    $data = [
        'main_title'   => $news['title'],
        'main_content' => $news['content'],
        'main_image'   => base_url('uploads/news/' . $news['image']),
        'side_news'    => $side_news,
        'bottom_news'  => $bottom_news,
        'date'         => date('d F Y')
    ];

    $html = $this->load->view('editor/epaper_print', $data, true);

    $dompdf = $this->pdf->create();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    $dompdf->stream(
        'news-granth-' . date('d-m-Y') . '.pdf',
        ['Attachment' => true]
    );
}


}