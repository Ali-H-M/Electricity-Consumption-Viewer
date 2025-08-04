<?php
include('functions.php');
require_once('data.php');

$consumption = [
  "Domestic" => $domestic,
  "Agricultural" => $agricultural,
  "Commercial" => $commercial,
  "Industrial" => $industrial,
];


?>

<!DOCTYPE html>
<html lang="en">

<head>
  <title>Electricity Consumption</title>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="css/style.css">
</head>

<body>

  <!-- Header -->

  <header class="w3-display-container w3-content w3-center" style="max-width:1500px">

    <img class="w3-image" src="images/header.jpg" alt="art" width="1500px" height="100px">

    <div class="w3-display-middle w3-padding-large w3-border w3-wide w3-text-black w3-center"
      style="margin-top:-10px;background:rgba(255, 255, 255, 0.65)">
      <h1 class="w3-hide-medium w3-hide-small w3-xxlarge">Electricity Consumption</h1>
      <h5 class="w3-hide-large" style="white-space:nowrap">Electricity Consumption</h5>

      <div class="w3-center w3-hide-small w3-hide-medium" style="font-size:10px;">

      </div>
    </div>

    <div class="w3-bar w3-border w3-light-grey w3-round w3-display-bottommiddle w3-hide-small" style="bottom:-16px">
      <a href="home.php" class="w3-bar-item w3-button">Home</a>
      <a href="consumption.php" class="w3-bar-item w3-button">Consumption</a>
      <a href="#" class="w3-bar-item w3-button">Contact Us</a>
    </div>

    <div class="w3-center w3-light-grey w3-padding-16 w3-hide-large w3-hide-medium">
      <div class="w3-bar w3-border w3-light-grey">
        <a href="home.php" class="w3-bar-item w3-button">Home</a>
        <a href="consumption.php" class="w3-bar-item w3-button">Consumption</a>
        <a href="#" class="w3-bar-item w3-button">Contact Us</a>
      </div>
    </div>

  </header>

  <br><br>

  <!-- Page content -->
  <div class="w3-content w3-padding-large">
    <!-- Display array content -->

    <?php foreach ($consumption as $sector => $data): ?>
      <h3 class="w3-wide"><?= htmlspecialchars($sector); ?></h3>
      <table class="w3-table-all">
        <tr>
          <th>Year</th>
          <th>Total Consumption</th>
        </tr>
        <?php foreach ($data as $year => $value): ?>
          <tr>
            <td><?= htmlspecialchars($year); ?></td>
            <td><?= htmlspecialchars($value); ?></td>
          </tr>
        <?php endforeach; ?>
      </table>
      <hr>
    <?php endforeach; ?>

    <br><br>

    <h3 class="w3-wide">Domestic</h3>
    <table class="w3-table-all">

      <tr>
        <th>Year</th>
        <th>Total Consumption</th>
      </tr>

      <tr>
        <td>2015</td>
        <td>7626</td>
      </tr>

      <tr>
        <td>2016</td>
        <td>7643</td>
      </tr>

    </table>
    <hr>

    <br><br>
    <!--  Year form   -->
    <div class="w3-light-grey w3-padding-large w3-margin-top w3-center" id="consumption">
      <h3 class="w3-center">Year Electricity Consumption</h3>
      <p>Enter the year and view the total electricity consumption for the year</p>
      <form name='Year' action="consumption.php" method="GET" style="margin-left:200px; margin-right:200px">
        <div class="w3-section">
          <label>Consumption Year</label>
          <input type="number" id="year" name="year" min="2015" max="2022" value="2022"
            class="w3-input w3-border w3-center">
        </div>
        <button type="submit" class="w3-button w3-block w3-round-large w3-blue">View Electricity Consumption</button>
      </form>
    </div>
    <!--...........................................-->
  </div>

  <!-- Footer -->
  <footer class="w3-display-container w3-content w3-center" style="max-width:1500px">

    <img class="w3-image" src="images/footer.jpg" alt="art" width="1500px" height="100px">
    
    <div class="w3-display-middle w3-padding-large w3-border w3-wide w3-text-black w3-center"
      style="margin-top:3px;background:rgba(255, 255, 255, 0.65)">
      <div class="w3-center w3-hide-small w3-hide-medium" style="font-size:14px;">
        <p>Copyright &copy; 2024</p>
        <p><?php echo date('l, jS F Y, H:i A'); ?></p>
      </div>
    </div>

  </footer>

</body>

</html>