<?php

class Allowance extends CI_Controller
{
    public function __construct()
    {
        parent:: __construct();
        
        $this->load->model('Allowance_model');
        $this->load->model('Allowance_model');
        $this->load->library('session');
    }

    public function index()
    {
        $this->load->view('allowance/index');
    }

    public function add()
    {
        $this->form_validation->set_rules('allowance_id', 'Allowances ID', 'trim|required');
        $this->form_validation->set_rules('payroll_employee_id', 'Payroll Employee ID', 'trim|required');
        $this->form_validation->set_rules('type', 'Type', 'trim|required');
        $this->form_validation->set_rules('amount', 'Amount', 'trim|required');
        $this->form_validation->set_rules('pay_period_start', 'Payroll Period Start', 'trim|required');
        $this->form_validation->set_rules('pay_period_end', 'Payroll Period End', 'trim|required');
        $this->form_validation->set_rules('created_by', 'Created By', 'trim|required');
        $this->form_validation->set_rules('date_created', 'Date Created', 'trim|required');
        $this->form_validation->set_rules('updated_by', 'Updated By', 'trim|required');
        $this->form_validation->set_rules('date_updated', 'Date Updated', 'trim|required');
        $this->form_validation->set_rules('deleted_by', 'Deleted By', 'trim|required');
        $this->form_validation->set_rules('is_deleted', 'Is Deleted', 'trim|required');

        if($this->form_validation->run())
            {
                $data =  array(

                    'allowance_id'=> $this->input->post('allowance_id'),
                    'payroll_employee_id' =>  $this->input->post('payroll_employee_id'),
                    'type' =>  $this->input->post('type'),
                    'amount' =>  $this->input->post('amount'),
                    'pay_period_start' =>  $this->input->post('pay_period_start'),
                    'pay_period_end' =>  $this->input->post('pay_period_end'),
                    'created_by' =>  $this->input->post('created_by'),
                    'date_created' =>  $this->input->post('date_created'),
                    'updated_by' =>  $this->input->post('updated_by'),
                    'date_updated' =>  $this->input->post('date_updated'),
                    'deleted_by' =>  $this->input->post('deleted_by'),
                    'is_deleted' =>  $this->input->post('is_deleted'),
                );


          $results = $this->Allowance_model->add($data);
        }
        $this->load->view('allowance/add'); 
    }
    public function update()
    {

    }

    public function delete()
    {

    }
     
}