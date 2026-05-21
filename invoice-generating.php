<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['odmsaid']==0)) {
    header('location:logout.php');
} else {
?>
<!doctype html>
<html lang="en" class="no-focus">
<head>
    <title>Online DJ Management System - View Invoice</title>
    <link rel="stylesheet" id="css-main" href="assets/css/codebase.min.css">
    <style>
        .invoice-container {
            max-width: 800px;
            margin: 30px auto;
            padding: 20px;
            background: #fff;
            box-shadow: 0 0 20px rgba(0,0,0,0.1);
            border-radius: 8px;
        }
        .invoice-header {
            text-align: center;
            padding: 20px 0;
            border-bottom: 2px solid #eee;
            margin-bottom: 30px;
        }
        .invoice-title {
            color: #3e4d6c;
            font-size: 28px;
            font-weight: 600;
            margin-bottom: 5px;
        }
        .invoice-number {
            color: #6777ef;
            font-size: 18px;
            font-weight: 500;
        }
        .invoice-logo {
            max-width: 180px;
            margin-bottom: 20px;
        }
        .client-info {
            margin-bottom: 30px;
        }
        .invoice-table {
            width: 100%;
            margin-bottom: 30px;
        }
        .invoice-table th {
            background-color: #f5f6fa;
            color: #3e4d6c;
            padding: 12px 15px;
            text-align: left;
        }
        .invoice-table td {
            padding: 12px 15px;
            border-bottom: 1px solid #eee;
        }
        .total-row {
            font-weight: 600;
            background-color: #f9fafc;
        }
        .grand-total {
            font-size: 18px;
            color: #6777ef;
        }
        .invoice-footer {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #eee;
            text-align: center;
            color: #666;
        }
        .print-btn {
            background: #6777ef;
            color: white;
            border: none;
            padding: 10px 25px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
            transition: all 0.3s;
            display: block;
            margin: 30px auto 0;
        }
        .print-btn:hover {
            background: #5166ea;
            transform: translateY(-2px);
        }
        .service-details {
            margin-top: 30px;
        }
        .service-details h4 {
            color: #3e4d6c;
            margin-bottom: 15px;
        }
    </style>
    <script language="javascript" type="text/javascript">
        function f2() {
            window.close();
        }
        function f3() {
            window.print(); 
        }
    </script>
</head>
<body>
    <div id="page-container" class="sidebar-o sidebar-inverse side-scroll page-header-fixed main-content-narrow">
        <?php include_once('includes/sidebar.php');?>
        <?php include_once('includes/header.php');?>

        <!-- Main Container -->
        <main id="main-container">
            <!-- Page Content -->
            <div class="content">
                <h2 class="content-heading">View Invoice</h2>
                <div class="row">
                    <div class="col-md-12">
                        <div class="invoice-container">
                            <?php
                            $invid = $_GET['invid'];
                            $sql = "SELECT tblbooking.BookingID,tblbooking.Name,tblbooking.MobileNumber,tblbooking.Email,tblbooking.EventDate,tblbooking.EventStartingtime,tblbooking.EventEndingtime,tblbooking.VenueAddress,tblbooking.EventType,tblbooking.AdditionalInformation,tblbooking.BookingDate,tblbooking.Remark,tblbooking.Status,tblbooking.UpdationDate,tblservice.ServiceName,tblservice.SerDes,tblservice.ServicePrice from tblbooking join tblservice on tblbooking.ServiceID=tblservice.ID where tblbooking.ID=:invid";
                            $query = $dbh->prepare($sql);
                            $query->bindParam(':invid', $invid, PDO::PARAM_STR);
                            $query->execute();
                            $results = $query->fetchAll(PDO::FETCH_OBJ);

                            $cnt = 1;
                            if($query->rowCount() > 0) {
                                foreach($results as $row) { 
                            ?>
                            <div class="invoice-header">
                                <h1 class="invoice-title">INVOICE</h1>
                                <div class="invoice-number">Booking #<?php echo $row->BookingID; ?></div>
                            </div>

                            <div class="client-info">
                                <div class="row">
                                    <div class="col-md-6">
                                        <h4>Client Information</h4>
                                        <p><strong>Name:</strong> <?php echo $row->Name; ?></p>
                                        <p><strong>Email:</strong> <?php echo $row->Email; ?></p>
                                        <p><strong>Phone:</strong> <?php echo $row->MobileNumber; ?></p>
                                    </div>
                                    <div class="col-md-6 text-right">
                                        <h4>Event Details</h4>
                                        <p><strong>Event Date:</strong> <?php echo $row->EventDate; ?></p>
                                        <p><strong>Time:</strong> <?php echo $row->EventStartingtime; ?> - <?php echo $row->EventEndingtime; ?></p>
                                        <p><strong>Venue:</strong> <?php echo $row->VenueAddress; ?></p>
                                    </div>
                                </div>
                            </div>

                            <table class="invoice-table">
                                <thead>
                                    <tr>
                                        <th>Service</th>
                                        <th>Description</th>
                                        <th>Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td><?php echo $row->ServiceName; ?></td>
                                        <td><?php echo $row->SerDes; ?></td>
                                        <td>$<?php echo $total = $row->ServicePrice; ?></td>
                                    </tr>
                                    <?php $grandtotal += $total; ?>
                                </tbody>
                                <tfoot>
                                    <tr class="total-row">
                                        <td colspan="2" class="text-right"><strong>Grand Total</strong></td>
                                        <td class="grand-total">$<?php echo $grandtotal; ?></td>
                                    </tr>
                                </tfoot>
                            </table>

                            <div class="service-details">
                                <h4>Additional Information</h4>
                                <p><?php echo $row->AdditionalInformation; ?></p>
                            </div>

                            <div class="invoice-footer">
                                <p>Thank you for your business!</p>
                                <p>DJROCKS Management System</p>
                                <p>Invoice Date: <?php echo date('F j, Y'); ?></p>
                            </div>

                            <button class="print-btn" onclick="f3()">Print Invoice</button>
                            <?php 
                                $cnt = $cnt + 1;
                                } 
                            } 
                            ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>

        <?php include_once('includes/footer.php');?>
    </div>

    <!-- Codebase Core JS -->
    <script src="assets/js/core/jquery.min.js"></script>
    <script src="assets/js/core/popper.min.js"></script>
    <script src="assets/js/core/bootstrap.min.js"></script>
    <script src="assets/js/core/jquery.slimscroll.min.js"></script>
    <script src="assets/js/core/jquery.scrollLock.min.js"></script>
    <script src="assets/js/core/jquery.appear.min.js"></script>
    <script src="assets/js/core/jquery.countTo.min.js"></script>
    <script src="assets/js/core/js.cookie.min.js"></script>
    <script src="assets/js/codebase.js"></script>
</body>
</html>
<?php } ?>