<?php
// Prevent direct access to this file
if (!defined('INCLUDED_IN_PAGE')) {
    header("Location: ../index.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $page_title ?? 'AMS - Morning Breeze Elementary School' ?></title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    
    <!-- Custom styles -->
    <style>
    body {
        background-image: url("https://upload.wikimedia.org/wikipedia/commons/1/14/09808jfCaloocan_City_Morning_Breeze_Barangays_Roads_Landmarksfvf_13.jpg");
        background-size: cover;
        background-position: center;
        background-repeat: no-repeat;
        background-attachment: fixed;
        min-height: 100vh;
    }
    
    /* Header styles */
    .main-header {
        background: #2196F3;
        padding: 0.75rem 2rem;
        position: fixed;
        top: 0;
        right: 0;
        left: 0;
        z-index: 1020;
        height: 70px;
        display: flex;
        align-items: center;
    }

    .main-header .school-logo {
        width: 48px;
        height: 48px;
        border-radius: 50%;
        margin-right: 1rem;
        border: 2px solid rgba(255, 255, 255, 0.2);
    }

    .main-header h4 {
        color: white;
        margin: 0;
        font-size: 1.5rem;
        font-weight: 500;
    }

    /* Modern sidebar */
    .sidebar {
        background: #ffffff;
        height: 91vh;
        position: fixed;
        top: 9vh;
        left: 0;
        width: 300px;
        padding: 0;
        box-shadow: 2px 0 5px rgba(0,0,0,0.1);
    }

    .sidebar h3 {
        color: #333;
        padding: 1.5rem;
        margin: 0;
        font-size: 1.5rem;
        background: #fff;
        border-bottom: 1px solid #eee;
    }

    .sidebar .nav-pills {
        padding: 1rem;
    }

    .sidebar .nav-link {
        color: #444;
        padding: 0.8rem 1.5rem;
        margin: 0.3rem 0;
        border-radius: 8px;
        transition: all 0.3s;
        font-size: 1rem;
        display: flex;
        align-items: center;
    }

    .sidebar .nav-link:hover {
        background: #f0f7ff;
        color: #2196F3;
    }

    .sidebar .nav-link.active {
        background: #2196F3;
        color: white;
    }

    .sidebar .nav-link i {
        width: 24px;
        text-align: center;
        margin-right: 8px;
    }

    /* Main content area */
    .main-content {
        margin-left: 300px;
        margin-top: 0;
        padding: 2rem;
        min-height: 90vh;
        background: none;
    }

    /* User info in header */
    .user-info {
        margin-left: auto;
        text-align: right;
        color: white;
        padding-right: 1rem;
    }

    .user-info p {
        margin: 0;
        font-size: 0.9rem;
    }

    .user-info small {
        opacity: 0.9;
    }

    /* Content cards */
    .content-card button{
        background: #4facfe;
        color: white;
        border: none;
        padding: 10px 15px;
        border-radius: 5px;
        margin-top: 30px;
        cursor: pointer;
        transition: background 0.3s;
    }

    .content-card button:hover {
        background: #3a9bd5;
    }

    .content-card select {
        padding: 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 1rem;
        outline: none;
        transition: border-color 0.3s;
    }

    /* Tables */
    .table-container {
        background: white;
        border-radius: 8px;
        padding: 1rem;
        box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    }

    .table thead th {
        background: #f8f9fa;
        border-bottom: 2px solid #dee2e6;
    }

    /* Cards and forms */
    .content-card {
        background: rgba(255, 255, 255, 0.95);
        border-radius: 1rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        padding: 1rem;
        margin-bottom: 1rem;
        margin-top: 50px;
    }

    .content-card2 {
        background: rgba(255, 255, 255, 0.75);
        border-radius: 1rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        padding: 1rem;
        margin-bottom: 1rem;
        margin-top: 50px;
    }

    .content-card3 {
        background: none;
        border-radius: 1rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        padding: 1rem;
        margin-bottom: 1rem;
        margin-top: 50px;
        text-align: center;
        color: white;
    }

    .content-card3 .filter-group label {
        text-align: left;
        
    }

    .schedule {
        border-radius: 1rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
        padding: 1rem;
        margin-bottom: 1rem;
        margin-top: 50px;
    }



    /* Tables */
    .table-container {
        background: white;
        border-radius: 1rem;
        padding: 1rem;
        box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    }

    h4#profile{
        background-color: #4facfe;
        color: white;
        border-radius: 5px;
        text-align: center;
        padding: 10px;
    }
    
    .form-row {
        display: flex;
        justify-content: space-between;
        gap: 20px; /* space between the two inputs */
    }

    .form-group {
        display: flex;
        flex-direction: column;
        flex: 1; /* makes both inputs equal width */
    }

    .form-group1 {
        display: flex;
        flex-direction: column;
        flex: 1; /* makes both inputs equal width */
        margin-top: 50px;
    }


    label {
        font-weight: 600;
        margin-bottom: 6px;
        color: #333;
        padding-top: 10px;
    }

    input[type="text"] {
        padding: 10px;
        border-radius: 6px;
        border: 1px solid #ccc;
        font-size: 1rem;
        outline: none;
        transition: border-color 0.3s;
    }

    input[type="text"]:focus {
        border-color: #4facfe;
    }

    /* 📱 Make it stack on small screens */
    @media (max-width: 768px) {
        .form-row {
            flex-direction: column;
        }
    }

    .photo-box {
        width: 150px;
        height: 150px;
        border: 3px solid #4facfe;
        display: flex;
        justify-content: center;
        align-items: center;
        position: relative;
        background-color: #f8f9fa;
        border-radius: 5px;
        overflow: hidden;
        margin-left: auto;
        margin-right: auto;
    }

    /* Image fills the box only if it exists */
    .photo-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: <?= isset($profile_photo) && !empty($profile_photo) ? 'block' : 'none' ?>;
    }

    /* Text when there is no image */
    .no-photo-text {
        font-weight: 600;
        color: #888;
        text-align: center;
    }

    #announcement-form {
    display: none; 
    padding: 0.2rem;
    border-radius: 12px;
    height: 500px;
    width: 400px;
    text-align: center;
    background: rgba(255, 255, 255, 0.9);
    position: fixed;
    top: 60%;
    left: 60%;
    transform: translate(-60%, -60%);
    z-index: 9999;          /* stays on top */
    box-shadow: 0 4px 12px rgba(0,0,0,0.3);
}

.announcement {
    background: #f9f9f9;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 1rem;
    margin-bottom: 1rem;
    text-align: center;
}

#announcement-form input[type="text"],
#announcement-form textarea {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 6px;
    margin-bottom: 10px;
}

#announcement-form {
    background: #f9f9f9;
    border: 1px solid #ddd;
    border-radius: 8px;
    padding: 1rem;
    margin-bottom: 1rem;
    text-align: center;
}

.table-dark th {
  color: #333 !important;
  background-color: #fff !important;
}

.filter-card {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 15px;
    padding: 25px;
    margin-bottom: 30px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

.filter-card h3 {
    color: white;
    margin-bottom: 20px;
    font-weight: 600;
}

.filter-form {
    display: flex;
    gap: 15px;
    align-items: end;
    flex-wrap: wrap;
}

.filter-group {
    flex: 1;
    min-width: 200px;
}

.filter-group label {
    color: white;
    font-weight: 500;
    margin-bottom: 8px;
    display: block;
}

.filter-group select {
    width: 100%;
    padding: 10px 15px;
    border: 2px solid rgba(255,255,255,0.3);
    border-radius: 8px;
    background: rgba(255,255,255,0.95);
    font-size: 14px;
    transition: all 0.3s;
}

.filter-group select:focus {
    outline: none;
    border-color: white;
    background: white;
}

.filter-buttons {
    display: flex;
    gap: 10px;
}

.btn-filter {
    padding: 10px 25px;
    border: none;
    border-radius: 8px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-apply {
    background: #48bb78;
    color: white;
}

.btn-apply:hover {
    background: #38a169;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(72, 187, 120, 0.4);
}

.btn-reset {
    background: #f56565;
    color: white;
}

.btn-reset:hover {
    background: #e53e3e;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(245, 101, 101, 0.4);
}

.student-count-badge {
    display: inline-block;
    background: #48bb78;
    color: white;
    padding: 5px 15px;
    border-radius: 20px;
    font-weight: 600;
    margin-left: 10px;
}

.register-form {
    padding: 20px;
    background: rgba(0, 255, 128, 0.2);
    min-height: auto;
    width: 100%;
    border-radius: 10px;    
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    overflow-y: auto;
    margin: 30px auto;
    display: block;
}

.register-form h2 {
    color: #fff;
    margin-top: 8px;
    margin-bottom: 20px;
    text-align: center;
}

.register-form input, .register-form select {
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border: 1px solid #ccc;
    border-radius: 20px;
    font-size: 1.2rem;
    outline: none;
    transition: 0.4s;
}

.register-form button {
    width: 100%;
    padding: 12px;
    margin-top: 15px;
    background: #4facfe;
    border: none;
    color: white;
    font-size: 1rem;
    font-weight: bold;
    border-radius: 20px;
    cursor: pointer;
    transition: 0.4s;
}

.register-form label {
    display: block;
    margin-bottom: 8px;
    color: #fff;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    background: rgba(255, 255, 255, 0.95);
    border-radius: 10px;
    overflow: hidden;
}

table th, table td {
    padding: 12px;
    text-align: left;
    border-bottom: 1px solid #ddd;
    color: #333;
}

#out {
     color: #333;
    text-align: center;
    position: absolute;
    bottom: 20px;
    width: 260px;
    left: 20px;
}

#out:hover {
    background: #4facfe;
    color: #fff;
}

.table-title {
    text-align: center;
    color: #fff;
    margin-top: 20px;
    margin-bottom: 10px;
}

td button {
    padding: 8px 12px;
    background: #4facfe;
    border: none;
    color: white;
    border-radius: 5px;
    cursor: pointer;
    transition: 0.3s;
}

button.btn{
    background: #4facfe;
    color: #fff;
}

button.btn:hover {
    background: #4facfe;
    color: #fff;
}

/* Messages Page */
.user-sidebar {
    width: 25%;
    background: white;
    border-radius: 10px;
    box-shadow: 0 0 10px #ccc;
    padding: 15px;
}

.user-sidebar h3 {
    text-align: center;
}

.user-sidebar a {
    display: block;
    padding: 10px;
    border-bottom: 1px solid #eee;
    color: #333;
    text-decoration: none;
}

.user-sidebar a:hover {
    background: #f0f0f0;
}

.chat-box {
    flex: 1; 
    background: #fff; 
    border-radius: 10px;
    padding: 20px; 
    box-shadow: 0 0 10px #ccc; 
    display: flex; 
    flex-direction: column; 
}

.chat-header {
    font-weight: bold; 
    border-bottom: 1px solid #ddd; 
    padding-bottom: 10px; 
    margin-bottom: 10px;
}

.chat-messages {
    flex: 1; 
    display: flex; 
    flex-direction: column; 
    overflow-y: auto; 
    padding: 10px; 
}

.message { 
    padding: 10px; 
    margin: 5px 0; 
    border-radius: 10px;
    max-width: 70%; 
}
.sent { 
    background: #dcf8c6; 
    align-self: flex-end; 
    text-align: right; 
}
.received { 
    background: #eee; 
    align-self: flex-start; 
}
form#chat { 
    display: flex;
    margin-top: 10px; 
}
input[type=text] { 
    flex: 1; 
    padding: 10px; 
    border: 1px solid #ccc; 
    border-radius: 10px; 
}
    </style>

    
</head>
<body></body>