<?php
session_start();
if (!isset($_SESSION['username'])) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link rel="stylesheet" href="css/general.css"/>
    <link rel="stylesheet" href="css/dashboard.css"/>

    <script src="javascript/general.js" defer></script>

</head>
<body>
    
    <!--NAVBAR-->
    <nav>
        <div class="profile">
            <img class="pfp" src=".images/default-avatar.jpg" alt="profile picture">
            <p>[Name]</p>
        </div>
        <div class="pages">
            <a class="active" href="dashboard.php"><img class="icon" src="images/dashboard.png" alt="dashboard">Dashboard</a>
                <a href="loans.html"><img class="icon" src="images/loans.png" alt="loan">Loans</a>
            <a href="applications.html"><img class="icon" src="images/application.png" alt="application">Applications</a>
            <a href="profile.html"><img class="icon" src="images/profile.png" alt="profile">Profile</a>
            <a href="faq.html"><img class="icon" src="images/faq.png" alt="faq">FAQs</a>
        </div>
        <div class="logout">
            <a class="logoutBTN" href="index.html"><img class="icon" src=".images/logout.png" alt="logout">Logout</a>
        </div>
    </nav>

    <!--DETAILS-->
    <div class="main">
    <div class="header">
        <div>
            <p id="clock">00:00:00</p>
        </div>
    </div>
    <div class="section">
        <div><h1>Upcoming Bills</h1></div>
        <div class="contain">
            <div class="details bills">
                <div class="logo">
                    <img src="images/wf_icon.png" alt="company logo">
                </div>
                <div class="info">
                    <p>Loan Name</p>
                    <p>Company Name</p>
                    <p>Payment: PHP <span>0.00</span></p>
                </div>
                <div class="action">
                    <p>Deadline<br><span>MM/DD/YY</span></p>
                    <button class="confirm">Pay</button>
                </div>
                <hr>
                <div class="balance">
                <p>Remaining Balance: </p>
                <p id="remBalance">PHP 0.00</p>
                </div>
            </div>
        </div>
    </div>

    <div class="section">
        <div><h1>Application Status</h1></div>
        <div class="contain">
            <div class="details">
                <div class="logo">
                    <img  src="images/wf_icon.png" alt="company logo">
                </div>
                <div class="info">
                    <p>Loan Name</p>
                    <p>Application ID<br><span>0000-00000</span></p>
                </div>
                <div>
                    <p class="confirm app-status">Status</p>
                </div>
            </div>
            <hr>
            <div class="details">
                <div class="logo">
                    <img  src="images/wf_icon.png" alt="company logo">
                </div>
                <div class="info">
                    <p>Loan Name</p>
                    <p>Application ID<br><span>0000-00000</span></p>
                </div>
                <div>
                    <p class="confirm app-status">Status</p>
                </div>
            </div>
        </div>
    </div>

    <div class="section">
        <div><h1>Active Loans Overview</h1></div>
        <div class="contain">
            <div class="details"></div>
            <table>
                <thead>
                <tr class="heading-row">
                    <td>No.</td>
                    <td>Loan Name</td>
                    <td>Loan Total</td>
                    <td>Remaining Balance</td>
                    <td>Duration</td>
                    <td>Next Payment</td>
                    <td></td>
                </tr>
                </thead>
                <tr>
                    <td>001</td>
                    <td>[Loan Name]</td>
                    <td>PHP 0.00</td>
                    <td>PHP 0.00</td>
                    <td>00 Months</td>
                    <td>MM/DD/YY</td>
                    <td><button class="confirm">Pay</button></td>
                </tr>
                <tr>
                    <td>002</td>
                    <td>[Loan Name]</td>
                    <td>PHP 0.00</td>
                    <td>PHP 0.00</td>
                    <td>00 Months</td>
                    <td>MM/DD/YY</td>
                    <td><button class="confirm">Pay</button></td>
                </tr>
                <tr>
                    <td>003</td>
                    <td>[Loan Name]</td>
                    <td>PHP 0.00</td>
                    <td>PHP 0.00</td>
                    <td>00 Months</td>
                    <td>MM/DD/YY</td>
                    <td><button class="confirm">Pay</button></td>
                </tr>
            </table>
            </div>
        </div> 
    </div>
</div>

</body>
</html>