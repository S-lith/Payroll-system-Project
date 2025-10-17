<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div>

        <h3 class="mt-3">
            Employee Payroll Records
        </h3>

        
        <div style="margin: 20px;">
            <a class="btn btn-primary" href="<?= site_url('Payroll_records/add') ?>">Add Data</a>
        </div>

        
        
        <div style="margin: 20px;">
            <?php 
                if($this->session->flashdata('msg'))
                {
                    echo $this->session->flashdata('msg');
                }
                ?>
             <table class="table">
                <thead>
                    <tr>
                        <th>Payroll ID</th>
                        <th>Payroll Employee ID</th>
                        <th>Payroll Period Start</th>
                        <th>Payroll Period End</th>
                        <th>Gross Salary</th>
                        <th>Total Allowance</th>
                        <th>Total Deduction</th>
                        <th>Net Salary</th>
                        <th>Payment Date</th>
                        <th>Status</th>
                        <th>Created By</th>
                        <th>Date Created</th>
                        <th>Updated By</th>
                        <th>Date Updated</th>
                        <th>Deleted By</th>
                        <th>Is Deleted</th>
                        <th>Option</th>
                    </tr>
                </thead>

                <tbody>
                    <?php 
                    foreach($users as $user):
                    ?>
                
                        <tr>
                            <td><?= $user->payroll_id ?></td>
                            <td><?= $user->payroll_employee_id ?></td>
                            <td><?= $user->pay_period_start ?></td>
                            <td><?= $user->pay_period_end ?></td>
                            <td><?= $user->gross_salary ?></td>
                            <td><?= $user->total_allowances ?></td>
                            <td><?= $user->total_deductions ?></td>
                            <td><?= $user->net_salary ?></td>
                            <td><?= $user->payment_date ?></td>
                            <td><?= $user->stat ?></td>
                            <td><?= $user->created_by ?></td>
                            <td><?= $user->date_created ?></td>
                            <td><?= $user->updated_by ?></td>
                            <td><?= $user->date_updated ?></td>
                            <td><?= $user->deleted_by ?></td>
                            <td><?= $user->is_deleted ?></td>
                            <td>
                                <a href="<?= site_url('Payroll_records/update/' . $user->id) ?>">Edit</a> | 
                                <a href="<?= site_url('Payroll_records/delete/' . $user->id) ?>" onclick="return confirm('Are you sure you want to delete this record?')">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                </tbody>
             </table>
        </div>
        <div>

        </div>
</body>
</html>