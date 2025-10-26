<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class JnUHall extends CI_Controller {
	   public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->library('session');
        $this->load->helper(array('url', 'form'));
    }

	public function index()
	{
		$this->load->view('header');
		$data['gallery'] = $this->db->order_by('id', 'DESC')->where('status', 1)->get('gallery')->result();
		$data['notices'] = $this->db->order_by('notice_id', 'DESC')->get('notices')->result();
		$data['team_members'] = $this->db->order_by('id', 'ASC')->where('employee_type', 1)->where('status', 1)->get('team')->result();
		$this->load->view('home', $data);
		$this->load->view('footer');
	}
	public function about()
	{
		$this->load->view('header');
		$this->load->view('about');
		$this->load->view('footer');
	}

	public function notices()
	{
		$this->load->view('header');
		$data['notices'] = $this->db->order_by('notice_id', 'DESC')->get('notices')->result();
		$this->load->view('notices', $data);
		$this->load->view('footer');
	}

	public function gallery()
	{
		$this->load->view('header');
		$data['gallery'] = $this->db->order_by('id', 'DESC')->where('status', 1)->get('gallery')->result();
		$this->load->view('gallery', $data);
		$this->load->view('footer');
	}
	public function administration()
	{
		$this->load->view('header');
		$data['team_members_provost'] = $this->db->order_by('rank', 'ASC')
		->where('designation', 'Provost')->where('employee_type', 1)->where('status', 1)
		->get('team')->result();

		$data['team_members_House_Tutor'] = $this->db->order_by('rank', 'ASC')
		->where('designation', 'House Tutor')->where('employee_type', 1)->where('status', 1)
		->get('team')->result();

		$data['team_members_Assistant_House_Tutors'] = $this->db->order_by('rank', 'ASC')
		->where('designation', 'Assistant House Tutor')->where('employee_type', 1)->where('status', 1)
		->get('team')->result();

		$data['team_members_officers'] = $this->db->order_by('rank', 'ASC')
		->where('designation', 'Section Officer')
		->or_where('designation', 'Assistant Registrar')
		->or_where('designation', 'Deputy Registrar')
		->or_where('designation', 'Office Secretary Cum Computer Operator')
		->where('employee_type', 1)->where('status', 1)->get('team')->result();

		$this->load->view('administration', $data);
		$this->load->view('footer');
	}

	public function provost_list()
	{
		$this->load->view('header');
		$data['provosts_list'] = $this->db->order_by('id', 'DESC')
		->where('employee_type', 2)->where('status', 1)
		->get('team')->result();
		$this->load->view('provost_list', $data);
		$this->load->view('footer');
	}
}
