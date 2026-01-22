<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {
    public $upload;
    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper(array('url', 'form'));
        
        // Check if user is admin
        if(!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'admin') {
            redirect('auth/login');
        }
    }

    // Dashboard
    public function dashboard() {
        $data['page_title'] = 'Admin Dashboard';
        
        // Get stats
        $query = $this->db->query("
            SELECT 
                (SELECT COUNT(*) FROM news WHERE status = 'pending') as pending_news,
                (SELECT COUNT(*) FROM news WHERE status = 'approved') as approved_news,
                (SELECT COUNT(*) FROM reporters WHERE status = 1) as total_reporters,
                (SELECT COUNT(*) FROM page_placements WHERE publish_date = CURDATE()) as today_placements
        ");
        $data['stats'] = $query->row();
        
        // Get pending news
        $data['pending_news'] = $this->db->query("
            SELECT n.*, u.name as reporter_name 
            FROM news n 
            LEFT JOIN users u ON n.created_by = u.id 
            WHERE n.status = 'pending'
            ORDER BY n.created_at DESC
        ")->result_array();
        
        $this->load->view('admin/header', $data);
        $this->load->view('admin/dashboard', $data);
        $this->load->view('admin/footer');
    }

    // Epaper Edit Panel
    public function epaper_edit() {
        $data['page_title'] = 'Epaper Edit Panel';
        
        // Get cities
        $data['cities'] = $this->db->query("SELECT DISTINCT city FROM users WHERE city IS NOT NULL")->result_array();
        
        // Get reporters
        $data['reporters'] = $this->db->query("SELECT id, name FROM users WHERE role = 'reporter'")->result_array();
        
        // Get sections for page 1
        $page = $this->input->get('page') ?: 1;
        $data['sections'] = $this->db->get_where('page_sections', array('page_no' => $page))->result_array();
        
        // Get placements for current date
        $date = $this->input->get('date') ?: date('Y-m-d');
        $placements = $this->db->get_where('page_placements', array(
            'publish_date' => $date,
            'page_no' => $page
        ))->result_array();
        
        $data['placements'] = array();
        foreach($placements as $p) {
            $data['placements'][$p['section_no']] = $p;
        }
        
        $this->load->view('admin/header', $data);
        $this->load->view('admin/epaper_edit', $data);
        $this->load->view('admin/footer');
    }

    // Approve News
  

   

    // View/Edit Single News
    public function edit_news($news_id) {
        $data['page_title'] = 'Edit News';
        
        $data['news'] = $this->db->get_where('news', array('id' => $news_id))->row_array();
        $data['cities'] = $this->db->query("SELECT DISTINCT city FROM users WHERE city IS NOT NULL")->result_array();
        $data['sections'] = $this->db->get('page_sections')->result_array();
        
        if($this->input->post()) {
            $update_data = array(
                'title' => $this->input->post('title'),
                'content' => $this->input->post('content'),
                'category' => $this->input->post('category'),
                'status' => $this->input->post('status')
            );
            
            $this->db->where('id', $news_id);
            $this->db->update('news', $update_data);
            
            $this->session->set_flashdata('success', 'News updated successfully!');
            redirect('admin/approvals');
        }
        
        $this->load->view('admin/header', $data);
        $this->load->view('admin/edit_news', $data);
        $this->load->view('admin/footer');
    }

    // Save Page Placement
    public function save_placement() {
        if($this->input->post()) {
            $data = array(
                'news_id' => $this->input->post('news_id'),
                'publish_date' => $this->input->post('publish_date'),
                'state' => $this->input->post('state'),
                'city' => $this->input->post('city'),
                'page_no' => $this->input->post('page_no'),
                'section_no' => $this->input->post('section_no'),
                'html_content' => $this->input->post('html_content')
            );
            
            // Check if placement exists
            $existing = $this->db->get_where('page_placements', array(
                'publish_date' => $data['publish_date'],
                'page_no' => $data['page_no'],
                'section_no' => $data['section_no'],
                'city' => $data['city']
            ))->row();
            
            if($existing) {
                // Update
                $this->db->where('id', $existing->id);
                $this->db->update('page_placements', $data);
            } else {
                // Insert
                $this->db->insert('page_placements', $data);
            }
            
            echo json_encode(array('status' => 'success', 'message' => 'Placement saved!'));
        }
    }

    // Get news for section
    public function get_news_for_section() {
        $city = $this->input->get('city');
        $category = $this->input->get('category');
        
        $query = "SELECT * FROM news WHERE status = 'approved'";
        
        if($city) {
            $query .= " AND created_by IN (SELECT id FROM users WHERE city = '$city')";
        }
        
        if($category) {
            $query .= " AND category = '$category'";
        }
        
        $news = $this->db->query($query)->result_array();
        
        echo json_encode(array('status' => 'success', 'news' => $news));
    }

    // Manage Reporters
   //  public function reporters() {
   //      $data['page_title'] = 'Manage Reporters';
        
   //      $data['reporters'] = $this->db->query("
   //          SELECT u.*, r.designation, r.mobile as reporter_mobile
   //          FROM users u 
   //          LEFT JOIN reporters r ON u.id = r.user_id 
   //          WHERE u.role = 'reporter'
   //      ")->result_array();
        
   //      $this->load->view('admin/header', $data);
   //      $this->load->view('admin/reporters', $data);
   //      $this->load->view('admin/footer');
   //  }

    // Add Reporter
    public function add_reporter() {
        if($this->input->post()) {
            // Insert into users table
            $user_data = array(
                'name' => $this->input->post('name'),
                'email' => $this->input->post('email'),
                'password' => md5('password123'), // Default password
                'role' => 'reporter',
                'status' => 1,
                'created_at' => date('Y-m-d H:i:s')
            );
            
            $this->db->insert('users', $user_data);
            $user_id = $this->db->insert_id();
            
            // Insert into reporters table
            $reporter_data = array(
                'user_id' => $user_id,
                'mobile' => $this->input->post('mobile'),
                'aadhar' => $this->input->post('aadhar'),
                'state' => $this->input->post('state'),
                'city' => $this->input->post('city'),
                'designation' => $this->input->post('designation'),
                'address' => $this->input->post('address')
            );
            
            $this->db->insert('reporters', $reporter_data);
            
            $this->session->set_flashdata('success', 'Reporter added successfully!');
            redirect('admin/reporters');
        }
        
        $data['page_title'] = 'Add Reporter';
        $this->load->view('admin/header', $data);
        $this->load->view('admin/add_reporter');
        $this->load->view('admin/footer');
    }

    // Export PDF
    public function export_pdf($page = 1) {
        $date = $this->input->get('date') ?: date('Y-m-d');
        $city = $this->input->get('city');
        
        $query = "SELECT pp.*, n.title, n.content, n.image, n.category 
                  FROM page_placements pp 
                  LEFT JOIN news n ON pp.news_id = n.id 
                  WHERE pp.publish_date = '$date' AND pp.page_no = $page";
        
        if($city) {
            $query .= " AND pp.city = '$city'";
        }
        
        $data['placements'] = $this->db->query($query)->result_array();
        $data['page'] = $page;
        
       $this->load->view('admin/export_pdf', $data);
    }


//     // Approve News (Updated method)
// // Approve News (Updated method with proper timestamp)
// public function approve_news($news_id = null) {
//     if($news_id) {
//         // Single approval
//         $this->db->where('id', $news_id);
//         $this->db->update('news', array(
//             'status' => 'approved',
//             'approved_by' => $this->session->userdata('user_id'),
//             'approved_at' => date('Y-m-d H:i:s')
//         ));
        
//         $this->session->set_flashdata('success', 'News approved successfully!');
//         redirect('admin/approvals');
//     }
    
//     // Bulk approval
//     if($this->input->post('bulk_approve')) {
//         $news_ids = $this->input->post('news_ids');
//         if($news_ids) {
//             $current_time = date('Y-m-d H:i:s');
//             $user_id = $this->session->userdata('user_id');
            
//             foreach($news_ids as $id) {
//                 $this->db->where('id', $id);
//                 $this->db->update('news', array(
//                     'status' => 'approved',
//                     'approved_by' => $user_id,
//                     'approved_at' => $current_time
//                 ));
//             }
            
//             $count = count($news_ids);
//             $this->session->set_flashdata('success', $count . ' news articles approved successfully!');
//         } else {
//             $this->session->set_flashdata('error', 'No news selected for approval.');
//         }
//         redirect('admin/approvals');
//     }
// }

// Update the reporters method in your controller
public function reporters() {
    $data['page_title'] = 'Manage Reporters';
    
    // Get reporters with more details
    $data['reporters'] = $this->db->query("
        SELECT u.*, r.city, r.state,
               (SELECT COUNT(*) FROM news WHERE created_by = u.id) as articles_count,
               (SELECT COUNT(*) FROM news WHERE created_by = u.id AND status = 'approved') as approved_articles
        FROM users u 
        LEFT JOIN reporters r ON u.id = r.user_id 
        WHERE u.role = 'reporter'
        ORDER BY u.created_at DESC
    ")->result_array();
    
    // Get stats
    $query = $this->db->query("
        SELECT 
            (SELECT COUNT(*) FROM news WHERE status = 'pending') as pending_news,
            (SELECT COUNT(*) FROM news WHERE status = 'approved') as approved_news,
            (SELECT COUNT(*) FROM users WHERE role = 'reporter' AND status = 1) as total_reporters,
            (SELECT COUNT(DISTINCT city) FROM reporters WHERE city IS NOT NULL) as cities,
            (SELECT COUNT(DISTINCT u.id) FROM users u 
             LEFT JOIN news n ON u.id = n.created_by 
             WHERE u.role = 'reporter' AND DATE(n.created_at) = CURDATE()) as active_reporters
    ");
    $data['stats'] = $query->row();
    
    // Get city distribution
    $data['city_distribution'] = $this->db->query("
        SELECT city, COUNT(*) as count 
        FROM reporters 
        WHERE city IS NOT NULL 
        GROUP BY city 
        ORDER BY count DESC
    ")->result_array();
    
    // Get recent activities
    $data['recent_activities'] = $this->db->query("
        SELECT u.name, 'Submitted new article' as activity, n.created_at as timestamp
        FROM news n
        LEFT JOIN users u ON n.created_by = u.id
        WHERE u.role = 'reporter'
        ORDER BY n.created_at DESC
        LIMIT 5
    ")->result_array();
    
    // Get cities for filter
    $data['cities'] = $this->db->query("
        SELECT DISTINCT city 
        FROM reporters 
        WHERE city IS NOT NULL 
        ORDER BY city
    ")->result_array();
    
    $this->load->view('admin/header', $data);
    $this->load->view('admin/reporters', $data);
    $this->load->view('admin/footer');
}

// Add these new methods to your Admin controller:

// Get reporter details for modal
public function get_reporter_details($reporter_id) {
    $reporter = $this->db->query("
        SELECT u.*, r.*,
               (SELECT COUNT(*) FROM news WHERE created_by = u.id) as total_articles,
               (SELECT COUNT(*) FROM news WHERE created_by = u.id AND status = 'approved') as approved_articles,
               (SELECT COUNT(*) FROM news WHERE created_by = u.id AND status = 'pending') as pending_articles,
               (SELECT COUNT(*) FROM news WHERE created_by = u.id AND status = 'rejected') as rejected_articles
        FROM users u 
        LEFT JOIN reporters r ON u.id = r.user_id 
        WHERE u.id = $reporter_id
    ")->row_array();
    
    // Recent articles
    $articles = $this->db->query("
        SELECT * FROM news 
        WHERE created_by = $reporter_id 
        ORDER BY created_at DESC 
        LIMIT 5
    ")->result_array();
    
    echo '
    <div class="row">
        <div class="col-md-4">
            <div class="text-center mb-4">
                <div class="avatar mx-auto" style="width: 80px; height: 80px; font-size: 1.5rem;">
                    '.strtoupper(substr($reporter['name'], 0, 2)).'
                </div>
                <h4 class="mt-3">'.$reporter['name'].'</h4>
                <span class="badge bg-info">'.$reporter['designation'].'</span>
            </div>
            
            <div class="card mb-3">
                <div class="card-body">
                    <h6 class="card-title">Contact Information</h6>
                    <p><i class="fas fa-envelope me-2"></i> '.$reporter['email'].'</p>
                    <p><i class="fas fa-phone me-2"></i> '.$reporter['mobile'].'</p>
                    <p><i class="fas fa-map-marker-alt me-2"></i> '.$reporter['city'].', '.$reporter['state'].'</p>
                    <p><i class="fas fa-id-card me-2"></i> Aadhar: '.$reporter['aadhar'].'</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-8">
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="stats-card text-center">
                        <div class="stats-number text-primary">'.$reporter['total_articles'].'</div>
                        <div class="stats-label">Total Articles</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card text-center">
                        <div class="stats-number text-success">'.$reporter['approved_articles'].'</div>
                        <div class="stats-label">Approved</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card text-center">
                        <div class="stats-number text-warning">'.$reporter['pending_articles'].'</div>
                        <div class="stats-label">Pending</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="stats-card text-center">
                        <div class="stats-number text-danger">'.$reporter['rejected_articles'].'</div>
                        <div class="stats-label">Rejected</div>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-header">
                    <h6 class="mb-0">Recent Articles</h6>
                </div>
                <div class="card-body">
    ';
    
    if(!empty($articles)) {
        foreach($articles as $article) {
            echo '
            <div class="mb-3 pb-3 border-bottom">
                <strong>'.$article['title'].'</strong>
                <div class="d-flex justify-content-between mt-1">
                    <small class="text-muted">'.date('M d, Y', strtotime($article['created_at'])).'</small>
                    <span class="badge bg-'.($article['status'] == 'approved' ? 'success' : ($article['status'] == 'pending' ? 'warning' : 'danger')).'">
                        '.ucfirst($article['status']).'
                    </span>
                </div>
            </div>
            ';
        }
    } else {
        echo '<p class="text-muted text-center">No articles found</p>';
    }
    
    echo '
                </div>
            </div>
        </div>
    </div>
    <div class="modal-footer">
        <a href="'.base_url('admin/edit_reporter/'.$reporter_id).'" class="btn btn-warning">
            <i class="fas fa-edit me-2"></i>Edit
        </a>
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
    </div>
    ';
}

// Edit Reporter
public function edit_reporter($reporter_id) {
    if($this->input->post()) {
        // Update user data
        $user_data = array(
            'name' => $this->input->post('name'),
            'email' => $this->input->post('email'),
            'status' => $this->input->post('status')
        );
        
        $this->db->where('id', $reporter_id);
        $this->db->update('users', $user_data);
        
        // Update reporter data
        $reporter_data = array(
            'mobile' => $this->input->post('mobile'),
            'aadhar' => $this->input->post('aadhar'),
            'state' => $this->input->post('state'),
            'city' => $this->input->post('city'),
            'designation' => $this->input->post('designation'),
            'address' => $this->input->post('address')
        );
        
        $this->db->where('user_id', $reporter_id);
        $this->db->update('reporters', $reporter_data);
        
        $this->session->set_flashdata('success', 'Reporter updated successfully!');
        redirect('admin/reporters');
    }
    
    $data['page_title'] = 'Edit Reporter';
    $data['reporter'] = $this->db->query("
        SELECT u.*, r.* 
        FROM users u 
        LEFT JOIN reporters r ON u.id = r.user_id 
        WHERE u.id = $reporter_id
    ")->row_array();
    
    $this->load->view('admin/header', $data);
    $this->load->view('admin/edit_reporter', $data);
    $this->load->view('admin/footer');
}

// Delete Reporter
public function delete_reporter($reporter_id) {
    // Check if reporter has articles
    $has_articles = $this->db->get_where('news', array('created_by' => $reporter_id))->num_rows();
    
    if($has_articles > 0) {
        // Soft delete
        $this->db->where('id', $reporter_id);
        $this->db->update('users', array('status' => 0));
        $message = "Reporter deactivated (has existing articles)";
    } else {
        // Hard delete
        $this->db->where('id', $reporter_id);
        $this->db->delete('users');
        
        $this->db->where('user_id', $reporter_id);
        $this->db->delete('reporters');
        $message = "Reporter deleted successfully";
    }
    
    echo json_encode(array('status' => 'success', 'message' => $message));
}

// Export Reporters
public function export_reporters() {
    // Get filtered data
    $city = $this->input->get('city');
    $status = $this->input->get('status');
    $designation = $this->input->get('designation');
    
    $query = "
        SELECT u.name, u.email, u.status, r.designation, r.mobile, r.city, r.state, r.aadhar,
               (SELECT COUNT(*) FROM news WHERE created_by = u.id) as total_articles,
               DATE(u.created_at) as joined_date
        FROM users u 
        LEFT JOIN reporters r ON u.id = r.user_id 
        WHERE u.role = 'reporter'
    ";
    
    $conditions = array();
    if($city) $conditions[] = "r.city = '$city'";
    if($status !== '') $conditions[] = "u.status = $status";
    if($designation) $conditions[] = "r.designation LIKE '%$designation%'";
    
    if(!empty($conditions)) {
        $query .= " AND " . implode(" AND ", $conditions);
    }
    
    $reporters = $this->db->query($query)->result_array();
    
    // Generate CSV
    header('Content-Type: text/csv');
    header('Content-Disposition: attachment; filename="reporters_'.date('Y-m-d').'.csv"');
    
    $output = fopen('php://output', 'w');
    
    // Add headers
    fputcsv($output, array('Name', 'Email', 'Mobile', 'City', 'State', 'Designation', 'Status', 'Total Articles', 'Date Joined'));
    
    // Add data
    foreach($reporters as $reporter) {
        fputcsv($output, array(
            $reporter['name'],
            $reporter['email'],
            $reporter['mobile'],
            $reporter['city'],
            $reporter['state'],
            $reporter['designation'],
            $reporter['status'] == 1 ? 'Active' : 'Inactive',
            $reporter['total_articles'],
            $reporter['joined_date']
        ));
    }
    
    fclose($output);
    exit;
}

public function approvals() {
        // Check if admin is logged in
       
        
        $data['page_title'] = 'News Approvals';
        
        // Get database connection
        $db = $this->load->database('default', TRUE);
        
        // Get stats
        $data['stats'] = $this->get_approval_stats($db);
        
        // Get tab from URL or default to pending
        $tab = $this->input->get('tab') ?: 'pending';
        $data['active_tab'] = $tab;
        
        // Get pending news
        $data['pending_news'] = $this->get_pending_news($db);
        
        // Get approved news
        $data['approved_news'] = $this->get_approved_news($db);
        
        
        // Get rejected news
        $data['rejected_news'] = $this->get_rejected_news($db);
        
        // Get categories for filter
        $data['categories'] = $this->get_categories($db);
        
        // Get reporters for filter
        $data['reporters'] = $this->get_reporters($db);
        
        // Get admins for filter
        // echo "<pre>"; print_r($data); die();
        
        // Load views
        $this->load->view('admin/header', $data);
        $this->load->view('admin/approvals', $data);
        $this->load->view('admin/footer');
    }
    
    private function get_approval_stats($db) {
        $stats = [];
        
        // Count pending news
        $db->where('status', 'pending');
        $stats['pending'] = $db->count_all_results('news');
        
        // Count approved news
        $db->where('status', 'approved');
        $stats['approved'] = $db->count_all_results('news');
        
        // Count rejected news
        $db->where('status', 'rejected');
        $stats['rejected'] = $db->count_all_results('news');
        
        // Count total news
        $stats['total'] = $db->count_all('news');
        
        return $stats;
    }
    
    private function get_pending_news($db) {
        
        $db->select('news.* , reporters.name as reporter_name,');
        $db->from('news');
        $db->join('reporters', 'news.reporter_id = reporters.id', 'left');
        //  $db->where('users.role', 'reporter');
        $db->where('news.status', 'pending');
        $db->order_by('news.created_at', 'DESC');
        
        return $db->get()->result_array();
    }
    
    private function get_approved_news($db) {
        $db->select('news.* , reporters.name as reporter_name,');
        $db->from('news');
        $db->join('reporters', 'news.reporter_id = reporters.id', 'left');
        //  $db->where('users.role', 'reporter');
    $db->where('news.status', 'approved');
    $db->order_by('news.approved_at', 'DESC');
    
    return $db->get()->result_array();
}
    
    private function get_rejected_news($db) {
        $db->select('news.* , reporters.name as reporter_name,');
        $db->from('news');
        $db->join('reporters', 'news.reporter_id = reporters.id', 'left');
        //  $db->where('users.role', 'reporter');
        //  $db->where('users.role', 'reporter');
        $db->where('news.status', 'rejected');
        $db->order_by('news.reviewed_at', 'DESC');
        
        return $db->get()->result_array();
    }
    
    private function get_categories($db) {
        $db->select('DISTINCT(category)');
        $db->from('news');
        $db->where('category IS NOT NULL');
        $db->order_by('category');
        
        $result = $db->get()->result_array();
        $categories = [];
        foreach($result as $row) {
            $categories[] = $row['category'];
        }
        
        return $categories;
    }
    
    private function get_reporters($db) {
        $db->select('id, name');
        $db->from('reporters');
        $db->where('status', 1);
        //  $db->where('role', 'reporter');
        $db->order_by('name');
        
        return $db->get()->result_array();
    }
    
    private function get_admins($db) {
        $db->select('id, name');
        $db->from('admins');
        $db->where('status', 1);
        $db->order_by('name');
        
        return $db->get()->result_array();
    }
    
    // Approve single news
    public function approve_news($news_id) {
        // Check if admin is logged in
        
        
        $db = $this->load->database('default', TRUE);
        $admin_id = $this->session->userdata('admin_id');
        
        $data = [
            'status' => 'approved',
            'approved_by' => $admin_id,
            'approved_at' => date('Y-m-d H:i:s'),
            'published_at' => date('Y-m-d H:i:s')
        ];
        
        $db->where('id', $news_id);
        $result = $db->update('news', $data);
        
        if($result) {
            $this->session->set_flashdata('success', 'News approved successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to approve news.');
        }
        
        redirect('admin/approvals?tab=pending');
    }
    
    // Reject news page
    public function reject_news_page($news_id) {
        // Check if admin is logged in
       
        
        $db = $this->load->database('default', TRUE);
        $admin_id = $this->session->userdata('admin_id');
        
        $data = [
            'status' => 'rejected',
            'updated_by' => $admin_id,
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        // echo "<pre>"; print_r($data); die();
        
        $db->where('id', $news_id);
        $result = $db->update('news', $data);
        
        redirect('admin/approvals?tab=rejected');
    }
    
    // Reject news action
    public function reject_news_action($news_id) {
        // Check if admin is logged in
      
        
        $db = $this->load->database('default', TRUE);
        $admin_id = $this->session->userdata('admin_id');
        
        $reason = $this->input->post('reason');
        
        $data = [
            'status' => 'rejected',
            'reviewed_by' => $admin_id,
            'reviewed_at' => date('Y-m-d H:i:s'),
            'rejection_reason' => $reason
        ];
        
        $db->where('id', $news_id);
        $result = $db->update('news', $data);
        
        if($result) {
            $this->session->set_flashdata('success', 'News rejected successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to reject news.');
        }
        
        redirect('admin/approvals?tab=pending');
    }
    
    // Undo approval
    public function undo_approval($news_id) {
        // Check if admin is logged in
        if(!$this->session->userdata('admin_logged_in')) {
            redirect('admin/login');
        }
        
        $db = $this->load->database('default', TRUE);
        
        $data = ['status' => 'pending'];
        
        $db->where('id', $news_id);
        $result = $db->update('news', $data);
        
        if($result) {
            $this->session->set_flashdata('success', 'News sent back to pending review.');
        } else {
            $this->session->set_flashdata('error', 'Failed to update news status.');
        }
        
        redirect('admin/approvals?tab=approved');
    }
    
    // Approve rejected news
    public function approve_rejected_news($news_id) {
        // Check if admin is logged in
       
        
        $db = $this->load->database('default', TRUE);
        $admin_id = $this->session->userdata('admin_id');
        
        $data = [
            'status' => 'approved',
            'approved_by' => $admin_id,
            'approved_at' => date('Y-m-d H:i:s'),
            'published_at' => date('Y-m-d H:i:s')
        ];
        
        $db->where('id', $news_id);
        $result = $db->update('news', $data);
        
        if($result) {
            $this->session->set_flashdata('success', 'News approved successfully!');
        } else {
            $this->session->set_flashdata('error', 'Failed to approve news.');
        }
        
        redirect('admin/approvals?tab=rejected');
    }
    
    // View news details
    public function view_news($news_id) {    
        // Check if admin is logged in
   
    
        $db = $this->load->database('default', TRUE);
    
        // Get news details with reporter info from users table
        $db->select('news.*, 
                    users.name as reporter_name, 
                    users.email as reporter_email, 
                    users.designation as reporter_designation,
                    users.city as reporter_city,
                    approved_admin.name as approved_by_name, 
                    rejected_admin.name as reviewed_by_name');
        $db->from('news');
        $db->join('users', 'news.reporter_id = users.id AND users.role = "reporter"', 'left');
        $db->join('users as approved_admin', 'news.approved_at = approved_admin.id AND approved_admin.role = "admin"', 'left');
        $db->join('users as rejected_admin', 'news.reviewed_at = rejected_admin.id AND rejected_admin.role = "admin"', 'left');
        $db->where('news.id', $news_id);
        
        $data['news'] = $db->get()->row_array();
        $data['return_url'] = base_url('admin/approvals');
        $data['page_title'] = 'View News';
        
        $this->load->view('admin/view_news', $data);
    }


    // Add these methods to your Admin controller

// // Get cities by state (AJAX)
// Get cities by state
public function get_cities_by_state() {
    // Enable CORS if needed
    header('Content-Type: application/json');
    
    $state = $this->input->post('state');
    
    if (empty($state)) {
        echo json_encode([]);
        return;
    }
    
    $this->db->distinct();
    $this->db->select('city');
    $this->db->from('users');
    $this->db->where('state', $state);
    $this->db->where('city IS NOT NULL');
    $this->db->where('city !=', '');
    $this->db->where('LENGTH(city) >', 0);
    $this->db->order_by('city', 'ASC');
    $query = $this->db->get();
    
    $cities = [];
    if ($query->num_rows() > 0) {
        $cities = $query->result_array();
    }
    echo $cities; die();
    echo json_encode($cities);
    exit;
}

// Apply filters to planner
public function apply_planner_filters() {
    if($this->input->post()) {
        $filters = array(
            'date' => $this->input->post('date'),
            'state' => $this->input->post('state'),
            'city' => $this->input->post('city'),
            'page' => $this->input->post('page')
        );
        
        // Save to session for persistence
        $this->session->set_userdata('planner_filters', $filters);
        
        // Get filtered news
        $query = "SELECT n.*, 
                         u.name as reporter_name,
                         u.email as reporter_email,
                         pp.news_id
                  FROM news n
                  LEFT JOIN users u ON n.reporter_id = u.id
                  LEFT JOIN page_placements pp ON n.id = pp.news_id
                  WHERE n.status = 'approved'";
        
        $conditions = array();
        $params = array();
        
        if(!empty($filters['state'])) {
            $conditions[] = "n.state = ?";
            $params[] = $filters['state'];
        }
        
        if(!empty($filters['city'])) {
            $conditions[] = "n.city = ?";
            $params[] = $filters['city'];
        }
        
        if(!empty($filters['page'])) {
            $conditions[] = "n.page_number = ?";
            $params[] = $filters['page'];
        }
        
        if(!empty($filters['date'])) {
            $conditions[] = "DATE(n.created_at) = ?";
            $params[] = $filters['date'];
        }
        
        if(!empty($conditions)) {
            $query .= " AND " . implode(" AND ", $conditions);
        }
        
        $query .= " ORDER BY n.field_id, n.created_at DESC";
        
        $news = $this->db->query($query, $params)->result_array();
        
        // Group by field_id
        $field_news = array();
        foreach($news as $item) {
            if($item['field_id']) {
                $field_news[$item['field_id']] = $item;
            }
        }
        
        echo json_encode(array(
            'status' => 'success',
            'news' => $field_news,
            'filters' => $filters
        ));
    }
}

// Save news from modal
public function save_modal_news()
{
 ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);   
    if (!$this->input->is_ajax_request()) {
        show_404();
    }

    header('Content-Type: application/json');

    $this->load->library('form_validation');

    $this->form_validation->set_rules('field_id', 'Field ID', 'required|integer');
    $this->form_validation->set_rules('page_number', 'Page Number', 'required|integer');
    $this->form_validation->set_rules('title', 'Title', 'required|trim');
    $this->form_validation->set_rules('category', 'Category', 'required|trim');
    $this->form_validation->set_rules('reporter_id', 'Reporter', 'required|integer');

    if ($this->form_validation->run() == FALSE) {
        echo json_encode([
            'status' => 'error',
            'message' => strip_tags(validation_errors())
        ]);
        exit;
    }

    /** IMAGE UPLOAD **/
    $image_path = null;

    if (!empty($_FILES['image']['name'])) {

        $config = [
            'upload_path'   => './uploads/news/',
            'allowed_types' => 'jpg|jpeg|png|gif|webp',
            'max_size'      => 2048,
            'encrypt_name'  => true
        ];

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('image')) {
            echo json_encode([
                'status' => 'error',
                'message' => $this->upload->display_errors('', '')
            ]);
            exit;
        }

        $upload_data = $this->upload->data();
        $image_path = 'uploads/news/' . $upload_data['file_name'];
    }

    /** START TRANSACTION **/
    $this->db->trans_start();

    // NEWS DATA
    $news_data = [
        'title'        => $this->input->post('title', true),
        'content'      => $this->input->post('content'),
        'category'     => $this->input->post('category', true),
        'state'        => $this->input->post('state', true),
        'city'         => $this->input->post('city', true),
        'reporter_id'  => $this->input->post('reporter_id'),
        'page_number'  => $this->input->post('page_number'),
        'field_id'     => $this->input->post('field_id'),
        'image'        => $image_path,
        'status'       => 'approved',
        'approved_by'  => $this->session->userdata('user_id'),
        'approved_at'  => date('Y-m-d H:i:s'),
        'created_at'   => date('Y-m-d H:i:s'),
        'updated_at'   => date('Y-m-d H:i:s')
    ];

    $this->db->insert('news', $news_data);
    $news_id = $this->db->insert_id();

    // PAGE PLACEMENTS
    if ($news_id) {
        $placement_data = [
            'news_id'       => $news_id,
            'news_id'      => $this->input->post('field_id'),
            'page_no'   => $this->input->post('page_number'),
            'publish_date'  => $this->input->post('date') ?: date('Y-m-d'),
            'state'         => $this->input->post('state'),
            'city'          => $this->input->post('city'),
            'html_content'  => $this->input->post('content'),
            'created_at'    => date('Y-m-d H:i:s')
        ];

        $this->db->insert('page_placements', $placement_data);
    }

    $this->db->trans_complete();

    if ($this->db->trans_status() === FALSE) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Database transaction failed'
        ]);
        exit;
    }

    echo json_encode([
        'status'  => 'success',
        'message' => 'News saved successfully!',
        'news_id' => $news_id
    ]);
    exit;
}


// // Get reporters for dropdown
// public function get_reporters_dropdown()
// {
//     header('Content-Type: application/json');

//     $reporters = $this->db->query("
//         SELECT u.id, u.name, u.email, r.city, r.state
//         FROM users u
//         LEFT JOIN reporters r ON u.id = r.user_id
//         WHERE u.role = 'reporter' AND u.status = 1
//         ORDER BY u.name
//     ")->result_array();

//     echo json_encode($reporters);
//     exit;
// }



// In your Admin controller

// Get news for editing (with reporter name from users table)
public function get_news_for_edit() {
    $date = $this->input->post('date');
    $state = $this->input->post('state');
    $city = $this->input->post('city');
    $page = $this->input->post('page');
    $status = $this->input->post('status');
    
    $this->db->select('n.*, u.name as reporter_name, u.city as reporter_city');
    $this->db->from('news n');
    $this->db->join('users u', 'n.reporter_id = u.id', 'left');
    
    if($date) {
        $this->db->where('DATE(n.created_at)', $date);
    }
    if($state) {
        $this->db->where('u.state', $state);
    }
    if($city) {
        $this->db->where('u.city', $city);
    }
    if($page) {
        $this->db->where('n.page_number', $page);
    }
    if($status) {
        $this->db->where('n.status', $status);
    }
    
    $this->db->where('n.field_id IS NOT NULL');
    $this->db->where('n.page_number IS NOT NULL');
    $this->db->order_by('n.field_id', 'ASC');
    
    $query = $this->db->get();
    $news = $query->result_array();
    
    echo json_encode([
        'status' => 'success',
        'news' => $news
    ]);
}

// Get single news by ID
public function get_news_by_id() {
    $news_id = $this->input->post('news_id');
    
    $this->db->select('n.*, u.name as reporter_name, u.city as reporter_city');
    $this->db->from('news n');
    $this->db->join('users u', 'n.reporter_id = u.id', 'left');
    $this->db->where('n.id', $news_id);
    $query = $this->db->get();
    
    if($query->num_rows() > 0) {
        echo json_encode([
            'status' => 'success',
            'news' => $query->row_array()
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'News not found'
        ]);
    }
}

// Update news
public function update_news() {
    
    $news_id = $this->input->post('news_id');
    $field_id = $this->input->post('field_id');
    $page_number = $this->input->post('page_number');
    
    $data = [
        'title' => $this->input->post('title'),
        'category' => $this->input->post('category'),
        'reporter_id' => $this->input->post('reporter_id'),
        'status' => $this->input->post('status'),
        'content' => $this->input->post('content'),
        'field_id' => $field_id,
        'page_number' => $page_number,
        'updated_at' => date('Y-m-d H:i:s')
    ];
    
    // Handle image upload
    if(!empty($_FILES['image']['name'])) {
        $config['upload_path'] = './uploads/news/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size'] = 2048;
        $config['encrypt_name'] = TRUE;
        
        $this->load->library('upload', $config);
        
        if($this->upload->do_upload('image')) {
            $upload_data = $this->upload->data();
            $data['image'] = $upload_data['file_name'];
            
            // Delete old image if exists
            $old_image = $this->input->post('existing_image');
            if($old_image) {
                $old_path = './uploads/news/' . $old_image;
                if(file_exists($old_path)) {
                    unlink($old_path);
                }
            }
        }
    }
    
    $this->db->where('id', $news_id);
    $this->db->update('news', $data);
    
    echo json_encode([
        'status' => 'success',
        'message' => 'News updated successfully'
    ]);
}

// Delete news
public function delete_news() {
    $news_id = $this->input->post('news_id');
    
    // Get news data to delete image
    $news = $this->db->get_where('news', ['id' => $news_id])->row();
    if($news && $news->image) {
        $image_path = './uploads/news/' . $news->image;
        if(file_exists($image_path)) {
            unlink($image_path);
        }
    }
    
    $this->db->where('id', $news_id);
    $this->db->delete('news');
    
    echo json_encode([
        'status' => 'success',
        'message' => 'News deleted successfully'
    ]);
}

// Remove news from field
public function remove_from_field() {
    $news_id = $this->input->post('news_id');
    $field_id = $this->input->post('field_id');
    
    $this->db->where('id', $news_id);
    $this->db->where('field_id', $field_id);
    $this->db->update('news', [
        'field_id' => NULL,
        'page_number' => NULL,
        'updated_at' => date('Y-m-d H:i:s')
    ]);
    
    echo json_encode([
        'status' => 'success',
        'message' => 'News removed from field'
    ]);
}

// Get reporters dropdown (from users table where role is reporter)
public function get_reporters_dropdown() {
    $this->db->select('id, name, city, state');
    $this->db->from('users');
    $this->db->where('role', 'reporter'); // Assuming you have a role column
    $this->db->order_by('name', 'ASC');
    $query = $this->db->get();
    
    echo json_encode($query->result_array());
}

// Get cities by state



// In your Admin controller

// Get news with ONE item per field
public function get_news_for_edit_one_per_field() {
    $date = $this->input->post('date');
    $state = $this->input->post('state');
    $city = $this->input->post('city');
    $page = $this->input->post('page');
    $status = $this->input->post('status');
    
    $this->db->select('n.*, u.name as reporter_name, u.city as reporter_city');
    $this->db->from('news n');
    $this->db->join('users u', 'n.reporter_id = u.id', 'left');
    
    if($date) {
        $this->db->where('DATE(n.created_at)', $date);
    }
    if($state) {
        $this->db->where('u.state', $state);
    }
    if($city) {
        $this->db->where('u.city', $city);
    }
    if($page) {
        $this->db->where('n.page_number', $page);
    }
    if($status) {
        $this->db->where('n.status', $status);
    }
    
    $this->db->where('n.field_id IS NOT NULL');
    $this->db->where('n.page_number IS NOT NULL');
    $this->db->order_by('n.field_id', 'ASC');
    
    $query = $this->db->get();
    $news = $query->result_array();
    
    // Group by field_id and take only first item per field
    $uniqueNews = [];
    foreach($news as $item) {
        $fieldId = $item['field_id'];
        if(!isset($uniqueNews[$fieldId])) {
            $uniqueNews[$fieldId] = $item;
        }
    }
    
    echo json_encode([
        'status' => 'success',
        'news' => array_values($uniqueNews) // Return as indexed array
    ]);
}

// Get news by field_id and page
public function get_news_by_field() {
    $field_id = $this->input->post('field_id');
    $page = $this->input->post('page');
    
    $this->db->select('*');
    $this->db->from('news');
    $this->db->where('field_id', $field_id);
    $this->db->where('page_number', $page);
    $this->db->order_by('id', 'DESC');
    $this->db->limit(1);
    $query = $this->db->get();
    
    if($query->num_rows() > 0) {
        echo json_encode([
            'status' => 'success',
            'news' => $query->row()
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'No news found in this field'
        ]);
    }
}

// Add news to field
public function add_news_to_field() {
    $field_id = $this->input->post('field_id');
    $page_number = $this->input->post('page_number');
    
    // Check if field already has news
    $existing = $this->db->get_where('news', [
        'field_id' => $field_id,
        'page_number' => $page_number
    ])->row();
    
    if($existing) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Field already has news. Please clear it first.'
        ]);
        return;
    }
    
    $data = [
        'title' => $this->input->post('title'),
        'category' => $this->input->post('category'),
        'reporter_id' => $this->input->post('reporter_id'),
        'status' => $this->input->post('status'),
        'content_preview' => $this->input->post('content_preview'),
        'content' => $this->input->post('content'),
        'field_id' => $field_id,
        'page_number' => $page_number,
        'created_at' => date('Y-m-d H:i:s'),
        'updated_at' => date('Y-m-d H:i:s')
    ];
    
    // Handle image upload
    if(!empty($_FILES['image']['name'])) {
        $config['upload_path'] = './uploads/news/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size'] = 2048;
        $config['encrypt_name'] = TRUE;
        
        $this->load->library('upload', $config);
        
        if($this->upload->do_upload('image')) {
            $upload_data = $this->upload->data();
            $data['image'] = $upload_data['file_name'];
        }
    }
    
    $this->db->insert('news', $data);
    $news_id = $this->db->insert_id();
    
    echo json_encode([
        'status' => 'success',
        'message' => 'News added to field successfully',
        'news_id' => $news_id
    ]);
}

// Clear field (set field_id and page_number to NULL)
public function clear_field() {
    $field_id = $this->input->post('field_id');
    $page = $this->input->post('page');
    
    $this->db->where('field_id', $field_id);
    $this->db->where('page_number', $page);
    $this->db->update('news', [
        'field_id' => NULL,
        'page_number' => NULL,
        'updated_at' => date('Y-m-d H:i:s')
    ]);
    
    echo json_encode([
        'status' => 'success',
        'message' => 'Field cleared successfully'
    ]);
}

// Other functions remain the same as previous answer

public function epaper_print()
{
    $data['page'] = $this->input->get('page'); // page still manual

    // MAIN NEWS (MASTER RECORD)
    $data['main_news'] = $this->db
        ->where('field_id', 1)
        ->get('news')
        ->row_array();

    // DATE FROM NEWS
    $data['paper_date'] = !empty($data['main_news']['updated_at'])
        ? $data['main_news']['updated_at']
        : date('Y-m-d');

    // CITY FROM NEWS
    $data['city'] = !empty($data['main_news']['city'])
        ? $data['main_news']['city']
        : '—';

    // SIDE NEWS
    $data['side_news'] = $this->db
        ->where_in('field_id', [2,3,4])
        ->get('news')
        ->result_array();

    // BOTTOM NEWS
    $data['bottom_news'] = $this->db
        ->where_in('field_id', [5,6,7,8,9,10])
        ->get('news')
        ->result_array();

    $this->load->view('admin/epaper_print', $data);
}

public function epaper_list()
{
    // Get filter parameters from POST/GET
    $city = $this->input->get('city');
    $status = $this->input->get('status');
    $date_range = $this->input->get('date_range');
    
    // Start building query
    $this->db->from('news');
    
    // Apply filters if they exist
    if (!empty($city)) {
        $this->db->where('city', $city);
    }
    
    if (!empty($status)) {
        $this->db->where('status', $status);
    }
    
    // Handle date range filter
    if (!empty($date_range)) {
        $dates = explode(' to ', $date_range);
        $start_date = $dates[0];
        $end_date = isset($dates[1]) ? $dates[1] : $dates[0];
        
        // If using publish_date field
        $this->db->where("DATE(publish_date) BETWEEN '$start_date' AND '$end_date'");
        // OR if using created_at field
        // $this->db->where("DATE(created_at) BETWEEN '$start_date' AND '$end_date'");
    }
    
    // Get the filtered data
    $data['news'] = $this->db->order_by('created_at', 'asc')->get()->result_array();
    
    // Also get all cities for the dropdown
    $data['cities'] = $this->db->select('DISTINCT(city)')->order_by('city', 'asc')->get('news')->result_array();
    
    $this->load->view('admin/header', $data);
    $this->load->view('admin/news_list', $data);
    $this->load->view('admin/footer');
}



}