<?php
include "classes/Account.php";
include "classes/Customer.php";

$accounts = [
    new Account("1001-001", "Savings Account", 25000.50),
    new Account("1001-002", "Checking Account", -1500.75),
    new Account("1001-003", "Payroll Account", 18500.00),
    new Account("1001-004", "Investment Account", -3200.00)
];

$customer = new Customer("Gabriel", "Canlas", $accounts);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MDTM Hands-On Mod4 - Objects & Classes</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <img src="images/bank_logo.jpg" class="logo">

    <h1><?php echo $customer->getFullName(); ?>'s Bank Accounts</h1>

    <table>
        <tr>
            <th>Account Number</th>
            <th>Account Type</th>
            <th>Balance</th>
        </tr>

        <?php foreach ($customer->getAccounts() as $account): ?>
            <tr>
                <td><?php echo $account->getAccountNumber(); ?></td>
                <td><?php echo $account->getAccountType(); ?></td>

                <?php if ($account->getBalance() >= 0): ?>
                    <td class="credit">
                        ₱<?php echo number_format($account->getBalance(), 2); ?>
                    </td>
                <?php else: ?>
                    <td class="overdrawn">
                        ₱<?php echo number_format($account->getBalance(), 2); ?>
                    </td>
                <?php endif; ?>
            </tr>
        <?php endforeach; ?>
    </table>
</div>

</body>
</html>
