<?php
require 'vendor/autoload.php'; // ngarko librarinë

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\IOFactory;

if (isset($_POST['save_excel_data'])) {
    $fileName = $_FILES['import_file']['name'];
    $file_ext = pathinfo($fileName, PATHINFO_EXTENSION);
    $allowed_ext = ['xls', 'csv', 'xlsx'];

    if (in_array($file_ext, $allowed_ext)) {
        $inputFileNamePath = $_FILES['import_file']['tmp_name'];

        try {
            // Lexo dokumentin Excel
            $spreadsheet = IOFactory::load($inputFileNamePath);

            // Konverto të gjitha të dhënat e faqes aktive në një array
            $excelData = $spreadsheet->getActiveSheet()->toArray();

            // Shfaq të dhënat
            echo "<h3>Të dhënat nga Excel:</h3>";
            echo "<table border='1' cellpadding='5'>";
            foreach ($excelData as $row) {
                echo "<tr>";
                foreach ($row as $cell) {
                    echo "<td>" . htmlspecialchars($cell) . "</td>";
                }
                echo "</tr>";
            }
            echo "</table>";

        } catch (Exception $e) {
            echo "Gabim gjatë leximit të Excel-it: " . $e->getMessage();
        }

    } else {
        echo "⚠️ Skedari nuk ka format të lejuar. Vetëm xls, xlsx dhe csv lejohen.";
    }
}
?>

<!DOCTYPE html>
<html>

<head>
    <title>Excel Upload</title>
</head>

<body>
    <h2>Ngarko një Excel për ta lexuar</h2>
    <form method="POST" enctype="multipart/form-data">
        <input type="file" name="import_file" required>
        <button type="submit" name="save_excel_data">Lexo Excel</button>
    </form>
</body>

</html>