<?php

class Payroll_records extends CI_Controller
{
    public function __construct()
    {
        parent::__construct(); 
        $this->load->model('Payroll_model');
        $this->load->library('session');
    }
    public function index()
    {
        $data['users'] = $this->Payroll_model->rows();
        $this->load->view('templates/header', $data);
        $this->load->view('templates/nav', $data);
        $this->load->view('payroll_records/index', $data);
        $this->load->view('templates/footer', $data);
    }

    public function add()
    {
        $this->form_validation->set_rules('payroll_id', 'Payroll ID', 'trim|required');
        $this->form_validation->set_rules('payroll_employee_id', 'Payroll Employee ID', 'trim|required');
        $this->form_validation->set_rules('pay_period_start', 'Payroll Period Start', 'trim|required');
        $this->form_validation->set_rules('pay_period_end', 'Payroll Period End', 'trim|required');
        $this->form_validation->set_rules('gross_salary', 'Gross Salary', 'trim|required');
        $this->form_validation->set_rules('total_allowances', 'Total Allowance', 'trim|required');
        $this->form_validation->set_rules('total_deductions', 'Total Deduction', 'trim|required');
        $this->form_validation->set_rules('net_salary', 'Net Salary', 'trim|required');
        $this->form_validation->set_rules('payment_date', 'Payment Date', 'trim|required');
        $this->form_validation->set_rules('stat', 'Status', 'trim|required');
        $this->form_validation->set_rules('created_by', 'Created By', 'trim|required');
        $this->form_validation->set_rules('date_created', 'Date Created', 'trim|required');
        $this->form_validation->set_rules('updated_by', 'Updated By', 'trim|required');
        $this->form_validation->set_rules('date_updated', 'Date Updated', 'trim|required');
        $this->form_validation->set_rules('deleted_by', 'Deleted By', 'trim|required');
        $this->form_validation->set_rules('is_deleted', 'Is Deleted', 'trim|required');
        
        if($this->form_validation->run())
        {
            $data = array(
                'payroll_id' => $this->input->post('payroll_id'),
                'payroll_employee_id' => $this->input->post('payroll_employee_id'),
                'pay_period_start' => $this->input->post('pay_period_start'),
                'pay_period_end' => $this->input->post('pay_period_end'),
                'gross_salary' => $this->input->post('gross_salary'),
                'total_allowances' => $this->input->post('total_allowances'),
                'total_deductions' => $this->input->post('total_deductions'),
                'net_salary' => $this->input->post('net_salary'),
                'payment_date' => $this->input->post('payment_date'),
                'stat' => $this->input->post('stat'),
                'created_by' => $this->input->post('created_by'),
                'date_created' => $this->input->post('date_created'),
                'updated_by' => $this->input->post('updated_by'),
                'date_updated' => $this->input->post('date_updated'),
                'deleted_by' => $this->input->post('deleted_by'),
                'is_deleted' => $this->input->post('is_deleted'),
            );

          $results = $this->Payroll_model->add($data);

            if ($results)
            {
            $this->session->set_flashdata('msg', 'Successfully added a record');
            redirect('Payroll_records');
            }
            else
            {
              $this->session->set_flashdata('msg', 'You have failed to added a record');
              redirect('Payroll_records/add');
            }
        }
          $this->load->view('templates/header');
          $this->load->view('templates/nav');
          $this->load->view('payroll_records/add'); 
          $this->load->view('templates/footer');
    }

    public function update($id)
    { 
        $this->form_validation->set_rules('payroll_id', 'Payroll ID', 'trim|required');
        $this->form_validation->set_rules('payroll_employee_id', 'Payroll Employee ID', 'trim|required');
        $this->form_validation->set_rules('pay_period_start', 'Payroll Period Start', 'trim|required');
        $this->form_validation->set_rules('pay_period_end', 'Payroll Period End', 'trim|required');
        $this->form_validation->set_rules('gross_salary', 'Gross Salary', 'trim|required');
        $this->form_validation->set_rules('total_allowances', 'Total Allowance', 'trim|required');
        $this->form_validation->set_rules('total_deductions', 'Total Deduction', 'trim|required');
        $this->form_validation->set_rules('net_salary', 'Net Salary', 'trim|required');
        $this->form_validation->set_rules('payment_date', 'Payment Date', 'trim|required');
        $this->form_validation->set_rules('stat', 'Status', 'trim|required');
        $this->form_validation->set_rules('created_by', 'Created By', 'trim|required');
        $this->form_validation->set_rules('date_created', 'Date Created', 'trim|required');
        $this->form_validation->set_rules('updated_by', 'Updated By', 'trim|required');
        $this->form_validation->set_rules('date_updated', 'Date Updated', 'trim|required');
        $this->form_validation->set_rules('deleted_by', 'Deleted By', 'trim|required');
        $this->form_validation->set_rules('is_deleted', 'Is Deleted', 'trim|required');

        if ($this->form_validation->run())
        {
            $data = array(
                'payroll_id' => $this->input->post('payroll_id'),
                'payroll_employee_id' => $this->input->post('payroll_employee_id'),
                'pay_period_start' => $this->input->post('pay_period_start'),
                'pay_period_end' => $this->input->post('pay_period_end'),
                'gross_salary' => $this->input->post('gross_salary'),
                'total_allowances' => $this->input->post('total_allowances'),
                'total_deductions' => $this->input->post('total_deductions'),
                'net_salary' => $this->input->post('net_salary'),
                'payment_date' => $this->input->post('payment_date'),
                'stat' => $this->input->post('stat'),
                'created_by' => $this->input->post('created_by'),
                'date_created' => $this->input->post('date_created'),
                'updated_by' => $this->input->post('updated_by'),
                'date_updated' => $this->input->post('date_updated'),
                'deleted_by' => $this->input->post('deleted_by'),
                'is_deleted' => $this->input->post('is_deleted'),
            );

          $results = $this->Payroll_model->update($data, $id);

            if ($results)
            {
            $this->session->set_flashdata('msg', 'Successfully updated a record');
            redirect('Payroll_records');
            }
            else
            {
              $this->session->set_flashdata('msg', 'You have failed to update a record');
              redirect('Payroll_records/update'.$id);
            }
        }
          $data['user'] = $this->Payroll_model->row($id);
          $this->load->view('templates/header', $data);
          $this->load->view('templates/nav', $data);
          $this->load->view('payroll_records/update', $data); 
          $this->load->view('templates/footer', $data);
    }

    public function delete($id)
    {
        $results = $this->Payroll_model->delete($id);

        if ($results)
        {
            $this->session->set_flashdata('msg', 'Successfully deleted a record');
            redirect('Payroll_records');
        }
        else
        {
            $this->session->set_flashdata('msg', 'You have failed to delete a record');
            redirect('Payroll_records');
        }
    }
}