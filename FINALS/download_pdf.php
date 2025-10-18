
<?php
// Modified to support both POST and GET requests
if ((($_SERVER["REQUEST_METHOD"] === "POST" || $_SERVER["REQUEST_METHOD"] === "GET")) && 
    ((isset($_POST['lesson']) && isset($_POST['title'])) || (isset($_GET['lesson']) && isset($_GET['title'])))) {
    
    // Get parameters from either POST or GET
    $lessonFile = isset($_POST['lesson']) ? $_POST['lesson'] : $_GET['lesson'];
    $lessonTitle = isset($_POST['title']) ? $_POST['title'] : $_GET['title'];

    // Check if the lesson file exists
    if (!file_exists($lessonFile)) {
        die('The requested lesson file does not exist.');
    }

    // Start output buffering
    ob_start();
    // Include the specified lesson file to capture its rendered HTML
    include $lessonFile;
    $renderedHtml = ob_get_clean(); // Capture the full rendered HTML

    // Extract only the relevant lesson content
    $dom = new DOMDocument();
    libxml_use_internal_errors(true); // Suppress HTML parsing warnings
    $dom->loadHTML($renderedHtml);
    libxml_clear_errors();

    $lessonContent = '';
    $containers = $dom->getElementsByTagName('div');
    foreach ($containers as $container) {
        if ($container->getAttribute('class') === 'lesson-content') {
            $lessonContent .= $dom->saveHTML($container);
        }
    }

    // Ensure only necessary content is included
    if (empty($lessonContent)) {
        die('Unable to extract lesson content.');
    }

    // Include TCPDF library
    require_once('tcpdf/tcpdf.php');

    // Create new PDF document
    $pdf = new TCPDF();
    $pdf->SetCreator(PDF_CREATOR);
    $pdf->SetAuthor('CyberWise');
    $pdf->SetTitle($lessonTitle);
    $pdf->SetSubject('Cybersecurity Lesson');
    $pdf->SetKeywords('Cybersecurity, Lesson');

    // Add a page
    $pdf->AddPage();

    // Apply styling
    $styledContent = '
        <style>
            body {
                font-family: Arial, sans-serif;
                color: black;
                font-size: 11px;
                line-height: 1.6; /* Adjust spacing */
            }
            h1 {
                font-size: 18px;
                color: black;
                text-align: center;
                margin-bottom: 5px; /* Significantly reduced from 20px to 5px */
                padding-bottom: 0;
            }
            h2 {
                line-height: 2.5; /* Adjust spacing */
                font-size: 14px;
                margin-top: 20px;
                margin-bottom: 15px;
                color: black;
            }
            p {
                font-size: 10px;
                margin-bottom: 15px;
                color: black;
            }
            ul {
                font-size: 10px;
                margin-bottom: 20px;
            }
            li {
                margin-bottom: 5px;
            }
        </style>
        <h1>' . $lessonTitle . '</h1>
        ' . $lessonContent;

    // Write the styled content into the PDF
    $pdf->SetFont('dejavusans', '', 10); // Base font size
    $pdf->writeHTML($styledContent, true, false, true, false, '');

    // Clear any output that might have been sent before
    if (ob_get_contents()) ob_clean();
    
    // Ensure no whitespace or other content is sent before headers
    if (!headers_sent()) {
        // Set appropriate headers for PDF
        header('Content-Type: application/pdf');
        
        // Prevent download with these headers
        header('Content-Disposition: inline; filename="' . $lessonTitle . '.pdf"');
        header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
        header('Pragma: no-cache');
        header('X-Content-Type-Options: nosniff');
    }

    // Ignore the action parameter and always display inline
    $pdf->Output($lessonTitle . '.pdf', 'I'); // 'I' sends to browser inline
    exit;
}
?>