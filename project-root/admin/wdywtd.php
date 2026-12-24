<?php include "../layouts/navbar.php"; ?>


<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
  /* * {
      box-sizing: border-box;
    }
 */

  .wdywtd {
    box-sizing: border-box;
    font-family: 'Segoe UI', sans-serif;
    background-color: #f0f4f8;
    margin: 0;
    padding: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: flex-start;
    min-height: 100vh;
  }

  h1 {
    margin-top: 50px;
    margin-bottom: 60px;
    font-size: 3rem;
    color: #222;
    text-align: center;
    padding: 0 20px;
  }

  .box-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
    gap: 40px;
    padding: 0 20px;
    max-width: 1200px;
  }

  .box {
    width: 270px;
    height: 220px;
    background-color: #fff;
    border: 3px solid #007bff;
    border-radius: 15px;
    box-shadow: 0 8px 16px rgba(0, 0, 0, 0.1);
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    font-size: 1.5rem;
    font-weight: bold;
    color: #0056b3;
    cursor: pointer;
    transition: transform 0.3s, box-shadow 0.3s;
  }

  .box:hover {
    transform: scale(1.08);
    box-shadow: 0 12px 24px rgba(0, 0, 0, 0.15);
  }

  .icon {
    font-size: 2.6rem;
    color: #444;
    margin-bottom: 12px;
  }

  /* -------- Responsive Design -------- */
  @media (max-width: 768px) {
    h1 {
      font-size: 2.2rem;
      margin-top: 30px;
      margin-bottom: 40px;
    }

    .box {
      width: 90%;
      height: 140px;
      font-size: 1.2rem;
    }

    .icon {
      font-size: 2rem;
    }

    .box-container {
      flex-direction: column;
      gap: 25px;
      align-items: center;
    }
  }

  @media (max-width: 480px) {
    h1 {
      font-size: 1.8rem;
    }

    .box {
      height: 130px;
      width: 230px;

      font-size: 1rem;
    }

    .icon {
      font-size: 1.7rem;
    }
  }
</style>


<div class="wdywtd">
  <h1>What do you want to Add?</h1>

  <div class="box-container">
    <div class="box" id="turfBox">
      <div class="icon"><i class="fas fa-futbol"></i></div>
      <div>Turf</div>
    </div>
    <div class="box" id="libraryBox">
      <div class="icon"><i class="fas fa-book"></i></div>
      <div>Library</div>
    </div>
    <div class="box" id="hallBox">
      <div class="icon"><i class="fas fa-church"></i></div>
      <div>Marriage Hall</div>
    </div>
    <div class="box" id="gamingBox">
      <div class="icon"><i class="fas fa-gamepad"></i></div>
      <div>Gaming Zone</div>
    </div>
  </div>
</div>

<script>
  document.getElementById("turfBox").addEventListener("click", function () {
    window.location.href = "add-turf.php";
  });

  document.getElementById("libraryBox").addEventListener("click", function () {
    window.location.href = "add-library.php";
  });

  document.getElementById("hallBox").addEventListener("click", function () {
    window.location.href = "add-marriageHall.php";
  });

  document.getElementById("gamingBox").addEventListener("click", function () {
    window.location.href = "add-gamingZone.php";
  });
</script>



<?php include "../layouts/footer.php"; ?>