<?php include 'inc/header.php'?>

  <?php 

    $name = $email = $body = '';
    $nameErr = $emailErr = $bodyErr = '';

    //submission of form
    if (isset($_POST['submit'])) {

      //name validation
      if (empty($_POST['name'])) {
        $nameErr = 'Full name is required.';
      } else {
        $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
      }

      //email validation
      if (empty($_POST['email'])) {
        $emailErr = 'Email is required.';
      } else {
        $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
      }

      //feedback validation
       if (empty($_POST['body'])) {
        $bodyErr = 'Feedback is required.';
      } else {
        $body = filter_input(INPUT_POST, 'body', FILTER_SANITIZE_FULL_SPECIAL_CHARS);
      }

      if (empty($nameErr) && empty($emailErr) && empty($bodyErr)) {
        // add to database
        $sql = "INSERT INTO feedback_tbl (name, email, body) VALUES ('$name', '$email', '$body')";
        if (mysqli_query($conn, $sql)) {
          // success
          header('Location: feedback.php');
        } else {
          // error
          echo 'Error: ' . mysqli_error($conn);
        }
      }

    }  
  
  ?>

  <div class="flex flex-col items-center gap-3 p-5 m-5">

    <img src="images/jollibee-logo.png" alt="Jollibee" width="256px">
    <h2 class="text-xl md:text-2xl text-center font-extrabold">Feedback Form</h2>
    <span class="text-sm md:text-lg">Leave a feedback/suggestion for our branch!</span>

    <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="POST" class="mt-10 flex flex-col gap-5 w-full md:w-1/3">

      <div class="flex flex-col gap-2">
        <label for="name" class="font-bold">Name</label>
        <input type="text" class="p-2 border rounded" id="name" name="name" placeholder="Enter your full name">
        <div class="text-[#DA001C]">
          <?php echo $nameErr ?: $nameErr; ?>
        </div>
      </div>

      <div class="flex flex-col gap-2">
        <label for="email" class="font-bold">Email</label>
        <input type="email" class="p-2 border rounded" id="email" name="email" placeholder="Enter your email">
        <div class="text-[#DA001C]">
          <?php echo $emailErr ?: $emailErr; ?>
        </div>
      </div>
      <div class="flex flex-col gap-2">
        <label for="body" class="font-bold">Feedback</label>
        <textarea class="p-2 border rounded" id="body" name="body" placeholder="Enter your feedback"></textarea>
        <div class="text-[#DA001C]">
          <?php echo $bodyErr ?: $bodyErr; ?>
        </div>
      </div>

      <div>
        <input type="submit" name="submit" value="Send Feedback" class="w-full text-white font-bold p-3 bg-[#DA001C] hover:bg-[#FF0022] rounded-lg cursor-pointer">
      </div>

    </form>

  </div>
  
<?php include 'inc/footer.php'?>
