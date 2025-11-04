<?php
require_once 'session_check.php';
require_once 'db_connection.php';
require_once 'libs/fpdf/fpdf.php';

// Only superadmin or cashier can access
if (!is_superadmin() && !is_cashier()) {
    redirect('login.php');
}

// Fetch all orders with cashier info
$orders_query = "
    SELECT o.id, o.order_number, o.total_amount, o.payment_amount, o.change_amount, o.order_date, u.full_name AS cashier_name
    FROM orders o
    JOIN users u ON o.cashier_id = u.id
    ORDER BY o.order_date DESC
";
$orders_result = mysqli_query($conn, $orders_query);

// Initialize FPDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',16);

// Title
$pdf->Cell(0,10,"Elderflower Café - Sales Report",0,1,'C');
$pdf->SetFont('Arial','',12);
$pdf->Cell(0,10,'Generated on: '.date('M d, Y H:i'),0,1,'C');
$pdf->Ln(5);

// Table header
$pdf->SetFont('Arial','B',12);
$pdf->SetFillColor(102,126,234);
$pdf->SetTextColor(255,255,255);
$pdf->Cell(25,10,'Order #',1,0,'C',true);
$pdf->Cell(35,10,'Cashier',1,0,'C',true);
$pdf->Cell(30,10,'Total',1,0,'C',true);
$pdf->Cell(30,10,'Payment',1,0,'C',true);
$pdf->Cell(30,10,'Change',1,0,'C',true);
$pdf->Cell(40,10,'Date',1,1,'C',true);

// Table rows
$pdf->SetFont('Arial','',11);
$pdf->SetTextColor(0,0,0);

while ($order = mysqli_fetch_assoc($orders_result)) {
    $pdf->Cell(25,10,$order['order_number'],1,0,'C');
    $pdf->Cell(35,10,$order['cashier_name'],1,0,'C');
    $pdf->Cell(30,10,'₱'.number_format($order['total_amount'],2),1,0,'C');
    $pdf->Cell(30,10,'₱'.number_format($order['payment_amount'],2),1,0,'C');
    $pdf->Cell(30,10,'₱'.number_format($order['change_amount'],2),1,0,'C');
    $pdf->Cell(40,10,date('M d, Y H:i', strtotime($order['order_date'])),1,1,'C');
}

// Output PDF to browser
$pdf->Output('I', 'Sales_Report_'.date('Ymd_His').'.pdf');
exit;
?>
