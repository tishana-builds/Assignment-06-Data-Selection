<?php
$packages = [
    'Basic' => 760,
    'Web Lite' => 1520,
    'Any Blast' => 2340,
    'Family Plan' => 3790
];

$clientName = $_POST['client_name'] ?? '';
$accountNumber = $_POST['account_number'] ?? '';
$connectionType = $_POST['connection_type'] ?? '';
$package = $_POST['package'] ?? '';
$extraGB = $_POST['extra_gb'] ?? '';

$bill = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $clientName = trim($clientName);
    $accountNumber = trim($accountNumber);
    $validatedGB = filter_var($extraGB, FILTER_VALIDATE_INT);

    if (
        $clientName === '' ||
        $accountNumber === '' ||
        $validatedGB === false ||
        $validatedGB < 0 ||
        !isset($packages[$package]) ||
        !in_array($connectionType, ['4G', 'Fiber'], true)
    ) {
        $error = 'Please fill in all details correctly.';
    } else {
        $extraGB = $validatedGB;
        $monthlyRental = $packages[$package];
        $connectionRental = ($connectionType === 'Fiber') ? 760 : 0;

        $extraCharge = 0;
        $remaining = $extraGB;

        $gb = min($remaining, 4);
        $extraCharge += $gb * 100;
        $remaining -= $gb;

        $gb = min($remaining, 15);
        $extraCharge += $gb * 85;
        $remaining -= $gb;

        $gb = min($remaining, 30);
        $extraCharge += $gb * 75;
        $remaining -= $gb;

        if ($remaining > 0) {
            $extraCharge += $remaining * 60;
        }

        $total = $connectionRental + $monthlyRental + $extraCharge;

        $bill = [
            'connectionRental' => $connectionRental,
            'monthlyRental' => $monthlyRental,
            'extraCharge' => $extraCharge,
            'total' => $total
        ];
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Internet Usage Bill</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <main class="page">
        <h1>Internet Usage Bill</h1>

        <form class="input-form" method="post" action="">
            <div class="form-row">
                <label for="client_name">Client's name</label>
                <input type="text" id="client_name" name="client_name"
                       value="<?= htmlspecialchars($clientName) ?>" required>
            </div>

            <div class="form-row">
                <label for="account_number">Account number</label>
                <input type="text" id="account_number" name="account_number"
                       value="<?= htmlspecialchars($accountNumber) ?>" required>
            </div>

            <div class="form-row">
                <span class="row-title">Type</span>
                <div class="radio-options">
                    <label>
                        <input type="radio" name="connection_type" value="4G"
                            <?= $connectionType === '4G' ? 'checked' : '' ?> required>
                        4G
                    </label>
                    <label>
                        <input type="radio" name="connection_type" value="Fiber"
                            <?= $connectionType === 'Fiber' ? 'checked' : '' ?>>
                        Fiber
                    </label>
                </div>
            </div>

            <div class="form-row">
                <label for="package">Internet Package</label>
                <select id="package" name="package" required>
                    <option value="">Select a package</option>
                    <?php foreach ($packages as $name => $rental): ?>
                        <option value="<?= htmlspecialchars($name) ?>"
                            <?= $package === $name ? 'selected' : '' ?>>
                            <?= htmlspecialchars($name) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="form-row">
                <label for="extra_gb">Extra GB used</label>
                <input type="number" id="extra_gb" name="extra_gb"
                       min="0" step="1" value="<?= htmlspecialchars((string)$extraGB) ?>" required>
            </div>

            <div class="button-row">
                <button type="submit" name="calculate">Calculate</button>
            </div>
        </form>

        <?php if ($error !== ''): ?>
            <p class="error"><?= htmlspecialchars($error) ?></p>
        <?php endif; ?>

        <?php if ($bill !== null): ?>
            <section class="bill">
                <h2>Internet Usage Bill of Account Number
                    <?= htmlspecialchars($accountNumber) ?>
                </h2>

                <p><strong>Customer Name :</strong> <?= htmlspecialchars($clientName) ?></p>
                <p><strong>Internet Package :</strong> <?= htmlspecialchars($package) ?></p>

                <table>
                    <thead>
                        <tr>
                            <th>Details</th>
                            <th>Units</th>
                            <th>Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>Rental : <?= htmlspecialchars($connectionType) ?></td>
                            <td></td>
                            <td>Rs. <?= number_format($bill['connectionRental'], 0) ?></td>
                        </tr>
                        <tr>
                            <td>Monthly Rental</td>
                            <td></td>
                            <td>Rs. <?= number_format($bill['monthlyRental'], 0) ?></td>
                        </tr>
                        <tr>
                            <td>Extra GB used</td>
                            <td><?= number_format($extraGB) ?></td>
                            <td>Rs. <?= number_format($bill['extraCharge'], 0) ?></td>
                        </tr>
                    </tbody>
                    <tfoot>
                        <tr>
                            <th>Total</th>
                            <th></th>
                            <th>Rs. <?= number_format($bill['total'], 0) ?></th>
                        </tr>
                    </tfoot>
                </table>
            </section>
        <?php endif; ?>
    </main>
</body>
</html>
