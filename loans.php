<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/general.css"/>
    <link rel="stylesheet" href="css/loans.css"/>
    <link rel="stylesheet" href="https://cdn-uicons.flaticon.com/uicons-solid-rounded/css/uicons-solid-rounded.css">
    
    <script src="javascript/general.js" defer></script>

</head>
<body>
    
    <!--navbar-->
   <nav>
        <div class="profile">
            <img class="pfp" src=".images/default-avatar.jpg" alt="profile picture">
            <p>[Name]</p>
        </div>
        <div class="pages">
            <a href="dashboard.html"><img class="icon" src=".images/dashboard.png" alt="dashboard">Dashboard</a>
            <a class="active" href="loans.html"><img class="icon" src=".images/loans.png" alt="loan">Loans</a>
            <a href="applications.html"><img class="icon" src=".images/application.png" alt="application">Applications</a>
            <a href="profile.html"><img class="icon" src=".images/profile.png" alt="profile">Profile</a>
            <a href="faq.html"><img class="icon" src=".images/faq.png" alt="faq">FAQs</a>
        </div>
        <div class="logout">
            <a class="logoutBTN" href="index.html"><img class="icon" src=".images/logout.png" alt="logout">Logout</a>
        </div>
    </nav>

    <!--details-->
    <div class="main">
        <div class="header">
            <p id="clock">00:00:00</p>
        </div>
        <div class="search">
            <div>
                <i class="fi fi-sr-search"></i>
                <input type="text" placeholder="Search for Loan">
            </div>
            <button class="event">Show Filter</button>
            <p class="totalResults"><em>Showed X Results</em></p>
        </div>
        <div class="results">
            <div class="item">
                <div class="top">
                    <img src=".images/wf_icon.png" alt="company logo">
                    <div class="mainInfo">
                        <p>Loan Name</p>
                        <p>Company</p>
                        <p>Loan Type</p>
                    </div>
                    <div class="actions">
                        <button class="confirm">Apply Now</button>
                        <button class="interest">Add to Interest</button>
                    </div>
                </div>
                <hr>
                <div class="addInfo">
                    <p>Interest Rate: <span>5%</span></p>
                    <p>Tenure: <span>12 Months</span></p>
                    <p>Processing Fee: <span>PHP 1,000</span></p>
                </div>
            </div>
            <div class="item">
                <div class="top">
                    <img src=".images/wf_icon.png" alt="company logo">
                    <div class="mainInfo">
                        <p>Loan Name</p>
                        <p>Company</p>
                        <p>Loan Type</p>
                    </div>
                    <div class="actions">
                        <button class="confirm">Apply Now</button>
                        <button class="interest">Add to Interest</button>
                    </div>
                </div>
                <hr>
                <div class="addInfo">
                    <p>Interest Rate: <span>5%</span></p>
                    <p>Tenure: <span>12 Months</span></p>
                    <p>Processing Fee: <span>PHP 1,000</span></p>
                </div>
            </div>
            <div class="item">
                <div class="top">
                    <img src=".images/wf_icon.png" alt="company logo">
                    <div class="mainInfo">
                        <p>Loan Name</p>
                        <p>Company</p>
                        <p>Loan Type</p>
                    </div>
                    <div class="actions">
                        <button class="confirm">Apply Now</button>
                        <button class="interest">Add to Interest</button>
                    </div>
                </div>
                <hr>
                <div class="addInfo">
                   <p>Interest Rate: <span>5%</span></p>
                    <p>Tenure: <span>12 Months</span></p>
                    <p>Processing Fee: <span>PHP 1,000</span></p>
                </div>
            </div>
        </div>
    </div>

</body>
</html>