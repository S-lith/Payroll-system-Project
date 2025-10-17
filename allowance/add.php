<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="icon" type="image/x-icon" href="<? base_url('application/assets/favicon.ico') ?>">
    <title>Document</title>
</head>
<body>
    <h1 style="text-align: center;">Employee Allowance Data</h1>

    <?php if(validation_errors()): ?>
        <p style="color:red;"><?php echo validation_errors()  ?></p>
    <?php endif; ?>

    <form action="<?= site_url('Allowance/add') ?>" method="post">

    <label for="">Allowances ID</label>
    <input type="text" name="allowance_id" id=""><br>

    <label for="">Payroll Employee ID</label>
    <input type="text" name="payroll_employee_id" id=""><br>

    <label for="">Type</label>
    <input type="text" name="type" id=""><br>

    <label for="">Amount</label>
    <input type="text" name="amount" id=""><br>

    <label for="">Payroll Period Start</label>
    <input type="date" name="pay_period_start" id=""><br>

    <label for="">Payroll Period End</label>
    <input type="date" name="pay_period_end" id=""><br>

    <label for="">Created By</label>
    <input type="text" name="created_by" id=""><br>

    <label for="">Date Created</label>
    <input type="date" name="date_created" id=""><br>

    <label for="">Updated By</label>
    <input type="text" name="updated_by" id=""><br>

    <label for="">Date Updated</label>
    <input type="date" name="date_updated" id=""><br>

    <label for="">Deleted By</label>
    <input type="text" name="deleted_by" id=""><br>

    <label for="">Is Deleted</label>
    <input type="checkbox" name="is_deleted" id=""><br>

    <input type="submit" value="Add Employee Data">
    </form>
</body>
</html>