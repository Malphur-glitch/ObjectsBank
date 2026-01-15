<?php
require_once __DIR__ .'/classes/Customer.php';
require_once __DIR__ .'/classes/Account.php';

$accounts = [
    new Account(20774872, 'Checking', 250.00),
    new Account(10027268, 'Checking', 500.00),
    new Account(67891930, 'Savings', 1500.00),
    new Account(46722055, 'Savings', 750.00),
];

$customer = new Customer('Jane', 'Doe', 'jdoe@gmail.com', 'pazz123', $accounts);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bank Accounts</title>
    <link rel="stylesheet" href="../styles/style.css">
</head>

<body>

<?php include __DIR__ .'/includes/header.php';?>

<h1>Name: <?= $customer->getFullName() ?></h1>

<h2>Account Balances </h2>
<table>
    <tr>
        <th>Account Number</th>
        <th>Account Type</th>
        <th>Balance</th>
    </tr>

    <?php foreach($customer->accounts as $account): ?>
    <tr>
        <td><?= $account->number ?></td>
        <td><?= $account->type ?></td>
        
        <td class="<?= $account->getBalance() >= 0 ? 'credit' : 'overdrawn' ?>">
            ₱<?= number_format($account->getBalance(), 2) ?>
        </td>
    </tr>
    <?php endforeach; ?>

</table>


</body>

<footer>
<?php include __DIR__ .'/includes/footer.php'; ?>
</footer>
</html>