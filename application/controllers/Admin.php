<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper(array('url', 'form'));
    }

    public function index() {
        // If already logged in, go to dashboard
        if ($this->session->userdata('admin_logged_in')) {
            redirect('admin/dashboard');
        }
        $data['title'] = 'Admin Login';
        $this->load->view('admin/login', $data);
    }

    public function login_process() {
        $email = $this->input->post('email');
        $password = $this->input->post('password');

        $query = $this->db->get_where('admin_users', ['email' => $email]);
        $user = $query->row();

        if ($user && password_verify($password, $user->password)) {
            $this->session->set_userdata([
                'admin_id' => $user->admin_id,
                'email' => $user->email,
                'admin_logged_in' => TRUE
            ]);
            redirect('admin/dashboard');
        } else {
            $this->session->set_flashdata('error', 'Invalid email or password');
            redirect('admin');
        }
    }

    public function dashboard() {
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin');
        }
        $data['title'] = 'Admin Dashboard';
        $data['active_menu'] = 'dashboard';
        $this->load->view('admin/layouts/header', $data);
        $this->load->view('admin/layouts/sidebar', $data);
        $this->load->view('admin/dashboard', $data);
        $this->load->view('admin/layouts/footer', $data);
}

    public function logout() {
        $this->session->sess_destroy();
        redirect('admin');
    }


    //Noice Management

    public function add_notice() {
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin');
        }
        $data['title'] = 'Add Notice';
        // $this->load->view('admin/header', $data);
        $this->load->view('admin/layouts/header', $data);
        $this->load->view('admin/layouts/sidebar', $data);
        $this->load->view('admin/notices/add_notice', $data);
        $this->load->view('admin/layouts/footer', $data);
    }

   public function upload_notice() {
    if (!$this->session->userdata('admin_logged_in')) {
        redirect('admin');
    }

    $title = $this->input->post('title');

    $config['upload_path'] = './uploads/notices/';
    $config['allowed_types'] = 'pdf|doc|docx|jpg|png';
    $config['max_size'] = 4048; // 4MB limit

    // Create folder if not exists
    if (!is_dir($config['upload_path'])) {
        mkdir($config['upload_path'], 0777, TRUE);
    }

    $this->load->library('upload', $config);

    if (!$this->upload->do_upload('notice_file')) {
        $error = $this->upload->display_errors();
        $this->session->set_flashdata('error', $error);
        redirect('admin/notices/add_notice');
    } else {
        $uploadData = $this->upload->data();
        $file_name = $uploadData['file_name'];

        $data = [
            'title' => $title,
            'file' => $file_name,
            'date' => date('Y-m-d')
        ];

        $this->db->insert('notices', $data);

        $this->session->set_flashdata('success', 'Notice uploaded successfully!');
        redirect('admin/notices/add_notice');
    }
}


public function manage_notices() {
    if (!$this->session->userdata('admin_logged_in')) {
        redirect('admin');
    }
    $data['title'] = 'Manage Notices';
    $data['notices'] = $this->db->order_by('date', 'DESC')->get('notices')->result();

    $this->load->view('admin/layouts/header', $data);
    $this->load->view('admin/layouts/sidebar', $data);
    $this->load->view('admin/notices/manage_notices', $data);
    $this->load->view('admin/layouts/footer', $data);
}

public function edit_notice($id) {
    if (!$this->session->userdata('admin_logged_in')) {
        redirect('admin');
    }

    $data['title'] = 'Edit Notice';
    $data['notice'] = $this->db->get_where('notices', ['notice_id' => $id])->row();

    if (!$data['notice']) {
        $this->session->set_flashdata('error', 'Notice not found!');
        redirect('admin/notices/manage_notices');
    }

    $this->load->view('admin/layouts/header', $data);
    $this->load->view('admin/layouts/sidebar', $data);
    $this->load->view('admin/notices/edit_notice', $data);
    $this->load->view('admin/layouts/footer', $data);
}

public function update_notice($id) {
    if (!$this->session->userdata('admin_logged_in')) {
        redirect('admin');
    }

    $title = $this->input->post('title');

    $data = ['title' => $title];

    // Check if a new file is uploaded
    if (!empty($_FILES['notice_file']['name'])) {
        $config['upload_path'] = './uploads/notices/';
        $config['allowed_types'] = 'pdf|doc|docx|jpg|png';
        $config['max_size'] = 4048; // 4MB limit

        // Create folder if not exists
        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, TRUE);
        }

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('notice_file')) {
            $error = $this->upload->display_errors();
            $this->session->set_flashdata('error', $error);
            redirect('admin/notices/edit_notice/' . $id);
        } else {
            // Delete old file
            $old_notice = $this->db->get_where('notices', ['notice_id' => $id])->row();
            if ($old_notice) {
                $old_file_path = './uploads/notices/' . $old_notice->file;
                if (file_exists($old_file_path)) {
                    unlink($old_file_path);
                }
            }

            $uploadData = $this->upload->data();
            $data['file'] = $uploadData['file_name'];
        }
    }

    $this->db->where('notice_id', $id);
    $this->db->update('notices', $data);

    $this->session->set_flashdata('success', 'Notice updated successfully!');
    redirect('admin/manage_notices');
}
public function delete_notice($id)
{
    if (!$this->session->userdata('admin_logged_in')) {
        redirect('admin');
    }

    // Fetch the notice using the passed $id
    $notice = $this->db->get_where('notices', ['notice_id' => $id])->row();

    if ($notice) {
        // Delete the file from the server
        $file_path = './uploads/notices/' . $notice->file;
        if (file_exists($file_path)) {
            unlink($file_path);
        }

        // Delete from database
        $this->db->delete('notices', ['notice_id' => $id]);

        $this->session->set_flashdata('success', 'Notice deleted successfully!');
    } else {
        $this->session->set_flashdata('error', 'Notice not found!');
    }

    redirect('admin/notices/manage_notices');
}

// Code For Gallery Management

public function add_image() {
    if (!$this->session->userdata('admin_logged_in')) {
        redirect('admin');
    }
    $data['title'] = 'Add Image';
    $this->load->view('admin/layouts/header', $data);
    $this->load->view('admin/layouts/sidebar', $data);
    $this->load->view('admin/gallery/add_image', $data);
    $this->load->view('admin/layouts/footer', $data);
}
public function upload_image() {
    if (!$this->session->userdata('admin_logged_in')) {
        redirect('admin');
    }

    $title = $this->input->post('title');

    $config['upload_path'] = './uploads/gallery/';
    $config['allowed_types'] = 'jpg|jpeg|png|gif';
    $config['max_size'] = 5120; // 5MB limit

    // Create folder if not exists
    if (!is_dir($config['upload_path'])) {
        mkdir($config['upload_path'], 0777, TRUE);
    }

    $this->load->library('upload', $config);

    if (!$this->upload->do_upload('image_url')) {
        $error = $this->upload->display_errors();
        $this->session->set_flashdata('error', $error);
        redirect('admin/add_image');
    } else {
        $uploadData = $this->upload->data();
        $file_name = $uploadData['file_name'];

        $data = [
            'title' => $title,
            'image_url' => $file_name,
            'status' => 1
        ];

        $this->db->insert('gallery', $data);

        $this->session->set_flashdata('success', 'Image uploaded successfully!');
        redirect('admin/add_image');
    }
}

public function manage_gallery() {
    if (!$this->session->userdata('admin_logged_in')) {
        redirect('admin');
    }
    $data['title'] = 'Manage Gallery';
    $data['gallery'] = $this->db->order_by('id', 'DESC')->where('status', 1)->get('gallery')->result();
    $this->load->view('admin/layouts/header', $data);
    $this->load->view('admin/layouts/sidebar', $data);
    $this->load->view('admin/gallery/manage_gallery', $data);
    $this->load->view('admin/layouts/footer', $data);
}

//Code For Team Management

public function add_team() 
{
    if (!$this->session->userdata('admin_logged_in')) {
        redirect('admin');
    }
    $data['title'] = 'Add Team Member';
    $this->load->view('admin/layouts/header', $data);
    $this->load->view('admin/layouts/sidebar', $data);
    $this->load->view('admin/team/add_team', $data);
    $this->load->view('admin/layouts/footer', $data);
}

public function upload_team_member() {
    if (!$this->session->userdata('admin_logged_in')) {
        redirect('admin');
    }

    $name = $this->input->post('name');
    $designation = $this->input->post('designation');

    $config['upload_path'] = './uploads/team/';
    $config['allowed_types'] = 'jpg|jpeg|png|gif';
    $config['max_size'] = 5120; // 5MB limit

    // Create folder if not exists
    if (!is_dir($config['upload_path'])) {
        mkdir($config['upload_path'], 0777, TRUE);
    }

    $this->load->library('upload', $config);

    $file_name = '';

    // ✅ Only try upload if a file was selected
    if (!empty($_FILES['photo']['name'])) {
        if ($this->upload->do_upload('photo')) {
            $uploadData = $this->upload->data();
            $file_name = $uploadData['file_name'];
        } else {
            // Optional: set an error message but continue without image
            $this->session->set_flashdata('error', $this->upload->display_errors());
        }
    }

    // ✅ Insert record (with or without image)
    $data = [
        'name' => $name,
        'designation' => $designation,
        'photo' => $file_name,
        'employee_type' => 1,
        'status' => 1
    ];

    $this->db->insert('team', $data);

    $this->session->set_flashdata('success', 'Team member added successfully!');
    redirect('admin/add_team');
}



public function manage_team() {
    if (!$this->session->userdata('admin_logged_in')) {
        redirect('admin');
    }
    $data['title'] = 'Manage Team';
    $data['team_members'] = $this->db->order_by('id', 'DESC')->get('team')->result();

    $this->load->view('admin/layouts/header', $data);
    $this->load->view('admin/layouts/sidebar', $data);
    $this->load->view('admin/team/manage_team', $data);
    $this->load->view('admin/layouts/footer', $data);
}

public function edit_team($id) {
    if (!$this->session->userdata('admin_logged_in')) {
        redirect('admin');
    }

    $data['title'] = 'Edit Team Member';
    $data['member'] = $this->db->get_where('team', ['id' => $id])->row();

    if (!$data['member']) {
        $this->session->set_flashdata('error', 'Team member not found!');
        redirect('admin/manage_team');
    }

    $this->load->view('admin/layouts/header', $data);
    $this->load->view('admin/layouts/sidebar', $data);
    $this->load->view('admin/team/edit_team', $data);
    $this->load->view('admin/layouts/footer', $data);
}

public function update_team($id) {
    if (!$this->session->userdata('admin_logged_in')) {
        redirect('admin');
    }

    $name = $this->input->post('name');
    $designation = $this->input->post('designation');
    $employee_type = $this->input->post('employee_type');
    $status = $this->input->post('status');

    $data = [
        'name' => $name,
        'designation' => $designation,
        'employee_type' => $employee_type,
        'status' => $status
    ];

    // Check if a new photo is uploaded
    if (!empty($_FILES['photo']['name'])) {
        $config['upload_path'] = './uploads/team/';
        $config['allowed_types'] = 'jpg|jpeg|png|gif';
        $config['max_size'] = 5120; // 5MB limit

        // Create folder if not exists
        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0777, TRUE);
        }

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('photo')) {
            $error = $this->upload->display_errors();
            $this->session->set_flashdata('error', $error);
            redirect('admin/edit_team/' . $id);
        } else {
            // Delete old photo
            $old_member = $this->db->get_where('team', ['id' => $id])->row();
            if ($old_member) {
                $old_file_path = './uploads/team/' . $old_member->photo;
                if (file_exists($old_file_path)) {
                    unlink($old_file_path);
                }
            }

            $uploadData = $this->upload->data();
            $data['photo'] = $uploadData['file_name'];
        }
    }

    $this->db->where('id', $id);
    $this->db->update('team', $data);

    $this->session->set_flashdata('success', 'Team member updated successfully!');
    redirect('admin/manage_team');
}

} //end of Controller
