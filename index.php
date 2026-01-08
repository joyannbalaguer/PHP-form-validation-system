<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Form Validation</title>
<link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
  <h2>Form Validation</h2>
  <form class="form-grid" method="post" action="process.php">
    <label for="name">Name *</label>
    <input type="text" name="name" placeholder="Enter your name" value="<?php echo isset($_GET['name']) ? htmlspecialchars($_GET['name']) : ''; ?>">

    <label for="email">Email *</label>
    <input type="text" name="email" placeholder="Enter your email" value="<?php echo isset($_GET['email']) ? htmlspecialchars($_GET['email']) : ''; ?>">

    <label for="website">Website *</label>
    <input type="text" name="website" placeholder="Enter website link" value="<?php echo isset($_GET['website']) ? htmlspecialchars($_GET['website']) : ''; ?>">

    <label for="phone">Phone *</label>
    <input type="text" name="phone" placeholder="09XXXXXXXXX" value="<?php echo isset($_GET['phone']) ? htmlspecialchars($_GET['phone']) : ''; ?>">

    <button type="submit">Submit</button>
  </form>

  <?php if (isset($_GET['output'])): ?>
  <div id="output" style="color: <?php echo $_GET['color']; ?>">
    <?php echo nl2br(htmlspecialchars($_GET['output'])); ?>
  </div>
  <?php else: ?>
  <div id="output">Fill out the form to see your data</div>
  <?php endif; ?>
</div>
</body>
</html>
