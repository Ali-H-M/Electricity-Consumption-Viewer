<?php
require_once('config.php');

$selectedYear = isset($_GET['year']) ? intval($_GET['year']) : null;
$totalConsumption = null;
$error = null;
// Connect to DB
try {
  $pdo = new PDO(DBCONNSTRING, DBUSER, DBPASS);
  $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

  // Fetch all data grouped by sector and year
  $stmt = $pdo->query("SELECT Sector, Year, Value FROM consumption ORDER BY Sector, Year");
  $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

  // Organize into nested array: $consumption[Sector][Year] = Value
  $consumption = [];
  foreach ($rows as $row) {
    $consumption[$row['Sector']][$row['Year']] = $row['Value'];
  }

  // Handle total for selected year
  $totalConsumption = null;
  $error = null;

  if ($selectedYear) {
    $stmt = $pdo->prepare("SELECT SUM(Value) AS Total FROM consumption WHERE Year = :year");
    $stmt->execute(['year' => $selectedYear]);
    $result = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($result && $result['Total'] !== null) {
      $totalConsumption = number_format($result['Total'], 2);
    } else {
      $error = "No data available for the selected year.";
    }
  }
} catch (PDOException $e) {
  $error = "Database connection error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
  <title>Electricity Consumption</title>
  <meta charset="UTF-8">
  <link rel="stylesheet" href="css/style.css">
</head>

<body>


  <div class="w3-content w3-padding-large">

    <?php if (!empty($consumption)): ?>
      <?php foreach ($consumption as $sector => $data): ?>
        <h3 class="w3-wide"><?= htmlspecialchars($sector); ?></h3>
        <table class="w3-table-all">
          <tr>
            <th>Year</th>
            <th>Total Consumption (GWH)</th>
          </tr>
          <?php
          // If year selected, show only that year row if it exists
          if ($selectedYear !== null && isset($data[$selectedYear])): ?>
            <tr>
              <td><?= htmlspecialchars($selectedYear); ?></td>
              <td><?= htmlspecialchars(number_format($data[$selectedYear], 2)); ?></td>
            </tr>
            <?php
            // Else show all years
          else:
            foreach ($data as $year => $value): ?>
              <tr>
                <td><?= htmlspecialchars($year); ?></td>
                <td><?= htmlspecialchars(number_format($value, 2)); ?></td>
              </tr>
            <?php endforeach;
          endif;
          ?>
        </table>
        <hr>
      <?php endforeach; ?>

    <?php else: ?>
      <p>No data available.</p>
    <?php endif; ?>

    <!-- View by year section -->
    <div class="w3-light-grey w3-padding-large w3-margin-top w3-center" id="consumption">
      <h3 class="w3-center">Year Electricity Consumption</h3>
      <p>Enter the year and view the total electricity consumption for the year</p>
      <form action="consumption.php" method="GET" style="margin-left:200px; margin-right:200px">
        <div class="w3-section">
          <label>Consumption Year</label>
          <input type="number" name="year" min="2015" max="2022"
            value="<?= isset($_GET['year']) ? htmlspecialchars($_GET['year']) : 2022 ?>"
            class="w3-input w3-border w3-center">
        </div>
        <button type="submit" class="w3-button w3-block w3-round-large w3-blue">View Electricity Consumption</button>
      </form>

      <?php if ($selectedYear): ?>
        <div class="w3-margin-top w3-padding w3-white w3-card">
          <?php if ($error): ?>
            <p style="color:red;"><?= htmlspecialchars($error); ?></p>
          <?php else: ?>
            <p><strong>Total Electricity Consumption in <?= htmlspecialchars($selectedYear); ?>:</strong><br>
              <?= $totalConsumption; ?> GWH</p>
          <?php endif; ?>
        </div>
      <?php endif; ?>
    </div>

  </div>


</body>

</html>