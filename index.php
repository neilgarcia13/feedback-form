<?php include 'inc/header.php'?>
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
<?php include 'inc/footer.php'?>
