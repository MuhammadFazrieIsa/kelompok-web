<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>PHP Timer with For Loop</title>
  <style>
    body, html {
      height: 100%;
      margin: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      font-family: Arial, sans-serif;
      text-align: center;
    }

    .large-number {
      font-size: 300px;
      font-weight: bold;
      margin: 10px 0;
    }
  </style>

  <!-- Meta refresh every 1 second -->
  <meta http-equiv="refresh" content="1">
</head>
<body>

  <div id="number-container" class="large-number">
    <?php
      session_start();

      // Initialize or reset the number if it's the first time or page reload
      if (!isset($_SESSION['number'])) {
          $_SESSION['number'] = 0;
      }

      // Loop to simulate timer logic
      for ($i = 0; $i < 1; $i++) {  // Here you control how many times to increment
          // Increment the number in each iteration
          $_SESSION['number']++;
      }

      // Display the current value of the number
      echo $_SESSION['number'];
    ?>
  </div>

</body>
</html>
