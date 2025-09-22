<?php include 'config/database.php'?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Document</title>
  
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  
  <link rel="stylesheet" href="./index.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=LXGW+Marker+Gothic&family=Montserrat:ital,wght@0,100..900;1,100..900&family=Varela+Round&display=swap" rel="stylesheet">
</head>
<body>

  <nav>
    <div class="flex bg-[#eeeeee] w-full justify-around items-center p-5">

      <div class="sr-only sm:not-sr-only">
        <a href="index.php"><img src="images/jollibee-logo.png" alt="Jollibee" width="128px"></a>
      </div>
      
      <div class="w-[248px] flex justify-between items-center">
        <a href="index.php" class="hover:underline">Home</a>
        <a href="feedback.php" class="hover:underline">Feedback</a>
        <a href="about.php" class="hover:underline">About</a>
      </div>
      
    </div>
  </nav>

  <main>