<!DOCTYPE html>
<html lang="en">

<head>
  <!-- META -->
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <!-- TITLE -->
  <title><?php echo $page_title; ?></title>
  <!-- FONTS -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Courier+Prime:ital,wght@0,400;0,700;1,400;1,700&display=swap" rel="stylesheet">
  <!-- STYLESHEETS -->
  <!-- <link href="" rel="stylesheet" /> -->
  <!-- PAGE SPECIFIC STYLESHEETS -->
  <?php if (!empty($page_specific_stylesheet)): ?>
    <?php foreach ($page_specific_stylesheet as $stylesheet): ?>
      <link rel="stylesheet" href="<?php echo htmlspecialchars($stylesheet); ?>" />
    <?php endforeach; ?>
  <?php endif; ?>
</head>

<body>