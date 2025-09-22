<?php include 'inc/header.php'?> 

  <?php

    $sql = 'SELECT * FROM feedback_tbl';
    $result = mysqli_query($conn, $sql);
    $feedbacks = mysqli_fetch_all($result, MYSQLI_ASSOC);

    $date = date_create()

  ?>

  <div class="flex w-full m-5 p-5 justify-center items-center">

    <div class="flex flex-col items-center gap-5 w-1/2">
    
      <h2 class="text-2xl mb-5 font-extrabold">Past Feedbacks</h2>

      <!-- checking if $feedback is empty -->
      <?php if (empty($feedbacks)): ?>
        <p class="font-bold text-center">There is no feedback yet.</p>
      <?php endif; ?>
      
      <div class="w-full">
        <?php foreach($feedbacks as $feedback): ?>
          <div class="text-center text-sm md:text-base w-full p-5 mb-5 border border-[#DA001C] rounded-lg">          
            <?php echo $feedback['body'];  ?>
            <div class="mt-3 text-[#727274]">
              By: <?php echo $feedback['name'];  ?> on <?php echo date("F j, Y", strtotime($feedback['date'])); ?>
            </div>    
          </div>
        <?php endforeach; ?>
      </div>

             
    </div>

  </div>
  
<?php include 'inc/footer.php' ?>