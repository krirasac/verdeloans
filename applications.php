<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link rel="stylesheet" href="css/general.css"/>
    <link rel="stylesheet" href="css/dashboard.css"/>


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
            <a href="loans.html"><img class="icon" src=".images/loans.png" alt="loan">Loans</a>
            <a class="active" href="applications.html"><img class="icon" src=".images/application.png" alt="application">Applications</a>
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
            <p>Date</p>
        </div>
        <div class="results">
            <div class="item">
                <img src=".images/loan_company.png" alt="company logo">
                <p>Loan Name</p>
                <p>Company</p>
                <p>Loan Type</p>
                <button>Apply Now</button>
                <button>Add to Interest</button>
                <p>Interest Rate</p>
                <p>Tenure</p>
                <p>Processing Fee</p>
            </div>
        </div>
    </div>

</body>
</html>