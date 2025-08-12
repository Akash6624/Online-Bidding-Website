<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="stylesheet" href="../css/indexx.css">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css" />
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<style>
  a{
    text-decoration: none;
    color: black;
  }
</style>

<body>
  <div class="nav">
    <?php include 'Navbar.php' ?>
  </div>
  <div class="contant-div">
    <div class="sec-contant">
      <a href="#closed">Closed Auction</a>
      <a href="#latest">Latest Auction</a>
      <a href="#upcoming">Upcoming Auction</a>
    </div>
    <p>Balance</p>
  </div>

  <div class="caro">
    <?php include 'carousel.php' ?>
  </div>

 <?php include 'Auc-Cards.php' ?>
    <footer id="con" class="footer">
      <div class="footer-content">
        <div class="footer-info">
          <div class="footer-logo">Bidding Zone:A Treasure World</div>
          <p>©Biddingzone 2023 our company. All rights reserved.</p>
          <div class="footer-social">
            <i class="fab fa-facebook"></i>
            <i class="fab fa-twitter"></i>
            <i class="fab fa-instagram"></i>
          </div>
        </div>
        <ul class="footer-menu">
          <li>Contact</li>
          <li>+91 9344508527</li>
          <li>E-mail:biddingzone@gmail.com</li>
                <li>Note:If you want to sell any items on our website you can directly contact us.</li> 
        </ul>
      </div>
    </footer>

</body>

</html>