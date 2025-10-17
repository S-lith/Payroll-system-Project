<?php

class Deduction extends CI_Controller
{
    public function __construct()
    {
        parent:: __construct();
        
        $this->load->model('Deduction_model');
    }

    public function index()
    {
        $this->load->view('deduction/index');
    }

    public function add()
    {
        $this->form_validation->set_rules('deduction_id', 'Deduction ID', 'trim|required');
        $this->form_validation->set_rules('payroll_employee_id', 'Payroll Employee ID', 'trim|required');
        $this->form_validation->set_rules('type', 'Type', 'trim|required');
        $this->form_validation->set_rules('amount', 'Amount', 'trim|required');
        $this->form_validation->set_rules('pay_period_start', 'Payroll Period Start', 'trim|required');
        $this->form_validation->set_rules('pay_period_end', 'Payroll Period End', 'trim|required');

        if($this->form_validation->run())
            {
                $data =  array(

                    'deduction_id'=> $this->input->post('deduction_id'),
                    'payroll_employee_id' =>  $this->input->post('payroll_employee_id'),
                    'type' =>  $this->input->post('type'),
                    'amount' =>  $this->input->post('amount'),
                    'pay_period_start' =>  $this->input->post('pay_period_start'),
                    'pay_period_end' =>  $this->input->post('pay_period_end'),

                );

          $results = $this->Deduction_model->add($data);
        }
        $this->load->view('deduction/add'); 
    }
    public function update()
    {

    }

    public function delete()
    {

    }
     
}



