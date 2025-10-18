<?php
require_once('tcpdf/tcpdf.php'); // Include the TCPDF library

if (isset($_GET['username']) && isset($_GET['lesson'])) {
    $username = urldecode($_GET['username']);
    $lesson = urldecode($_GET['lesson']);
    $date = date('F j, Y'); // e.g., December 5, 2025

    // Sanitize variables
    $username = preg_replace('/[^A-Za-z0-9 ]/', '', $username); // Allow spaces in username
    $lesson_formatted = str_replace([' ', ':'], ['', '-'], $lesson); // Replace spaces with nothing and colons with hyphens
    $lesson_formatted = preg_replace('/[^A-Za-z0-9\-]/', '', $lesson_formatted); // Keep valid characters

    // Create new TCPDF instance
    $pdf = new TCPDF('L', PDF_UNIT, 'A4', true, 'UTF-8', false); // 'L' for landscape

    // Set document information
    $pdf->SetCreator('CyberWise Quiz Platform');
    $pdf->SetAuthor('CyberWise');
    $pdf->SetTitle('Certificate of Achievement');
    $pdf->SetSubject('Certificate');
    $pdf->SetKeywords('TCPDF, PDF, certificate, CyberWise');

    // Remove default header and footer
    $pdf->setPrintHeader(false);
    $pdf->setPrintFooter(false);
    
    // Set margins to zero to allow full-page background
    $pdf->SetMargins(0, 0, 0);
    $pdf->SetAutoPageBreak(false, 0);

    // Add a page
    $pdf->AddPage();

    // Add background image - make it slightly larger than the page
    $imagePath = 'assets/cert_bg.jpg';
    
    // Get page dimensions
    $pageWidth = $pdf->getPageWidth();
    $pageHeight = $pdf->getPageHeight();
    
    // Calculate dimensions for a slightly larger image (105% of original size)
    $imageWidth = $pageWidth * 1.07;
    $imageHeight = $pageHeight * 1.07;
    
    // Calculate position to keep image centered (negative values to expand beyond page borders)
    $xPos = ($pageWidth - $imageWidth) / 2;
    $yPos = ($pageHeight - $imageHeight) / 2;
    
    // Set image to be larger than the page and centered
    $pdf->Image($imagePath, $xPos, $yPos, $imageWidth, $imageHeight, '', '', '', false, 300, 'C', false, false, 0);

    // Reset margins for content
    $pdf->SetMargins(PDF_MARGIN_LEFT, PDF_MARGIN_TOP, PDF_MARGIN_RIGHT);
    
    // Set title
    $pdf->SetFont('times', 'B', 40);
    $pdf->SetTextColor(0, 102, 204); // Blue color
    $pdf->Ln(35);
    $pdf->Cell(0, 15, 'Certificate of Achievement', 0, 1, 'C');

    // Set subtitle
    $pdf->SetFont('helvetica', 'I', 18);
    $pdf->SetTextColor(0, 0, 0); // Black color
    $pdf->Ln(10);
    $pdf->Cell(0, 10, 'This certificate is presented to', 0, 1, 'C');

    // Display username
    $pdf->SetFont('times', 'B', 30);
    $pdf->SetTextColor(255, 102, 0); // Orange color
    $pdf->Cell(0, 15, $username, 0, 1, 'C');

    // Set lesson details
    $pdf->SetFont('times', 'I', 20);
    $pdf->SetTextColor(0, 0, 0); // Black color
    $pdf->Ln(5);
    $pdf->Cell(0, 10, 'For successfully completing the lesson:', 0, 1, 'C');
    $pdf->SetFont('times', 'B', 22);
    $pdf->SetTextColor(0, 102, 204); // Blue color
    $pdf->Cell(0, 15, $lesson, 0, 1, 'C');

    // Professional statement
    $pdf->SetFont('helvetica', '', 16);
    $pdf->SetTextColor(0, 0, 0); // Black color
    $pdf->Ln(10);
    $pdf->MultiCell(0, 10, 'This certifies that the individual above has demonstrated proficiency in the completion of the lesson, earning a well-deserved recognition of achievement. We commend their dedication and commitment to continued learning and excellence.', 0, 'C', 0, 1, '', '', true);

    // Awarded date
    $pdf->SetFont('helvetica', 'I', 14);
    $pdf->SetTextColor(100, 100, 100); // Gray color
    $pdf->Ln(10);
    $pdf->Cell(0, 10, "Awarded on $date", 0, 1, 'C');

    // Add a decorative line
    $pdf->SetDrawColor(0, 102, 204); // Blue color
    $pdf->Line(20, $pdf->GetY() + 10, $pageWidth - 20, $pdf->GetY() + 10);

    // Footer
    $pdf->SetFont('helvetica', '', 12);
    $pdf->SetTextColor(100, 100, 100);
    $pdf->Ln(14);
    $pdf->Cell(0, 10, 'CyberWise Quiz Platform', 0, 1, 'C');

    // Set appropriate headers for PDF
    if (!headers_sent()) {
        header('Content-Type: application/pdf');
        // This header will make the PDF open in a new tab when the link is clicked
        header('Content-Disposition: inline; filename="' . $lesson_formatted . '_CyberWise_Certificate_' . $username . '.pdf"');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('X-Content-Type-Options: nosniff');
    }

    // Output the PDF as inline view
    $pdf->Output("{$lesson_formatted}_CyberWise_Certificate_{$username}.pdf", 'I');
    exit;
} else {
    // If parameters are missing, redirect or show error
    header('Location: index.html'); // Or your error page
    exit;
}
?>