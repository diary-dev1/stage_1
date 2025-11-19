<?php
require 'db.php';
require('fpdf.php');



class PDF extends FPDF {
    function Header() {
        $this->SetFont('Arial','B',14);
        $this->Cell(0,10, 'Rapport des incidents HSE - SMMC Port de Toamasina',0,1,'C');
        $this->Ln(5);
    }

    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial','I',8);
        $this->Cell(0,10,'Page '.$this->PageNo().'/{nb}',0,0,'C');
    }
}

$pdf = new PDF();
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->SetFont('Arial','B',12);

// Entêtes colonnes
$pdf->Cell(30,10, 'ID Incident', 1);
$pdf->Cell(40,10, 'Date', 1);
$pdf->Cell(40,10, 'Type', 1);
$pdf->Cell(40,10, 'Lieu', 1);
$pdf->Cell(30,10, 'Statut', 1);
$pdf->Ln();

$pdf->SetFont('Arial','',11);

$result = $mysqli->query("SELECT incident_id, date_incident, type_incident, location, status FROM incidents ORDER BY created_at DESC");

while ($row = $result->fetch_assoc()) {
    $pdf->Cell(30,10, $row['incident_id'], 1);
    $pdf->Cell(40,10, date('d/m/Y H:i', strtotime($row['date_incident'])), 1);
    $pdf->Cell(40,10, $row['type_incident'], 1);
    $pdf->Cell(40,10, $row['location'], 1);
    $pdf->Cell(30,10, $row['status'], 1);
    $pdf->Ln();
}

$pdf->Output('I', 'rapport_incidents.pdf');
?>
