<?php
include 'db_connect.php';

$tracking_id = $_GET['tracking_id'] ?? '';

if ($tracking_id != '') {
    $query = "SELECT * FROM parcels WHERE reference_number = '$tracking_id'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $parcel = mysqli_fetch_assoc($result);
    } else {
        $error = "Tracking ID not found.";
    }
}

$parcel_id = $_GET['id'] ?? 0;
$status = 0;

$qry = $conn->query("SELECT status FROM parcels WHERE id = '$parcel_id'");
if ($qry && $qry->num_rows > 0) {
    $row = $qry->fetch_assoc();
    $status = $row['status'];
}
?>






<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Tracking | Courier Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="tracking.css">
    <style>
        .track-button {
            background-color: transparent;
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            padding: 12px 25px;
            border-radius: 8px;
            font-weight: 600;
            text-transform: uppercase;
        }

        .track-button:hover {
            background-color: var(--primary-color);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .menu-toggle {
            display: none;
            font-size: 32px;
            cursor: pointer;
            color: var(--text-color);
        }

        /* Tracking Dropdown Box */
        #trackingBox {
            position: fixed;
            top: 100px;
            right: 30px;
            background-color: white;
            border-radius: 10px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.15);
            padding: 25px;
            z-index: 999;
            display: none;
            width: 400px;
            transform-origin: top right;
            animation: fadeIn 0.3s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: scale(0.9);
            }

            to {
                opacity: 1;
                transform: scale(1);
            }
        }

        .tracking-box-inner {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }

        #trackingBox input {
            padding: 15px 20px;
            border: 2px solid var(--border-color);
            border-radius: 8px;
            font-size: 18px;
            outline: none;
            transition: all 0.3s ease;
        }

        #trackingBox input:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 4px rgba(26, 115, 232, 0.2);
        }

        #trackingBox button {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 15px 20px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 18px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-transform: uppercase;
        }

        #trackingBox button:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.15);
        }

        /* Responsive Styles */
        @media (max-width: 1200px) {
            .container {
                max-width: 100%;
                padding: 0 25px;
            }

            .nav-links li {
                margin-left: 25px;
            }
        }

        @media (max-width: 992px) {
            .navbar .container {
                flex-wrap: wrap;
            }

            .menu-toggle {
                display: block;
                order: 1;
            }

            .logo {
                order: 0;
            }

            .nav-links {
                display: none;
                width: 100%;
                flex-direction: column;
                padding: 25px 0;
                order: 2;
                background-color: white;
                margin-top: 20px;
                border-radius: 10px;
                box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            }

            .nav-links.active {
                display: flex;
            }

            .nav-links li {
                margin: 15px 0;
                padding: 0 25px;
            }

            #trackingBox {
                top: 140px;
                right: 15px;
                width: calc(100% - 30px);
            }
        }

        @media (max-width: 768px) {
            .logo img {
                height: 60px;
            }

            .nav-links a {
                font-size: 16px;
            }

            .btn,
            .track-button {
                padding: 10px 20px;
                font-size: 16px;
            }

            #trackingBox {
                width: calc(100% - 40px);
                left: 50%;
                transform: translateX(-50%);
                right: auto;
                padding: 20px;
            }

            #trackingBox input,
            #trackingBox button {
                padding: 12px 15px;
                font-size: 16px;
            }
        }

        @media (max-width: 576px) {
            .container {
                padding: 0 15px;
            }

            .logo img {
                height: 50px;
            }

            .nav-links {
                padding: 20px 0;
            }

            .nav-links li {
                margin: 12px 0;
            }

            #trackingBox {
                top: 120px;
            }
        }

        /* Modern Tracking Container */
        .tracking-container {
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 5px 25px rgba(0, 0, 0, 0.05);
            padding: 35px;
            margin: 30px auto;
            animation: fadeIn 0.6s ease-out;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(20px);
            }

            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .tracking-header {
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--border-color);
        }

        .tracking-header h2 {
            font-weight: 600;
            margin-bottom: 25px;
            color: var(--primary-color);
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 26px;
        }

        .order-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .order-info-item {
            display: flex;
            flex-direction: column;
        }

        .status-badge {
            display: inline-flex;
            align-items: center;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 500;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(26, 115, 232, 0.4);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(26, 115, 232, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(26, 115, 232, 0);
            }
        }

        .status-picked {
            background-color: var(--primary-light);
            color: var(--primary-color);
        }

        .tracking-id {
            font-family: monospace;
            color: var(--text-light);
            font-size: 15px;
        }

        .courier-info {
            background-color: var(--primary-light);
            border-radius: 10px;
            padding: 18px;
            margin-bottom: 30px;
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
            align-items: center;
            animation: slideIn 0.5s ease-out;
        }

        @keyframes slideIn {
            from {
                opacity: 0;
                transform: translateX(-20px);
            }

            to {
                opacity: 1;
                transform: translateX(0);
            }
        }


        .tracking-item {
            padding: 15px;
            border-left: 4px solid #dee2e6;
            background-color: #f8f9fa;
            margin-bottom: 10px;
            border-radius: 6px;
            position: relative;
        }

        .tracking-item.completed {
            border-left-color: #007bff;
            background-color: #e7f1ff;
        }

        .tracking-item.pending {
            border-left-color: #ffc107;
            background-color: #fffbe6;
        }

        .tracking-item.future {
            border-left-color: #ccc;
            background-color: #f0f0f0;
        }

        .tracking-item .dot {
            width: 15px;
            height: 15px;
            background-color: #ccc;
            border-radius: 50%;
            position: absolute;
            left: -9px;
            top: 15px;
        }

        .tracking-item.completed .dot {
            background-color: #007bff;
        }

        .tracking-item.pending .dot {
            background-color: #ffc107;
        }


        .courier-info span {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 15px;
        }

        .contact-link {
            color: var(--primary-color);
            text-decoration: none;
        }

        .contact-link:hover {
            text-decoration: underline;
            color: var(--primary-dark);
        }

        /* Info Cards */
        .user-info-card,
        .delivery-estimate {
            background-color: white;
            border-radius: 10px;
            padding: 25px;
            height: 100%;
            border: 1px solid var(--border-color);
            box-shadow: 0 3px 10px rgba(0, 0, 0, 0.03);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .user-info-card:hover,
        .delivery-estimate:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .user-info-card h5,
        .delivery-estimate h5 {
            margin-bottom: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 12px;
            color: var(--primary-color);
            font-size: 18px;
        }

        .info-row {
            display: flex;
            margin-bottom: 16px;
        }

        .info-label {
            width: 150px;
            font-weight: 500;
            color: var(--text-light);
            font-size: 14px;
        }

        .info-value {
            flex: 1;
            font-size: 15px;
        }

        .payment-method {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-top: 20px;
            padding-top: 20px;
            border-top: 1px solid var(--border-color);
        }

        .payment-icon {
            font-size: 28px;
            color: var(--primary-color);
        }

        /* Delivery Progress */
        .delivery-estimate {
            margin-bottom: 20px;
        }

        .progress {
            height: 8px;
            border-radius: 4px;
            background-color: var(--border-color);
            overflow: visible;
            margin: 20px 0;
        }

        .progress-bar {
            background-color: var(--primary-color);
            border-radius: 4px;
            position: relative;
            animation: progressAnimation 1.5s ease-in-out;
        }

        @keyframes progressAnimation {
            from {
                width: 0;
            }
        }

        .progress-bar:after {
            content: '';
            position: absolute;
            right: -6px;
            top: -4px;
            width: 16px;
            height: 16px;
            background-color: var(--primary-color);
            border-radius: 50%;
            box-shadow: 0 0 0 3px rgba(26, 115, 232, 0.2);
        }

        /* Tracking Timeline */
        .tracking-details {
            position: relative;
            margin-top: 40px;
            padding-left: 30px;
        }

        .timeline-progress {
            position: absolute;
            left: 7px;
            top: 0;
            bottom: 0;
            width: 2px;
            background-color: var(--border-color);
            z-index: 1;
        }

        .timeline-progress .progress-bar {
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 100%;
            background-color: var(--primary-color);
            transform-origin: top;
            animation: timelineProgress 1.5s ease-out;
        }

        @keyframes timelineProgress {
            from {
                transform: scaleY(0);
            }

            to {
                transform: scaleY(1);
            }
        }

        .tracking-item {
            position: relative;
            padding: 25px 0 25px 35px;
            border-bottom: 1px solid var(--border-color);
            opacity: 0;
            animation: fadeInItem 0.6s forwards;
        }

        @keyframes fadeInItem {
            to {
                opacity: 1;
            }
        }

        .tracking-item:nth-child(1) {
            animation-delay: 0.2s;
        }

        .tracking-item:nth-child(2) {
            animation-delay: 0.4s;
        }

        .tracking-item:nth-child(3) {
            animation-delay: 0.6s;
        }

        .tracking-item:nth-child(4) {
            animation-delay: 0.8s;
        }

        .tracking-item:nth-child(5) {
            animation-delay: 1.0s;
        }

        .tracking-item:nth-child(6) {
            animation-delay: 1.2s;
        }

        .tracking-item:last-child {
            border-bottom: none;
        }

        .dot {
            position: absolute;
            left: 0;
            top: 30px;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            background-color: var(--border-color);
            transform: translateX(-50%);
            z-index: 2;
        }

        .tracking-item h5 {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 8px;
            font-size: 17px;
        }

        .completed .dot {
            background-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(26, 115, 232, 0.2);
        }

        .active .dot {
            background-color: var(--primary-color);
            box-shadow: 0 0 0 5px rgba(26, 115, 232, 0.3);
            animation: pulseDot 2s infinite;
        }

        @keyframes pulseDot {
            0% {
                box-shadow: 0 0 0 0 rgba(26, 115, 232, 0.4);
            }

            70% {
                box-shadow: 0 0 0 10px rgba(26, 115, 232, 0);
            }

            100% {
                box-shadow: 0 0 0 0 rgba(26, 115, 232, 0);
            }
        }

        .pending .dot {
            background-color: var(--warning-color);
            box-shadow: 0 0 0 3px rgba(249, 171, 0, 0.2);
        }

        .future .dot {
            background-color: var(--border-color);
        }

        .product-card {
            background-color: var(--secondary-color);
            border-radius: 8px;
            padding: 18px;
            margin-top: 18px;
            border: 1px solid var(--border-color);
            transition: transform 0.3s ease;
        }

        .product-card:hover {
            transform: translateX(5px);
        }

        .product-card h5 {
            font-size: 16px;
            margin-bottom: 8px;
            color: var(--text-color);
        }

        .product-specs {
            font-size: 14px;
            color: var(--text-light);
            margin-bottom: 8px;
        }

        .product-price {
            font-weight: 600;
            color: var(--primary-color);
            font-size: 16px;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 15px;
            margin-top: 40px;
            flex-wrap: wrap;
        }

        .btn-primary {
            background-color: var(--primary-color);
            border: none;
            padding: 10px 20px;
            font-weight: 500;
        }

        .btn-primary:hover {
            background-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(26, 115, 232, 0.3);
        }

        .btn-outline-primary {
            border-color: var(--primary-color);
            color: var(--primary-color);
            padding: 10px 20px;
            font-weight: 500;
        }

        .btn-outline-primary:hover {
            background-color: var(--primary-light);
            color: var(--primary-dark);
            border-color: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            .navbar .container {
                flex-wrap: wrap;
            }

            .menu-toggle {
                display: block;
                order: 1;
            }

            .logo {
                order: 0;
            }

            .nav-links {
                display: none;
                width: 100%;
                flex-direction: column;
                padding: 20px 0;
                order: 2;
                background-color: white;
                margin-top: 15px;
                border-radius: 8px;
                box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            }

            .nav-links.active {
                display: flex;
            }

            .nav-links li {
                margin: 12px 0;
                padding: 0 20px;
            }

            .order-info-grid {
                grid-template-columns: 1fr 1fr;
            }

            .tracking-container {
                padding: 25px;
            }
        }

        @media (max-width: 768px) {
            .tracking-container {
                padding: 20px;
                margin: 20px auto;
            }

            .order-info-grid {
                grid-template-columns: 1fr;
            }

            .info-row {
                flex-direction: column;
            }

            .info-label {
                width: 100%;
                margin-bottom: 5px;
            }

            .action-buttons {
                flex-direction: column;
            }

            .action-buttons .btn {
                width: 100%;
                text-align: center;
            }

            .courier-info {
                flex-direction: column;
                align-items: flex-start;
                gap: 12px;
            }

            .tracking-header h2 {
                font-size: 22px;
            }
        }

        @media (max-width: 576px) {
            .logo img {
                height: 40px;
            }

            .tracking-container {
                padding: 15px;
            }

            .tracking-item {
                padding: 20px 0 20px 25px;
            }

            .product-card {
                padding: 15px;
            }
        }
    </style>
</head>

<body>



<nav class="heat-navbar">
    <div class="heat-container">
      <div class="heat-logo">
        <a href="index.html">
          <img src="./Images/projectlogo.png" alt="Parcel on the Go Logo">
        </a>
      </div>
  
      <div class="heat-menu-toggle" id="mobile-menu">☰</div>
  
      <ul class="heat-nav-links" id="nav-links">
        <li><a href="service.html">SERVICES</a></li>
        <li><a href="cod.html">COD</a></li>
        <li><a href="corporate.html">Corporate</a></li>
        <li><a href="contactus.html">CONTACT US</a></li>
        <li><button class="heat-track-button">TRACK</button></li>
        <a href="login.php">
          <li><button class="heat-btn heat-sign-in">Sign In</button></li>
        </a>
      </ul>
    </div>
  </nav>
  
  <!-- Tracking Dropdown Box -->
  <div id="heat-trackingBox">
    <form action="tracking.php" method="get" class="heat-tracking-box-inner">
      <input type="text" name="tracking_id" placeholder="Enter Your Tracking Number" required id="heat-trackingInput">
      <button type="submit">Track</button>
    </form>
  </div>


    <div class="container py-4">
        <div class="tracking-container">
            <!-- Tracking Header Section -->
            <div class="tracking-header">
                <h2><i class="fas fa-shipping-fast"></i> Order Tracking Details</h2>
                <div class="order-info-grid">
                    <div class="order-info-item">
                        <strong>Tracking #: ID:</strong>
                        <span class="tracking-id"><?php echo htmlspecialchars($tracking_id); ?></span>
                    </div>
                    <div class="order-info-item">
                        <strong>Status:</strong>
                        <span class="status-badge status-picked">
                            <i class="fas fa-box-open me-2"></i>
                            <?php echo $parcel['status'] ?? 'N/A'; ?>
                        </span>
                    </div>
                    <div class="order-info-item">
                        <strong>Shipping Date:</strong>
                        <span class="text-muted"><?php echo $parcel['date_created'] ?? 'N/A'; ?></span>
                    </div>
                </div>
            </div>


            <div class="courier-info floating">
                <span><i class="fas fa-shipping-fast"></i> <strong>Shipping Carrier:</strong> Parcel on the go</span>
                <span><i class="fas fa-phone"></i> <a href="tel:+1598675986" class="contact-link">+92 3332181983
                    </a></span>
                <span><i class="fas fa-envelope"></i> <a href="mailto:support@bluedart.com"
                        class="contact-link">support@parcel_on_the_go.com</a></span>
            </div>

            <div class="row">
                <div class="col-lg-6">
                    <div class="user-info-card">
                        <h5><i class="fas fa-user-circle"></i>Sender Information</h5>
                        <div class="info-row">
                            <div class="info-label">Customer Name:</div>
                            <div class="info-value"><?php echo $parcel['sender_name'] ?? 'N/A'; ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Delivery Address:</div>
                            <div class="info-value"><?php echo $parcel['sender_address'] ?? 'N/A'; ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Contact Number:</div>
                            <div class="info-value">
                                <a href="tel:<?php echo $parcel['sender_contact'] ?? '#'; ?>" class="contact-link">
                                    <?php echo $parcel['sender_contact'] ?? 'N/A'; ?>
                                </a>
                            </div>
                        </div>
                        <div class="payment-method">
                            <div class="payment-icon">
                                <i class="fas fa-credit-card"></i>
                            </div>
                            <div>
                                <div class="info-value">VISA •••• 4242</div>
                                <div class="text-muted small">Paid $<?php echo $parcel['price'] ?? 'N/A'; ?></div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <!-- Recipient Information Card -->
                    <div class="user-info-card">
                        <h5><i class="fas fa-user-circle"></i>Recipient Information</h5>
                        <div class="info-row">
                            <div class="info-label">Recipient Name:</div>
                            <div class="info-value"><?php echo $parcel['recipient_name'] ?? 'N/A'; ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Delivery Address:</div>
                            <div class="info-value"><?php echo $parcel['recipient_address'] ?? 'N/A'; ?></div>
                        </div>
                        <div class="info-row">
                            <div class="info-label">Contact Number:</div>
                            <div class="info-value">
                                <a href="tel:<?php echo $parcel['recipient_contact'] ?? '#'; ?>" class="contact-link">
                                    <?php echo $parcel['recipient_contact'] ?? 'N/A'; ?>
                                </a>
                            </div>
                        </div>
                        <div class="payment-method">
                            <!-- Optional recipient payment info if needed -->
                        </div>
                    </div>
                </div>
            </div>

            <div class="tracking-details">
                <div class="timeline-progress">
                    <div class="progress-bar"></div>
                </div>

                <!-- Order Confirmed -->
                <div class="tracking-item completed">
                    <div class="dot"></div>
                    <h5><i class="fas fa-check-circle text-primary"></i>Item Accepted by Courier</h5>
                    <p class="text-muted small mb-0">Order Confirmed</p>

                </div>

                <!-- Processing -->
                <div class="tracking-item completed">
                    <div class="dot"></div>
                    <h5><i class="fas fa-cog text-primary"></i>Shipped</h5>
                    <p class="text-muted small mb-0">Order Being Processed</p>

                </div>

                <!-- Picked by Courier -->
                <div class="tracking-item active">
                    <div class="dot"></div>
                    <h5><i class="fas fa-box-open text-primary"></i>In-Transit</h5>
                    <p class="text-muted small mb-0">left the sender's location</p>

                </div>

                <!-- On the Way -->
                <div class="tracking-item pending">
                    <div class="dot"></div>
                    <h5><i class="fas fa-truck text-warning"></i>Arrived At Destination</h5>
                    <p class="text-muted small">Available at your nearest hub</p>

                </div>

                <!-- Ready for Pickup -->
                <div class="tracking-item future">
                    <div class="dot"></div>
                    <h5><i class="fas fa-store text-secondary"></i>Out for Delivery</h5>
                    <p class="text-muted small">Order is out for delivery</p>
                </div>

                <!-- Ready for Pickup -->
                <div class="tracking-item future">
                    <div class="dot"></div>
                    <h5><i class="fas fa-store text-secondary"></i>Ready to Pick UP</h5>
                    <p class="text-muted small">Order will arrive soon</p>
                </div>

                <!-- Delivered -->
                <div class="tracking-item future">
                    <div class="dot"></div>
                    <h5><i class="fas fa-home text-secondary"></i>Delivered</h5>
                    <p class="text-muted small">Order have been Delivered</p>
                </div>
            </div>



        </div>



        <div class="action-buttons">
            <a href="contact.html" class="btn btn-primary">
                <i class="fas fa-phone me-2"></i>Contact Support
            </a>


            <script>
                // Mobile menu toggle
                document.getElementById('mobile-menu').addEventListener('click', function () {
                    document.getElementById('nav-links').classList.toggle('active');
                    this.classList.toggle('active');
                });

                // Animate elements when they come into view
                const animateOnScroll = () => {
                    const elements = document.querySelectorAll('.tracking-item, .user-info-card, .delivery-estimate, .courier-info');

                    elements.forEach(element => {
                        const elementPosition = element.getBoundingClientRect().top;
                        const windowHeight = window.innerHeight;

                        if (elementPosition < windowHeight - 100) {
                            element.style.opacity = '1';
                        }
                    });
                };

                // Run once on page load
                window.addEventListener('load', animateOnScroll);

                // Run on scroll
                window.addEventListener('scroll', animateOnScroll);




           

            </script>
</body>

</html>