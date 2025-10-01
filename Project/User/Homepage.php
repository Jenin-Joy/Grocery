<?php
include("../Assets/Connection/Connection.php");
include('Head.php');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8" />
<title>User Homepage</title>
<style>
  /* Body styling with background image */
  body {
    background-image: url('../Assets/Images/veg Image.jpg');
    background-size: cover;
    background-position: center;
    margin: 0;
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: 'Arial', sans-serif;
  }

  /* Container for welcome message */
  .welcome-container {
    background: rgba(0, 0, 0, 0.5); /* semi-transparent overlay */
    padding: 40px 60px;
    border-radius: 12px;
    text-align: center;
    box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    animation: fadeIn 1.5s ease-in-out;
  }

  /* Welcome text styling */
  .welcome-container h1 {
    color: #fff;
    font-size: 36px;
    font-weight: 700;
    text-shadow: 2px 2px 8px rgba(0,0,0,0.7);
    margin: 0;
  }

  /* Responsive for smaller screens */
  @media screen and (max-width: 768px) {
    .welcome-container {
      padding: 20px 30px;
    }
    .welcome-container h1 {
      font-size: 28px;
    }
  }

  /* Fade-in animation */
  @keyframes fadeIn {
    0% { opacity: 0; transform: translateY(-20px);}
    100% { opacity: 1; transform: translateY(0);}
  }
</style>
</head>

<body>
<?php
  // Fetch user details
  $sel = "SELECT * FROM tbl_user u 
          INNER JOIN tbl_place p ON u.place_id = p.place_id 
          INNER JOIN tbl_district d ON d.district_id = p.district_id 
          WHERE user_id = '".$_SESSION['uid']."'";
  $res = $con->query($sel);
  $data = $res->fetch_assoc();
?>
  <div class="welcome-container">
    <h1>Welcome, <?php echo htmlspecialchars($data['user_name']); ?>!</h1>
  </div>
</body>
</html>

<?php
include('Footer.php');
?>
