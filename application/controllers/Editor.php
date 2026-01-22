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
            $this->db->like('news.title', $filters['headline']);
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
        
        // Get headlines for filter dropdown
        $headlines = $this->db
            ->select('news.id, news.title, news.reporter_id, news.content, news.image, reporters.name as reporter_name, news.city')
            ->from('news')
            ->join('reporters', 'reporters.id = news.reporter_id', 'left')
            ->where('news.title !=', '')
            ->order_by('news.title', 'ASC')
            ->get()
            ->result_array();
        
        // Get news articles for the current page (for ePaper editor)
        $pageNews = $this->db
            ->where('page_number', $page)
            ->get('news')
            ->result_array();
        
        // Get all images for gallery
        $galleryImages = $this->db
            ->select('id, image, title, ')
            ->from('news')
            ->where('image !=', '')
            ->where('image IS NOT NULL')
            ->order_by('created_at', 'DESC')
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
            'headlines' => $headlines,
            'pageNews' => $pageNews,
            'galleryImages' => $galleryImages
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
public function save_layout() {
    $this->load->helper('security');
    
    $page = $this->input->post('page');
    $layout = json_decode($this->input->post('layout'), true);
    
    // Delete existing layout for this page
    $this->db->where('page_number', $page)->delete('epaper_layouts');
    
    // Save new layout
    foreach ($layout as $zone => $items) {
        foreach ($items as $index => $item) {
            $layoutData = [
                'page_number' => $page,
                'zone_id' => $zone,
                'item_id' => $item['id'] ?? 0,
                'item_type' => $item['type'] ?? 'news',
                'position' => $index,
                'styles' => json_encode($item['styles'] ?? [])
            ];
            $this->db->insert('epaper_layouts', $layoutData);
        }
    }
    
    echo json_encode(['status' => 'success', 'message' => 'Layout saved']);
}

public function load_theme() {
    $this->load->library('form_validation');
    
    $page = $this->input->post('page');
    $user_id = $this->input->post('user_id');
    
    // Validate inputs
    if (empty($page) || empty($user_id)) {
        echo "Invalid request";
        return;
    }
    
    // Load theme file based on page parameter
    $theme_path = APPPATH . 'views/editor/themes/' . $page;
    
    if (file_exists($theme_path)) {
        $data = [
            'user_id' => $user_id,
            'base_url' => base_url()
        ];
        
        $this->load->view('editor/themes/' . $page, $data);
    } else {
        echo "Theme not found";
    }
}

// public function save_draft() {
//     $this->load->library('form_validation');
    
//     $this->form_validation->set_rules('ty', 'Type', 'required');
//     $this->form_validation->set_rules('tid', 'Theme ID', 'required');
//     $this->form_validation->set_rules('pid', 'Page ID', 'required');
    
//     if ($this->form_validation->run() === FALSE) {
//         echo json_encode(['status' => 'error', 'message' => validation_errors()]);
//         return;
//     }
    
//     $ty = $this->input->post('ty');
//     $tid = $this->input->post('tid');
//     $pid = $this->input->post('pid');
//     $tc = $this->input->post('tc');
//     $adapter = $this->input->post('adapter');
//     $uid = $this->input->post('uid');
//     $e_name = $this->input->post('e_name', true);
    
//     // Save to database
//     $data = [
//         'type' => $ty,
//         'theme_id' => $tid,
//         'page_id' => $pid,
//         'content' => $tc,
//         'adapter' => $adapter,
//         'user_id' => $uid,
//         'e_name' => $e_name,
//         'created_at' => date('Y-m-d H:i:s')
//     ];
    
//     $this->db->insert('drafts', $data);
    
//     if ($this->db->affected_rows() > 0) {
//         echo json_encode(['status' => 'success', 'message' => 'Draft saved']);
//     } else {
//         echo json_encode(['status' => 'error', 'message' => 'Failed to save draft']);
//     }
// }

public function pc_view()
    {
        
          $this->load->view('admin/header');
        $this->load->view('editor/pc_view');
        $this->load->view('admin/footer');
    }
    public function pc_popup_bottom()
    {
        
        $this->load->view('editor/pc_popup_bottom');
    }
public function popup() {
        $ty1 = $this->input->get('ty1');
        $ty2 = $this->input->get('ty2');
        
        // Your popup logic here
        $this->load->view('editor/pc_popup', array(
            'ty1' => $ty1,
            'ty2' => $ty2
        ));
    }
    
    public function popup_bottom() {
        $ty1 = $this->input->get('ty1');
        $ty2 = $this->input->get('ty2');
        $ty3 = $this->input->get('ty3');
        
        $this->load->view('pc_popup_bottom', array(
            'ty1' => $ty1,
            'ty2' => $ty2,
            'ty3' => $ty3 ? json_decode($ty3, true) : array()
        ));
    }
    
    public function allepaper() {
        $this->load->view('editor/pc_allepaper');
    }
    
    public function pages() {
        $ep_id = $this->input->get('ep_id');
        $p_id = $this->input->get('p_id');
        $uid = $this->get_user_uid();

        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');

        $pages = [];
        if (!empty($ep_id) && !empty($uid)) {
            $this->ensure_initial_page($ep_id, $uid);
            $pages = $this->db
                ->where('theme_id', $ep_id)
                ->where('user_uid', $uid)
                ->where('status !=', 'deleted')
                ->order_by('created_at', 'ASC')
                ->order_by('page_id', 'ASC')
                ->get('editor_drafts')
                ->result_array();
        }

        $this->load->view('editor/pages', array(
            'ep_id' => $ep_id,
            'p_id' => $p_id,
            'pages' => $pages
        ));
    }

    public function page_delete()
    {
        $pid = $this->input->get('pid');
        $ep_id = $this->input->get('ep_id');
        $uid = $this->get_user_uid();

        if (empty($pid)) {
            echo json_encode(['status' => 'error', 'message' => 'Missing page id']);
            return;
        }

        $this->db->where('page_id', $pid);
        if (!empty($ep_id)) {
            $this->db->where('theme_id', $ep_id);
        }
        if (!empty($uid)) {
            $this->db->where('user_uid', $uid);
        }

        $this->db->delete('editor_drafts');

        echo json_encode(['status' => 'success', 'page_id' => $pid]);
    }

    public function fetch_icon()
    {
        $file = $this->input->get('file', true);
        if (empty($file)) {
            echo json_encode(['status' => 'error', 'message' => 'Missing file']);
            return;
        }

        $file = basename(rawurldecode($file));
        $name = pathinfo($file, PATHINFO_FILENAME);
        $ext = pathinfo($file, PATHINFO_EXTENSION);
        $extLower = strtolower($ext);
        $allowed = ['jpg', 'jpeg', 'png'];
        if (!in_array($extLower, $allowed, true)) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid extension']);
            return;
        }

        $destDir = FCPATH . 'uploads/icon/';
        if (!is_dir($destDir)) {
            mkdir($destDir, 0777, true);
        }
        $destPath = $destDir . $file;

        if (!file_exists($destPath)) {
            $candidates = array_values(array_unique([
                $file,
                $name . '.' . $extLower,
                strtolower($name) . '.' . $extLower,
            ]));
            $dirs = ['img1', 'img2', 'img3', 'img4', 'img5', 'img'];
            $context = stream_context_create(['http' => ['timeout' => 8]]);
            $data = false;
            foreach ($dirs as $dir) {
                foreach ($candidates as $candidate) {
                    $remote = 'https://create.epaperdesigner.in/' . $dir . '/' . $candidate;
                    $data = @file_get_contents($remote, false, $context);
                    if ($data !== false) {
                        break 2;
                    }
                }
            }
            if ($data === false) {
                echo json_encode(['status' => 'error', 'message' => 'Remote not found']);
                return;
            }
            file_put_contents($destPath, $data);
        }

        echo json_encode(['status' => 'ok', 'url' => base_url('uploads/icon/' . $file)]);
    }
    
   public function preview()
{
    $ep_id = $this->input->get('ep_id');
    $uid   = $this->get_user_uid();
    $v     = $this->input->get('v');
    $app   = $this->input->get('app');
    $pid   = $this->input->get('pid');

    $drafts = [];

    if (!empty($ep_id) && !empty($uid)) {
        $this->ensure_initial_page($ep_id, $uid);

        // Subquery: latest updated row per page_id
        $subQuery = "
            SELECT page_id, MAX(updated_at) AS last_update
            FROM editor_drafts
            WHERE theme_id = ".$this->db->escape($ep_id)."
              AND user_uid = ".$this->db->escape($uid)."
              AND status = 'draft'
            GROUP BY page_id
        ";

        $this->db->select('d.*')
                 ->from('editor_drafts d')
                 ->join("($subQuery) x",
                        'd.page_id = x.page_id AND d.updated_at = x.last_update',
                        'inner')
                 ->order_by('d.page_id', 'ASC');

        // Optional: preview single page
        if (!empty($pid)) {
            $this->db->where('d.page_id', $pid);
        }

        $drafts = $this->db->get()->result_array();
    }

    $this->load->view('editor/preview', [
        'ep_id'  => $ep_id,
        'uid'    => $uid,
        'v'      => $v,
        'app'    => $app,
        'pid'    => $pid,
        'drafts' => $drafts
    ]);
}


    public function load_draft_content() {
        $tid = $this->input->get('tid', true);
        $pid = $this->input->get('pid', true);
    $uid = $this->get_user_uid();
        $type = $this->input->get('type', true);

        if (empty($tid) || empty($pid) || empty($uid)) {
            show_error('Invalid request', 400);
        }

        $draft = $this->db
            ->where('theme_id', $tid)
            ->where('page_id', $pid)
            ->where('user_uid', $uid)
            ->get('editor_drafts')
            ->row_array();

        if (!$draft) {
            echo '';
            return;
        }

        if ($type === 'adapter') {
            echo $draft['adapter'];
            return;
        }

        echo $draft['theme_html'];
    }
      public function pc_popup() {
        $this->load->view('editor/pc_popup');
    }
     public function sub_header_8()
    {
        $data = [
            'head_img' => $this->input->get('head_img'),
            'mb'       => $this->input->get('mb'),
            'email'    => $this->input->get('email'),
            'web'      => $this->input->get('web'),
            'logo'     => $this->input->get('logo'),
            'rni'      => $this->input->get('rni'),
            'n_name'   => $this->input->get('n_name'),
        ];

        $this->load->view('editor/header/sub_header_8', $data);
    }
// application/controllers/Editor.php
public function header($page = 't_header_5')
{
    // Check if the view file exists
    $view_file = 'editor/header/' . $page;
    
    if (!file_exists(APPPATH . 'views/' . $view_file . '.php')) {
        show_404();
    }
    
    $data = [
        'head_img' => $this->input->get('head_img'),
        'mb'       => $this->input->get('mb'),
        'email'    => $this->input->get('email'),
        'web'      => $this->input->get('web'),
        'logo'     => $this->input->get('logo'),
        'rni'      => $this->input->get('rni'),
        'n_name'   => $this->input->get('n_name'),
    ];

    $this->load->view($view_file, $data);
}
 public function t_header_5()
    {
        $data = [
            'head_img' => $this->input->get('head_img'),
            'mb'       => $this->input->get('mb'),
            'email'    => $this->input->get('email'),
            'web'      => $this->input->get('web'),
            'logo'     => $this->input->get('logo'),
            'rni'      => $this->input->get('rni'),
            'n_name'   => $this->input->get('n_name'),
        ];

        $this->load->view('editor/header/t_header_5', $data);
    }
    public function t_header_6()
    {
        $data = [
            'head_img' => $this->input->get('head_img'),
            'mb'       => $this->input->get('mb'),
            'email'    => $this->input->get('email'),
            'web'      => $this->input->get('web'),
            'logo'     => $this->input->get('logo'),
            'rni'      => $this->input->get('rni'),
            'n_name'   => $this->input->get('n_name'),
        ];

        $this->load->view('editor/header/t_header_6', $data);
    }
    public function t_header_7()
    {
        $data = [
            'head_img' => $this->input->get('head_img'),
            'mb'       => $this->input->get('mb'),
            'email'    => $this->input->get('email'),
            'web'      => $this->input->get('web'),
            'logo'     => $this->input->get('logo'),
            'rni'      => $this->input->get('rni'),
            'n_name'   => $this->input->get('n_name'),
        ];

        $this->load->view('editor/header/t_header_7', $data);
    }
    public function t_header_8()
    {
        $data = [
            'head_img' => $this->input->get('head_img'),
            'mb'       => $this->input->get('mb'),
            'email'    => $this->input->get('email'),
            'web'      => $this->input->get('web'),
            'logo'     => $this->input->get('logo'),
            'rni'      => $this->input->get('rni'),
            'n_name'   => $this->input->get('n_name'),
        ];

        $this->load->view('editor/header/t_header_8', $data);
    }
    public function t_header_10()
    {
        $data = [
            'head_img' => $this->input->get('head_img'),
            'mb'       => $this->input->get('mb'),
            'email'    => $this->input->get('email'),
            'web'      => $this->input->get('web'),
            'logo'     => $this->input->get('logo'),
            'rni'      => $this->input->get('rni'),
            'n_name'   => $this->input->get('n_name'),
        ];

        $this->load->view('editor/header/t_header_10', $data);
    }
    public function pc_news_cate(){
        $this->load->view('editor/pc_news_cate');
    }
    public function t_header_11()
    {
        $data = [
            'head_img' => $this->input->get('head_img'),
            'mb'       => $this->input->get('mb'),
            'email'    => $this->input->get('email'),
            'web'      => $this->input->get('web'),
            'logo'     => $this->input->get('logo'),
            'rni'      => $this->input->get('rni'),
            'n_name'   => $this->input->get('n_name'),
        ];

        $this->load->view('editor/header/t_header_11', $data);
    }
    public function t_header_12()
    {
        $data = [
            'head_img' => $this->input->get('head_img'),
            'mb'       => $this->input->get('mb'),
            'email'    => $this->input->get('email'),
            'web'      => $this->input->get('web'),
            'logo'     => $this->input->get('logo'),
            'rni'      => $this->input->get('rni'),
            'n_name'   => $this->input->get('n_name'),
        ];

        $this->load->view('editor/header/t_header_12', $data);
    }
    public function t_header_14()
    {
        $data = [
            'head_img' => $this->input->get('head_img'),
            'mb'       => $this->input->get('mb'),
            'email'    => $this->input->get('email'),
            'web'      => $this->input->get('web'),
            'logo'     => $this->input->get('logo'),
            'rni'      => $this->input->get('rni'),
            'n_name'   => $this->input->get('n_name'),
        ];

        $this->load->view('editor/header/t_header_14', $data);
    }
    public function t_header_15()
    {
        $data = [
            'head_img' => $this->input->get('head_img'),
            'mb'       => $this->input->get('mb'),
            'email'    => $this->input->get('email'),
            'web'      => $this->input->get('web'),
            'logo'     => $this->input->get('logo'),
            'rni'      => $this->input->get('rni'),
            'n_name'   => $this->input->get('n_name'),
        ];

        $this->load->view('editor/header/t_header_15', $data);
    }
     public function t_header_16()
    {
        $data = [
            'head_img' => $this->input->get('head_img'),
            'mb'       => $this->input->get('mb'),
            'email'    => $this->input->get('email'),
            'web'      => $this->input->get('web'),
            'logo'     => $this->input->get('logo'),
            'rni'      => $this->input->get('rni'),
            'n_name'   => $this->input->get('n_name'),
        ];

        $this->load->view('editor/header/t_header_16', $data);
    }
     public function t_header_17()
    {
        $data = [
            'head_img' => $this->input->get('head_img'),
            'mb'       => $this->input->get('mb'),
            'email'    => $this->input->get('email'),
            'web'      => $this->input->get('web'),
            'logo'     => $this->input->get('logo'),
            'rni'      => $this->input->get('rni'),
            'n_name'   => $this->input->get('n_name'),
        ];

        $this->load->view('editor/header/t_header_17', $data);
    }
     public function t_header_18()
    {
        $data = [
            'head_img' => $this->input->get('head_img'),
            'mb'       => $this->input->get('mb'),
            'email'    => $this->input->get('email'),
            'web'      => $this->input->get('web'),
            'logo'     => $this->input->get('logo'),
            'rni'      => $this->input->get('rni'),
            'n_name'   => $this->input->get('n_name'),
        ];

        $this->load->view('editor/header/t_header_18', $data);
    }
     public function t_header_19()
    {
        $data = [
            'head_img' => $this->input->get('head_img'),
            'mb'       => $this->input->get('mb'),
            'email'    => $this->input->get('email'),
            'web'      => $this->input->get('web'),
            'logo'     => $this->input->get('logo'),
            'rni'      => $this->input->get('rni'),
            'n_name'   => $this->input->get('n_name'),
        ];

        $this->load->view('editor/header/t_header_19', $data);
    }
     public function t_header_20()
    {
        $data = [
            'head_img' => $this->input->get('head_img'),
            'mb'       => $this->input->get('mb'),
            'email'    => $this->input->get('email'),
            'web'      => $this->input->get('web'),
            'logo'     => $this->input->get('logo'),
            'rni'      => $this->input->get('rni'),
            'n_name'   => $this->input->get('n_name'),
        ];

        $this->load->view('editor/header/t_header_20', $data);
    }
     public function t_header_21()
    {
        $data = [
            'head_img' => $this->input->get('head_img'),
            'mb'       => $this->input->get('mb'),
            'email'    => $this->input->get('email'),
            'web'      => $this->input->get('web'),
            'logo'     => $this->input->get('logo'),
            'rni'      => $this->input->get('rni'),
            'n_name'   => $this->input->get('n_name'),
        ];

        $this->load->view('editor/header/t_header_21', $data);
    }
     public function t_header_22()
    {
        $data = [
            'head_img' => $this->input->get('head_img'),
            'mb'       => $this->input->get('mb'),
            'email'    => $this->input->get('email'),
            'web'      => $this->input->get('web'),
            'logo'     => $this->input->get('logo'),
            'rni'      => $this->input->get('rni'),
            'n_name'   => $this->input->get('n_name'),
        ];

        $this->load->view('editor/header/t_header_22', $data);
    }
    public function f_footer_1()
    {
        $data = [
            'head_img' => $this->input->get('head_img'),
            'mb'       => $this->input->get('mb'),
            'email'    => $this->input->get('email'),
            'web'      => $this->input->get('web'),
            'logo'     => $this->input->get('logo'),
            'rni'      => $this->input->get('rni'),
            'n_name'   => $this->input->get('n_name'),
        ];

        $this->load->view('editor/footer/f_footer_1', $data);
    }
    public function f_footer_2()
    {
        $data = [
            'head_img' => $this->input->get('head_img'),
            'mb'       => $this->input->get('mb'),
            'email'    => $this->input->get('email'),
            'web'      => $this->input->get('web'),
            'logo'     => $this->input->get('logo'),
            'rni'      => $this->input->get('rni'),
            'n_name'   => $this->input->get('n_name'),
        ];

        $this->load->view('editor/footer/f_footer_2', $data);
    }
    public function f_footer_3()
    {
        $data = [
            'head_img' => $this->input->get('head_img'),
            'mb'       => $this->input->get('mb'),
            'email'    => $this->input->get('email'),
            'web'      => $this->input->get('web'),
            'logo'     => $this->input->get('logo'),
            'rni'      => $this->input->get('rni'),
            'n_name'   => $this->input->get('n_name'),
        ];

        $this->load->view('editor/footer/f_footer_3', $data);
    }
    public function f_footer_4()
    {
        $data = [
            'head_img' => $this->input->get('head_img'),
            'mb'       => $this->input->get('mb'),
            'email'    => $this->input->get('email'),
            'web'      => $this->input->get('web'),
            'logo'     => $this->input->get('logo'),
            'rni'      => $this->input->get('rni'),
            'n_name'   => $this->input->get('n_name'),
        ];

        $this->load->view('editor/footer/f_footer_4', $data);
    }
    public function f_footer_5()
    {
        $data = [
            'head_img' => $this->input->get('head_img'),
            'mb'       => $this->input->get('mb'),
            'email'    => $this->input->get('email'),
            'web'      => $this->input->get('web'),
            'logo'     => $this->input->get('logo'),
            'rni'      => $this->input->get('rni'),
            'n_name'   => $this->input->get('n_name'),
        ];

        $this->load->view('editor/footer/f_footer_5', $data);
    }
    public function f_footer_6()
    {
        $data = [
            'head_img' => $this->input->get('head_img'),
            'mb'       => $this->input->get('mb'),
            'email'    => $this->input->get('email'),
            'web'      => $this->input->get('web'),
            'logo'     => $this->input->get('logo'),
            'rni'      => $this->input->get('rni'),
            'n_name'   => $this->input->get('n_name'),
        ];

        $this->load->view('editor/footer/f_footer_6', $data);
    }
    public function col_2_4_4_2() {
        $this->load->view('editor/column/col_2_4_4_2');
    }
    public function col_2_6_4() {
        $this->load->view('editor/column/col_2_6_4');
    }
    public function col_6_6() {
        $this->load->view('editor/column/col_6_6');
    }
    public function col_2_5_5() {
        $this->load->view('editor/column/col_2_5_5');
    }
    public function col_2_8_2() {
        $this->load->view('editor/column/col_2_8_2');
    }
    public function col_3_3_3_3() {
        $this->load->view('editor/column/col_3_3_3_3');
    }
    public function col_3_9() {
        $this->load->view('editor/column/col_3_9');
    }
    public function col_4_4_4() {
        $this->load->view('editor/column/col_4_4_4');
    }
    public function col_4_8() {
        $this->load->view('editor/column/col_4_8');
    }
    public function col_12() {
        $this->load->view('editor/column/col_12');
    }
    public function col_98(){
         $this->load->view('editor/column/col_98');
    }
      public function t104(){
         $this->load->view('editor/t104');
    }
    
     public function epaper_details() {
        $ep_id = $this->input->post('ep_id');
        
        // Query database for epaper details
        $this->db->where('epaper_id', $ep_id);
        $query = $this->db->get('epapers'); // Assuming 'epapers' table
        
        if ($query->num_rows() > 0) {
            $row = $query->row();
            $data = array(
                't_code' => $row->template_code,
                'a_code' => $row->adapter_code,
                't_id' => $row->template_id,
                'name' => $row->epaper_name,
                'date' => $row->created_date,
                'status' => $row->status
            );
            echo json_encode($data);
        } else {
            // Return default/empty data
            echo json_encode(array(
                't_code' => null,
                'a_code' => null,
                't_id' => null,
                'name' => 'Not Found',
                'date' => null,
                'status' => 'inactive'
            ));
        }
    }
   public function save_draft() {
    if ($this->input->method() !== 'post') {
        show_error('Invalid request', 405);
    }

    $ty      = $this->input->post('ty', true);
    $tid     = $this->input->post('tid', true);
    $pid     = $this->input->post('pid', true);
    $tc      = $this->input->post('tc');
    $adapter = $this->input->post('adapter');
    $uid     = $this->get_user_uid();
    $page_name = $this->input->post('page_name', true);
    
    if (empty($tid) || empty($pid) || empty($uid)) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Missing required fields'
        ]);
        return;
    }
    

    $data = [
        'type'        => $ty,
        'theme_id'    => $tid,
        'page_id'     => $pid,
        'theme_html'  => $tc,
        'adapter'     => $adapter,
        'user_uid'    => $uid,
        'status'      => 'draft',
        'updated_at'  => date('Y-m-d H:i:s')
    ];
    
    if (!empty($page_name)) {
        $data['page_name'] = $page_name;
    }

    $exists = $this->db
        ->where('theme_id', $tid)
        ->where('page_id', $pid)
        ->where('user_uid', $uid)
        ->get('editor_drafts')
        ->row();

    if ($exists) {
        if (empty($page_name)) {
            unset($data['page_name']);
        }
        $this->db->where('id', $exists->id)->update('editor_drafts', $data);
        $action = 'updated';
    } else {
        $data['created_at'] = date('Y-m-d H:i:s');
        if (empty($page_name)) {
            $data['page_name'] = 'Untitled Epaper';
        }
        $this->db->insert('editor_drafts', $data);
        $action = 'saved';
    }

    echo json_encode([
        'status' => 'success',
        'action' => $action,
        'page_id' => $pid
    ]);
}
public function load_uploaded_page() {
    $tid = $this->input->post('tid', true);
    $pid = $this->input->post('pid', true);
    $uid = $this->get_user_uid();
    
    if (empty($tid) || empty($pid) || empty($uid)) {
        echo '<div style="padding:20px; color:red;">Invalid page request</div>';
        return;
    }
    
    // Load the draft from database
    $draft = $this->db
        ->where('theme_id', $tid)
        ->where('page_id', $pid)
        ->where('user_uid', $uid)
        ->get('editor_drafts')
        ->row();

    if (!$draft) {
        $epaper = $this->db->where('epaper_id', $tid)->get('epapers')->row();
        if ($epaper && !empty($epaper->template_id)) {
            $draft = $this->db
                ->where('theme_id', $epaper->template_id)
                ->where('page_id', $pid)
                ->where('user_uid', $uid)
                ->get('editor_drafts')
                ->row();
        }
    }
    
    if ($draft) {
        echo $draft->theme_html;
    } else {
        echo '<div style="padding:20px; color:red;">Page not found</div>';
    }
}

public function load_uploaded_adapter() {
    $tid = $this->input->post('tid', true);
    $pid = $this->input->post('pid', true);
    $uid = $this->get_user_uid();
    
    if (empty($tid) || empty($pid) || empty($uid)) {
        echo '<div style="padding:20px; color:red;">Invalid page request</div>';
        return;
    }
    
    $draft = $this->db
        ->where('theme_id', $tid)
        ->where('page_id', $pid)
        ->where('user_uid', $uid)
        ->get('editor_drafts')
        ->row();

    if (!$draft) {
        $epaper = $this->db->where('epaper_id', $tid)->get('epapers')->row();
        if ($epaper && !empty($epaper->template_id)) {
            $draft = $this->db
                ->where('theme_id', $epaper->template_id)
                ->where('page_id', $pid)
                ->where('user_uid', $uid)
                ->get('editor_drafts')
                ->row();
        }
    }
    
    if ($draft) {
        echo $draft->adapter;
    } else {
        echo '<table style="width:100%; margin-top:2px;" id="tab_logic4"></table>';
    }
}
// Add to Editor.php controller
public function upload_page() {
    header('Content-Type: application/json');
    
    if (!$this->input->is_ajax_request()) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid request']);
        return;
    }
    
    // Check if file was uploaded
    if (!isset($_FILES['page_file']) || $_FILES['page_file']['error'] !== UPLOAD_ERR_OK) {
        echo json_encode(['status' => 'error', 'message' => 'No file uploaded or upload error']);
        return;
    }
    
    $ty = $this->input->post('ty', true);
    $tid = $this->input->post('tid', true);
    $pid = $this->input->post('pid', true);
    $uid = $this->get_user_uid();
    $page_name = $this->input->post('page_name', true) ?: 'Uploaded Page';
    
    // Validate required fields
    if (empty($tid) || empty($pid) || empty($uid)) {
        echo json_encode(['status' => 'error', 'message' => 'Missing required fields']);
        return;
    }
    
    // Get uploaded file
    $uploaded_file = $_FILES['page_file'];
    $file_content = file_get_contents($uploaded_file['tmp_name']);
    
    // Process the uploaded content
    $processed_data = $this->process_uploaded_content($file_content, $uploaded_file['name']);
    
    if (!$processed_data) {
        echo json_encode(['status' => 'error', 'message' => 'Failed to process uploaded file']);
        return;
    }
    
    // Save the uploaded page as a draft
    $page_data = [
        'type'        => $ty ?: 'upload_save',
        'theme_id'    => $tid,
        'page_id'     => $pid,
        'theme_html'  => $processed_data['html'],
        'adapter'     => $processed_data['adapter'] ?: '<table style="width:100%; margin-top:2px;" id="tab_logic4"></table>',
        'user_uid'    => $uid,
        'page_name'   => $page_name,
        'source_file' => $uploaded_file['name'],
        'status'      => 'draft',
        'created_at'  => date('Y-m-d H:i:s'),
        'updated_at'  => date('Y-m-d H:i:s')
    ];
    
    // Check if page exists
    $exists = $this->db
        ->where('theme_id', $tid)
        ->where('page_id', $pid)
        ->where('user_uid', $uid)
        ->get('editor_drafts')
        ->row();
    
    if ($exists) {
        $this->db->where('id', $exists->id)->update('editor_drafts', $page_data);
        $action = 'updated';
    } else {
        $this->db->insert('editor_drafts', $page_data);
        $action = 'saved';
    }
    
    // Get page number (count of user's pages)
    $page_count = $this->db
        ->where('theme_id', $tid)
        ->where('user_uid', $uid)
        ->count_all_results('editor_drafts');
    
    // Return success response
    echo json_encode([
        'status' => 'success',
        'message' => 'Page uploaded successfully',
        'page_data' => [
            't_code' => "drafts/draft_{$pid}.php",
            'a_code' => "drafts/adapter_{$pid}.php",
            'ep_id' => $tid,
            't_id' => $pid,
            'epaper_thumb' => "",
            'page_no' => $page_count,
            'name' => $page_name
        ],
        'action' => $action
    ]);
}

private function process_uploaded_content($content, $filename) {
    // Try to determine file type and process accordingly
    $extension = strtolower(pathinfo($filename, PATHINFO_EXTENSION));
    
    switch ($extension) {
        case 'json':
            return $this->process_json_content($content);
        case 'html':
        case 'htm':
            return $this->process_html_content($content);
        case 'txt':
            return $this->process_text_content($content);
        default:
            return $this->process_unknown_content($content);
    }
}

private function process_json_content($content) {
    try {
        $data = json_decode($content, true);
        
        if (!$data) {
            return false;
        }
        
        // Build HTML from JSON structure
        $html = '<div id="photo" class="photo_class fonts_94218" style="background-color:#fff; padding:0px; position:relative; margin:0px; height:770px; width:500px; overflow:hidden;">';
        
        if (isset($data['sections'])) {
            foreach ($data['sections'] as $section) {
                $html .= '<div class="section" style="margin-bottom:20px;">';
                
                if (!empty($section['title'])) {
                    $html .= '<h2 class="f_title" style="font-size:24px; margin-bottom:10px;">' . htmlspecialchars($section['title']) . '</h2>';
                }
                
                if (!empty($section['content'])) {
                    $html .= '<div class="f_desc" style="font-size:14px; line-height:1.6;">' . $section['content'] . '</div>';
                }
                
                if (!empty($section['image'])) {
                    $html .= '<img src="' . htmlspecialchars($section['image']) . '" style="max-width:100%; margin:10px 0;">';
                }
                
                $html .= '</div>';
            }
        } else {
            // If no sections, use the JSON data as is
            $html .= '<div style="padding:20px;">';
            $html .= '<pre style="font-size:12px;">' . htmlspecialchars(print_r($data, true)) . '</pre>';
            $html .= '</div>';
        }
        
        $html .= '</div>';
        
        return [
            'html' => $html,
            'adapter' => '<table style="width:100%; margin-top:2px;" id="tab_logic4"></table>'
        ];
        
    } catch (Exception $e) {
        return false;
    }
}

private function process_html_content($content) {
    // Clean and sanitize HTML
    $clean_html = $this->sanitize_html($content);
    
    // Wrap in the standard photo container if not already
    if (strpos($clean_html, 'id="photo"') === false) {
        $clean_html = '<div id="photo" class="photo_class fonts_94218" style="background-color:#fff; padding:0px; position:relative; margin:0px; height:770px; width:500px; overflow:hidden;">' . $clean_html . '</div>';
    }
    
    return [
        'html' => $clean_html,
        'adapter' => '<table style="width:100%; margin-top:2px;" id="tab_logic4"></table>'
    ];
}

private function process_text_content($content) {
    // Convert plain text to HTML
    $lines = explode("\n", $content);
    $html = '<div id="photo" class="photo_class fonts_94218" style="background-color:#fff; padding:20px; position:relative; margin:0px; height:770px; width:500px; overflow:hidden;">';
    
    foreach ($lines as $line) {
        $line = trim($line);
        if (!empty($line)) {
            // Check if line looks like a heading
            if (strlen($line) < 50 && (substr($line, -1) === ':' || preg_match('/^[A-Z][^a-z]*$/', substr($line, 0, 50)))) {
                $html .= '<h3 class="f_title" style="font-size:18px; margin:10px 0 5px 0;">' . htmlspecialchars($line) . '</h3>';
            } else {
                $html .= '<p class="f_desc" style="font-size:14px; line-height:1.6; margin-bottom:10px;">' . htmlspecialchars($line) . '</p>';
            }
        }
    }
    
    $html .= '</div>';
    
    return [
        'html' => $html,
        'adapter' => '<table style="width:100%; margin-top:2px;" id="tab_logic4"></table>'
    ];
}

private function process_unknown_content($content) {
    // Default processing for unknown file types
    return $this->process_text_content($content);
}

private function sanitize_html($html) {
    // Allow safe HTML tags
    $allowed_tags = '<div><p><span><h1><h2><h3><h4><h5><h6><table><tr><td><th><thead><tbody><tfoot><img><br><hr><ul><ol><li><strong><em><b><i><u><a><pre><code><blockquote>';
    
    // Strip dangerous tags and attributes
    $clean_html = strip_tags($html, $allowed_tags);
    
    // Remove potentially dangerous attributes
    $clean_html = preg_replace('/ on\w+="[^"]*"/i', '', $clean_html);
    $clean_html = preg_replace('/javascript:/i', '', $clean_html);
    
    return $clean_html;
}
    public function draft_related()
    {
        // get user_id from AJAX
        $user_id = $this->input->get('user_id');

        if (empty($user_id)) {
            echo 'No User ID';
            return;
        }

        // Example query (change table/fields as needed)
        $query = $this->db
            ->where('user_uid', $user_id)
            ->order_by('id', 'DESC')
            ->get('editor_drafts');

        $data['drafts'] = $query->result();

        // load view and return HTML
        $this->load->view('editor/draft_related', $data);
    }


   
    public function save_set()
    {
        $user_id = $this->input->get('user_id');
        $id      = $this->input->get('id');

        if (!$user_id || !$id) {
            echo json_encode(['valid' => 'no']);
            return;
        }

        // 🔍 Check if user_plan exists
        $plan = $this->db->where('user_id', $user_id)
                         ->get('user_plan')
                         ->row();

        // 🆕 FIRST TIME → INSERT PLAN
        if (!$plan) {
            $this->db->insert('user_plan', [
                'user_id'   => $user_id,
                'plan_name' => 'free',
                'status'    => 'active'
            ]);
        }

        // 🔒 Re-check active plan
        $active = $this->db->where('user_id', $user_id)
                           ->where('status', 'active')
                           ->get('user_plan')
                           ->row();

        if (!$active) {
            echo json_encode(['valid' => 'no']);
            return;
        }

        // 💾 Save download log
        $this->db->insert('download_logs', [
            'user_id'   => $user_id,
            'layout_id' => $id
        ]);

        echo json_encode(['valid' => 'yes']);
    }


    public function get_epapers()
    {
        $uid = $this->get_user_uid();
        if (empty($uid)) {
            echo json_encode([]);
            exit;
        }

        $rows = $this->db
            ->select('theme_id, MIN(created_at) as created_at, MAX(updated_at) as updated_at, MAX(CASE WHEN page_name != "" THEN page_name END) as page_name', false)
            ->from('editor_drafts')
            ->where('user_uid', $uid)
            ->where('status !=', 'deleted')
            ->group_by('theme_id')
            ->order_by('updated_at', 'DESC')
            ->get()
            ->result_array();

        $metaById = [];
        if ($this->db->table_exists('epapers')) {
            $ids = array_values(array_unique(array_column($rows, 'theme_id')));
            if (!empty($ids)) {
                $this->db->where_in('epaper_id', $ids);
                if ($this->db->field_exists('user_id', 'epapers')) {
                    $this->db->where('user_id', $uid);
                }
                $metaRows = $this->db->get('epapers')->result_array();
                foreach ($metaRows as $meta) {
                    $metaById[$meta['epaper_id']] = $meta;
                }
            }
        }

        $epapers = [];

        foreach ($rows as $row) {
            $pages = $this->db
                ->where('theme_id', $row['theme_id'])
                ->where('user_uid', $uid)
                ->where('status !=', 'deleted')
                ->count_all_results('editor_drafts');

            $meta = $metaById[$row['theme_id']] ?? [];
            $metaName = $meta['epaper_name'] ?? null;
            $metaDate = $meta['created_date'] ?? null;
            $metaDistrict = $meta['district'] ?? null;

            $epapers[] = [
                'id'        => (string) $row['theme_id'],
                'name'      => $metaName ?: ($row['page_name'] ?: 'Untitled Epaper'),
                'date'      => $metaDate ?: ($row['created_at'] ? date('Y-m-d', strtotime($row['created_at'])) : date('Y-m-d')),
                'pages'     => $pages ?: 1,
                'thumbnail' => base_url('uploads/icon/ep_def_thumb.png'),
                'status'    => 'draft',
                'district'  => $metaDistrict ?: ''
            ];
        }

        echo json_encode($epapers);
        exit;
    }

    public function create_epaper()
    {
        if ($this->input->method() !== 'post') {
            show_error('Invalid request', 405);
        }

        $uid = $this->get_user_uid();
        if (empty($uid)) {
            echo json_encode(['status' => 'error', 'message' => 'Missing user']);
            return;
        }

        $name = $this->input->post('name', true);
        if (empty($name)) {
            $name = 'Untitled Epaper';
        }
        $createdDate = $this->input->post('date', true);
        $district = $this->input->post('district', true);
        if (empty($createdDate)) {
            $createdDate = date('Y-m-d');
        }

        $ep_id = null;
        for ($i = 0; $i < 5; $i++) {
            $candidate = (string) rand(100000000, 999999999);
            $exists = $this->db
                ->where('theme_id', $candidate)
                ->where('user_uid', $uid)
                ->count_all_results('editor_drafts');
            if ($exists === 0) {
                $ep_id = $candidate;
                break;
            }
        }

        if (!$ep_id) {
            echo json_encode(['status' => 'error', 'message' => 'Failed to create epaper']);
            return;
        }

        $page_id = 1;
        $default_html = $this->load->view('editor/t104', [], true);
        $data = [
            'type'        => 'save',
            'theme_id'    => $ep_id,
            'page_id'     => $page_id,
            'theme_html'  => $default_html,
            'adapter'     => '<table style="width:100%; margin-top:2px;" id="tab_logic4"></table>',
            'user_uid'    => $uid,
            'status'      => 'draft',
            'page_name'   => $name,
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s')
        ];
        $this->db->insert('editor_drafts', $data);
        $this->save_epaper_meta($ep_id, $uid, $name, $createdDate, $district);

        echo json_encode([
            'status' => 'success',
            'ep_id' => $ep_id,
            'page_id' => $page_id
        ]);
    }

    public function get_epaper_meta()
    {
        $ep_id = $this->input->get('ep_id', true);
        $uid = $this->get_user_uid();
        if (empty($ep_id) || empty($uid)) {
            echo json_encode(['status' => 'error', 'message' => 'Missing epaper']);
            return;
        }

        $meta = [
            'name' => '',
            'date' => '',
            'district' => ''
        ];

        if ($this->db->table_exists('epapers')) {
            $this->db->where('epaper_id', $ep_id);
            if ($this->db->field_exists('user_id', 'epapers')) {
                $this->db->where('user_id', $uid);
            }
            $row = $this->db->get('epapers')->row_array();
            if ($row) {
                $meta['name'] = $row['epaper_name'] ?? '';
                $meta['date'] = $row['created_date'] ?? '';
                $meta['district'] = $row['district'] ?? '';
            }
        }

        if (!$meta['name']) {
            $draft = $this->db
                ->where('theme_id', $ep_id)
                ->where('user_uid', $uid)
                ->order_by('created_at', 'ASC')
                ->get('editor_drafts')
                ->row_array();
            if ($draft) {
                $meta['name'] = $draft['page_name'] ?? '';
                $meta['date'] = $draft['created_at'] ? date('Y-m-d', strtotime($draft['created_at'])) : '';
            }
        }

        echo json_encode(['status' => 'success'] + $meta);
    }

    public function update_epaper_meta()
    {
        if ($this->input->method() !== 'post') {
            show_error('Invalid request', 405);
        }
        $ep_id = $this->input->post('ep_id', true);
        $uid = $this->get_user_uid();
        $name = $this->input->post('name', true);
        $createdDate = $this->input->post('date', true);
        $district = $this->input->post('district', true);
        if (empty($ep_id) || empty($uid)) {
            echo json_encode(['status' => 'error', 'message' => 'Missing epaper']);
            return;
        }
        if (empty($name)) {
            $name = 'Untitled Epaper';
        }
        if (empty($createdDate)) {
            $createdDate = date('Y-m-d');
        }

        $this->save_epaper_meta($ep_id, $uid, $name, $createdDate, $district);

        $this->db->where('theme_id', $ep_id)
            ->where('user_uid', $uid)
            ->update('editor_drafts', ['page_name' => $name, 'updated_at' => date('Y-m-d H:i:s')]);

        echo json_encode(['status' => 'success']);
    }

    public function next_page_id()
    {
        $ep_id = $this->input->get('ep_id', true);
        $uid = $this->get_user_uid();
        if (empty($ep_id) || empty($uid)) {
            echo json_encode(['status' => 'error', 'message' => 'Missing epaper or user']);
            return;
        }

        $row = $this->db
            ->select('MAX(CAST(page_id AS UNSIGNED)) as max_id', false)
            ->where('theme_id', $ep_id)
            ->where('user_uid', $uid)
            ->get('editor_drafts')
            ->row_array();

        $max_id = isset($row['max_id']) ? (int) $row['max_id'] : 0;
        $next_id = max(1, $max_id + 1);

        echo json_encode(['status' => 'success', 'next_page_id' => $next_id]);
    }

    private function get_user_uid()
    {
        $uid = $this->input->get('uid', true);
        if (!$uid) {
            $uid = $this->input->post('uid', true);
        }
        if (!$uid) {
            $uid = $this->session->userdata('user_id');
        }
        return $uid ? (string) $uid : '';
    }

    private function ensure_initial_page($ep_id, $uid)
    {
        if (empty($ep_id) || empty($uid)) {
            return;
        }

        $count = $this->db
            ->where('theme_id', $ep_id)
            ->where('user_uid', $uid)
            ->count_all_results('editor_drafts');

        if ($count > 0) {
            return;
        }

        $default_html = $this->load->view('editor/t104', [], true);
        $data = [
            'type'        => 'save',
            'theme_id'    => $ep_id,
            'page_id'     => 1,
            'theme_html'  => $default_html,
            'adapter'     => '<table style="width:100%; margin-top:2px;" id="tab_logic4"></table>',
            'user_uid'    => $uid,
            'status'      => 'draft',
            'page_name'   => 'Untitled Epaper',
            'created_at'  => date('Y-m-d H:i:s'),
            'updated_at'  => date('Y-m-d H:i:s')
        ];
        $this->db->insert('editor_drafts', $data);
    }

    private function save_epaper_meta($ep_id, $uid, $name, $createdDate, $district)
    {
        if (!$this->db->table_exists('epapers')) {
            return;
        }

        $data = [];
        if ($this->db->field_exists('epaper_id', 'epapers')) {
            $data['epaper_id'] = $ep_id;
        }
        if ($this->db->field_exists('epaper_name', 'epapers')) {
            $data['epaper_name'] = $name;
        }
        if ($this->db->field_exists('created_date', 'epapers')) {
            $data['created_date'] = $createdDate;
        }
        if ($this->db->field_exists('district', 'epapers')) {
            $data['district'] = $district;
        }
        if ($this->db->field_exists('user_id', 'epapers')) {
            $data['user_id'] = $uid;
        }
        if ($this->db->field_exists('status', 'epapers')) {
            $data['status'] = 'draft';
        }

        if (empty($data)) {
            return;
        }

        $this->db->where('epaper_id', $ep_id);
        if ($this->db->field_exists('user_id', 'epapers')) {
            $this->db->where('user_id', $uid);
        }
        $exists = $this->db->get('epapers')->row();

        if ($exists) {
            $this->db->where('epaper_id', $ep_id);
            if ($this->db->field_exists('user_id', 'epapers')) {
                $this->db->where('user_id', $uid);
            }
            $this->db->update('epapers', $data);
        } else {
            $this->db->insert('epapers', $data);
        }
    }

    // Fetch reporters
public function fetch_reporters() {
    $this->load->database(); 
    $this->db->where('status', 1);
    $query = $this->db->get('reporters'); // Adjust table name
    echo json_encode($query->result());
}

// Fetch headlines
// In Editor.php controller
public function fetch_headlines_by_reporter()
{
    $reporter_id = $this->input->get('reporter_id');
    $date        = $this->input->get('date');

    $this->db->where('reporter_id', $reporter_id);
    $this->db->where('status', 'approved');

   

    $this->db->order_by('id', 'DESC');
    $query = $this->db->get('news');

    $news = $query->result_array();

    foreach ($news as &$item) {
        $reporter = $this->db
            ->get_where('reporters', ['id' => $item['reporter_id']])
            ->row_array();

        $item['reporter_name'] = $reporter['name'] ?? 'Unknown';
    }

    // ✅ RETURN PURE JSON ONLY
    header('Content-Type: application/json');
    echo json_encode($news);
    exit;
}



}