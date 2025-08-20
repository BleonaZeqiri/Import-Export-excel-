<?php
session_start();
$con = mysqli_connect("localhost", "root", "", "VivaFresh");
require 'vendor/autoload.php';

use PhpOffice\PhpSpreadsheet\IOFactory;

if (isset($_POST["import_file_btn"])) {
    $allowed_ext = ['xls', 'csv', 'xlsx'];
    $fileName = $_FILES['import_file']['name'];
    $checking = explode('.', $fileName);
    $file_ext = strtolower(end($checking));

    if (in_array($file_ext, $allowed_ext)) {
        // Rrit kufijtë për file të mëdha
        ini_set('memory_limit', '512M');
        ini_set('max_execution_time', 300); // 5 minuta

        $targetPath = $_FILES['import_file']['tmp_name'];
        $reader = IOFactory::createReaderForFile($targetPath);
        $reader->setReadDataOnly(true);

        $spreadsheet = $reader->load($targetPath);
        $worksheet = $spreadsheet->getActiveSheet();

        $rowIterator = $worksheet->getRowIterator();
        $isFirstRow = true;

        foreach ($rowIterator as $row) {
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(false);
            $rowData = [];

            foreach ($cellIterator as $cell) {
                $rowData[] = mysqli_real_escape_string($con, $cell->getValue());
            }

            // Skip header row (nëse Excel ka header)
            if ($isFirstRow) {
                $isFirstRow = false;
                continue;
            }

            // Marrim të dhënat sipas kolonave të tua
            $shifra_arkatares = $rowData[1];
            $sifra_oe = $rowData[2];
            $emri_arkatares = $rowData[3];
            $shitjet_apos_ne_vlere_euro = $rowData[4];
            $nr_trans_te_shitjeve_apos = $rowData[5];
            $vlera_euro_trans_skanuara_loyalty = $rowData[6];
            $nr_trans_te_skanuara_loyalty = $rowData[7];
            $skanimet_e_karteles_te_pikes = $rowData[8];
            $skanimet_unike_per_konsumator = $rowData[9];
            $pika_user_arkatar = $rowData[10];


            $in_query = "INSERT INTO arkataret (
                shifra_arkatares, 
                sifra_oe, 
                emri_arkatares,
                shitjet_apos_ne_vlere_euro,
                nr_trans_te_shitjeve_apos,
                vlera_euro_trans_skanuara_loyalty,
                nr_trans_te_skanuara_loyalty,
                skanimet_e_karteles_te_pikes,
                skanimet_unike_per_konsumator,
                pika_user_arkatar
            ) VALUES (
                '$shifra_arkatares', 
                '$sifra_oe', 
                '$emri_arkatares',
                '$shitjet_apos_ne_vlere_euro',
                '$nr_trans_te_shitjeve_apos',
                '$vlera_euro_trans_skanuara_loyalty',
                '$nr_trans_te_skanuara_loyalty',
                '$skanimet_e_karteles_te_pikes',
                '$skanimet_unike_per_konsumator',
                '$pika_user_arkatar'
            )";

            mysqli_query($con, $in_query);
        }

        $_SESSION['status'] = "Imported Successfully";
        header("Location: index.php");
        exit(0);
    } else {
        $_SESSION['status'] = "Invalid File Format";
        header("Location: index.php");
        exit(0);
    }
}
?>