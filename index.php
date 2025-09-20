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
    <div class="flex bg-[#eeeeee] justify-around items-center p-5">

      <div>
        <a href="#"><img src="images/jollibee-logo.png" alt="Jollibee" width="128px"></a>
      </div>
      
      <div class="w-[248px] flex justify-between items-center">
        <a href="#" class="hover:underline">Home</a>
        <a href="feedback.php" class="hover:underline">Feedback</a>
        <a href="about.php" class="hover:underline">About</a>
      </div>
      
    </div>
  </nav>

  <main>

    <div class="flex flex-col justify-center items-center gap-3 p-5 m-5">

      <img src="images/jollibee-logo.png" alt="Jollibee" width="256px">
      <h2 class="text-2xl font-extrabold">Feedback Form</h2>
      <span>Leave a feedback/suggestion for our branch!</span>   

      <form action="" class="mt-10 flex flex-col gap-5 w-1/3">

        <div class="flex flex-col gap-2">
          <label for="name" class="font-bold">Name</label>
          <input type="text" class="p-2 border rounded" id="name" name="name" placeholder="Enter your full name">
        </div>

        <div class="flex flex-col gap-2">
          <label for="email" class="font-bold">Email</label>
          <input type="email" class="p-2 border rounded" id="email" name="email" placeholder="Enter your email">
        </div>
        <div class="flex flex-col gap-2">
          <label for="body" class="font-bold">Feedback</label>
          <textarea class="p-2 border rounded" id="body" name="body" placeholder="Enter your feedback"></textarea>
        </div>

        <div>
          <input type="submit" name="submit" value="Send Feedback" class="w-full text-white font-bold p-3 bg-[#DA001C] hover:bg-[#FF0022] rounded-lg cursor-pointer">
        </div>

      </form>

    </div>

  </main>

  <footer class="text-center mt-10">
    <span class="font-extrabold text-[#727274]">Jollibee Foods Corporation | &copy; 2025 All rights reserved.</span>
  </footer>

</body>
</html>