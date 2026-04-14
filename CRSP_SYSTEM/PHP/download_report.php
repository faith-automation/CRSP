<?php
require('fpdf.php');
include 'db_connect.php'; 


$sql = "SELECT br.id, 
               r.name AS item_name, 
               u1.name AS borrower_name, 
               u2.name AS lender_name, 
               br.status, 
               br.request_date, 
               br.return_date 
        FROM borrow_requests br
        JOIN resources r ON br.item_id = r.id
        JOIN users u1 ON br.borrower_id = u1.id
        JOIN users u2 ON br.lender_id = u2.id
        ORDER BY br.request_date DESC";

$result = $conn->query($sql);

// Create PDF
$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial', 'B', 12); 

// Title
$pdf->Cell(0, 10, 'Borrowing & Lending Report', 0, 1, 'C');
$pdf->Ln(10);

// Table headers
$pdf->SetFont('Arial', 'B', 10); 
$pdf->SetFillColor(0, 128, 0); 
$pdf->SetTextColor(255, 255, 255); 

$pdf->Cell(10, 8, 'ID', 1, 0, 'C', true);
$pdf->Cell(30, 8, 'Item Name', 1, 0, 'C', true);
$pdf->Cell(30, 8, 'Borrower', 1, 0, 'C', true);
$pdf->Cell(30, 8, 'Lender', 1, 0, 'C', true);
$pdf->Cell(20, 8, 'Status', 1, 0, 'C', true);
$pdf->Cell(30, 8, 'Request Date ', 1, 1, 'C', true);


$pdf->SetFont('Arial', '', 9); 
$pdf->SetTextColor(0, 0, 0);


while ($row = $result->fetch_assoc()) {
    $pdf->Cell(10, 8, $row['id'], 1, 0, 'C');
    $pdf->Cell(30, 8, $row['item_name'], 1, 0, 'C');
    $pdf->Cell(30, 8, $row['borrower_name'], 1, 0, 'C');
    $pdf->Cell(30, 8, $row['lender_name'], 1, 0, 'C');
    $pdf->Cell(20, 8, $row['status'], 1, 0, 'C');
    $pdf->Cell(30, 8, $row['request_date'] . ' ' . $row['return_date'], 1, 1, 'C');
}

$pdf->Output('D', 'Borrowing_Report.pdf'); 
?>

