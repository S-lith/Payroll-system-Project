<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="<? base_url('application/assets/favicon.ico') ?>">
    <title>Document</title>
</head>
<body>
    <h1 style="text-align: center;">Employee Data</h1>

    <?php if(validation_errors()): ?>
        <p style="color:red;"><?php echo validation_errors() ?></p>
    <?php endif; ?>

    
    <form action="<?= site_url('Payroll_records/add') ?>" method="post">
    <h3>Employee Details:</h3>

    <label for="">Payroll ID:</label> 
    <input type="text" name="payroll_id" id=""><br>

    <label for="">Payroll Employee ID:</label>
    <input type="text" name="payroll_employee_id" id=""><br>
    
    <label for="">Pay Period Start:</label>
    <input type="date" name="pay_period_start" id=""><br>

    <label for="">Pay Period End:</label>
    <input type="date" name="pay_period_end" id=""><br>
    
    <label for="">Gross Salary:</label>
    <input type="text" name="gross_salary" id=""><br>

    <label for="">Total Allowances:</label>
    <input type="text" name="total_allowances" id=""><br>
    
    <label for="">Total Deductions:</label>
    <input type="text" name="total_deductions" id=""><br>

    <label for="">Net Salary:</label>
    <input type="text" name="net_salary" id=""><br>
    
    <label for="">Payment Date:</label>
    <input type="date" name="payment_date" id=""><br>

    <label for="">Status:</label>
    <input type="text" name="stat" id=""><br>
    
    <label for="">Created By:</label>
    <input type="text" name="created_by" id=""><br>

    <label for="">Date Created:</label>
    <input type="date" name="date_created" id=""><br>
   
    <label for="">Updated By:</label>
    <input type="text" name="updated_by" id=""><br>

    <label for="">Date Updated:</label>
    <input type="date" name="date_updated" id=""><br>
   
    <label for="">Deleted By:</label>
    <input type="text" name="deleted_by" id=""><br>

    <label for="">Is Deleted</label>
    <input type="checkbox" name="is_deleted" id=""><br>

    <input type="submit" value="Add Records">

    </form>
</body>
</html>