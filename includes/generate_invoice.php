<?php
session_start();
require_once 'db/UserDao.php';
require_once 'db/RoomsDao.php';
require_once 'db/ReservationDao.php';
require('../vendor/setasign/fpdf/fpdf.php');

const TVA = 0.196;

if (!isset($_SESSION['user_id']) || !isset($_GET['reservation_id'])) {
    header('Location: login.php');
    exit;
}

$user_id = $_SESSION['user_id'];
$reservation_id = $_GET['reservation_id'];

$userDao = new \db\UserDao();
$reservationDao = new \db\ReservationDao();
$roomsDao = new \db\RoomsDao();

$user = $userDao->getUsersByID($user_id);
$reservation = $reservationDao->getReservationsByID($reservation_id);
$room = $roomsDao->getRoomsByID($reservation->room_id);

// Generate a unique invoice ID
$invoice_id = uniqid('N');

class PDF extends FPDF {
    function Header(): void
    {
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(0, 10, 'Facture de l\'Hôtel', 0, 1, 'C');
    }

    function Footer(): void
    {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->PageNo(), 0, 0, 'C');
    }

    function hautDePage($user, $invoice_id): void
    {
        $this->Image('C:\xampp\htdocs\5 - Projet Neptune - Secure\public\image\logo_Neptune.png', 10, 3, 25);
        $this->SetFont('Arial', 'B', 12);
        $this->SetTextColor(0, 0, 200);
        $this->SetXY(10, 30);
        $this->Cell(50, 6, "www.Hotel-Neptune.jm", 0, 2, '', false);
        $this->SetFont('Arial', '', 12);
        $this->SetTextColor(0, 0, 0);
        $this->MultiCell(50, 5, "Adresse de l'hotel\n01 Mykonos\nTel: 05.00.00.00.00\nFax: 05.00.00.00.01", 0, 'L', false);

        $this->SetXY(60, 30);
        $this->SetFillColor(200, 200, 200);
        $this->SetFont('Arial', 'B', 15);
        $this->Cell(140, 6, "FACTURE", 1, 2, 'C', true);
        $this->SetFont('Arial', '', 12);
        $this->SetXY(60, 38);
        $this->MultiCell(130, 5, "Facture n° : $invoice_id\nDate de commande : ".date("m.d.y")."\nMode de paiement : Carte Bancaire", '', 'L', false);
        $this->SetTitle("Facture n° : $invoice_id");

        $this->SetXY(10, 60);
        $this->SetFillColor(200, 200, 200);
        $this->SetFont('Arial', 'B', 12);
        $this->Cell(90, 6, "Adresse de facturation", 1, 2, 'C', true);
        $this->SetFont('Arial', '', 12);
        $this->MultiCell(90, 5, "Client: " . htmlspecialchars($user->lastname) . " " . htmlspecialchars($user->firstname) . "\n" . htmlspecialchars($user->address) . "\n" . htmlspecialchars($user->postal_code) . " " . htmlspecialchars($user->city), 'LRB', 'L', false);
        $position = $this->getY();

        if ($this->getY() > $position) {
            $position = $this->getY();
        }
        $this->SetXY(10, $position + 5);
    }

    function tableArticles($reservation, $room) {
        $checkin_date = new DateTime($reservation->checkin_date);
        $checkout_date = new DateTime($reservation->checkout_date);
        $duree_sejour = $checkin_date->diff($checkout_date)->days;

        $datas = array(
            array(
                $room->id,
                $room->category,
                $room->price . "€",
                $duree_sejour . " jours",
                $reservation->pricetol . "€"
            )
        );

        $header = array('Réf', 'Désignation', 'Prix Unitaire HT', 'Durée', 'Prix Total HT');
        $w = array(20, 102, 25, 20, 23);
        $al = array('C', 'L', 'C', 'C', 'C');

        $this->table($header, $w, $al, $datas);

        $this->SetY($this->GetY() + 5);
        $this->setX(108);
        $this->Cell(74, 6, "Total Hors Taxes", 1, 0, 'L');
        $this->Cell(19, 6, $reservation->pricetol . "€", 1, 2, 'C');

        $this->setX(108);
        $this->Cell(74, 6, "TVA à " . (TVA * 100) . " %", 1, 0, 'L');
        $totalTVA = $reservation->pricetol * TVA;
        $this->Cell(19, 6, $totalTVA . "€", 1, 2, 'C');

        $this->setX(108);
        $this->Cell(74, 6, "Total TTC", 1, 0, 'L');
        $this->Cell(19, 6, ($reservation->pricetol + $totalTVA) . "€", 1, 2, 'C');
    }

    function printTableHeader($header, $w) {
        $this->SetFillColor(200, 200, 200);
        $this->SetTextColor(0);
        $this->SetDrawColor(0, 0, 0);
        $this->SetFont('Arial', 'B', 9);
        for ($i = 0; $i < count($header); $i++) {
            $this->Cell($w[$i], 7, $header[$i], 1, 0, 'C', 1);
        }
        $this->Ln();
        $this->SetFillColor(245, 245, 245);
        $this->SetTextColor(0);
        $this->SetFont('Arial');
    }

    function table($header, $w, $al, $datas) {
        $this->SetLineWidth(.3);
        $this->printTableHeader($header, $w);

        $posStartX = $this->getX();
        $posBeforeX = $posStartX;
        $posBeforeY = $this->getY();
        $posAfterY = $posBeforeY;
        $posStartY = $posBeforeY;

        foreach ($datas as $row) {
            $posBeforeX = $posStartX;
            $posBeforeY = $posAfterY;

            $nb = 0;
            for ($i = 0; $i < count($header); $i++) {
                $nb = max($nb, $this->NbLines($w[$i], $row[$i]));
            }
            $h = 6 * $nb;

            $resultat = $this->CheckPageBreak($h, $w, $header, $posStartX, $posStartY, $posAfterY);
            if ($resultat > 0) {
                $posAfterY = $resultat;
                $posBeforeY = $resultat;
                $posStartY = $resultat;
            }

            for ($i = 0; $i < count($header); $i++) {
                if (isset($row[$i])) {
                    $this->MultiCell($w[$i], 6, strip_tags($row[$i]), '', $al[$i], false);
                }
                if ($posAfterY < $this->getY()) {
                    $posAfterY = $this->getY();
                }
                $posBeforeX += $w[$i];
                $this->setXY($posBeforeX, $posBeforeY);
            }
            $this->Line($posStartX, $posAfterY, $posBeforeX, $posAfterY);
            $this->setXY($posStartX, $posAfterY);
        }

        $this->PrintCols($w, $posStartX, $posStartY, $posAfterY);
    }

    function PrintCols($w, $posStartX, $posStartY, $posAfterY) {
        $this->Line($posStartX, $posStartY, $posStartX, $posAfterY);
        $colX = $posStartX;
        foreach ($w as $row) {
            $colX += $row;
            $this->Line($colX, $posStartY, $colX, $posAfterY);
        }
    }

    function CheckPageBreak($h, $w, $header, $posStartX, $posStartY, $posAfterY) {
        if ($this->GetY() + $h > $this->PageBreakTrigger) {
            $this->PrintCols($w, $posStartX, $posStartY, $posAfterY);
            $this->AddPage();
            $this->printTableHeader($header, $w);
            return $this->GetY();
        }
        return 0;
    }

    function NbLines($w, $txt) {
        $cw = &$this->CurrentFont['cw'];
        if ($w == 0) {
            $w = $this->w - $this->rMargin - $this->x;
        }
        $wmax = ($w - 2 * $this->cMargin) * 1000 / $this->FontSize;
        $s = str_replace("\r", '', $txt);
        $nb = strlen($s);
        if ($nb > 0 and $s[$nb - 1] == "\n") {
            $nb--;
        }
        $sep = -1;
        $i = 0;
        $j = 0;
        $l = 0;
        $nl = 1;
        while ($i < $nb) {
            $c = $s[$i];
            if ($c == "\n") {
                $i++;
                $sep = -1;
                $j = $i;
                $l = 0;
                $nl++;
                continue;
            }
            if ($c == ' ') {
                $sep = $i;
            }
            $l += $cw[$c];
            if ($l > $wmax) {
                if ($sep == -1) {
                    if ($i == $j) {
                        $i++;
                    }
                } else {
                    $i = $sep + 1;
                }
                $sep = -1;
                $j = $i;
                $l = 0;
                $nl++;
            } else {
                $i++;
            }
        }
        return $nl;
    }
}

$pdf = new PDF();
$pdf->AddFont('Arial', '', 'arial.php');
$pdf->AddFont('Arial', 'B', 'arialb.php');
$pdf->AliasNbPages();
$pdf->AddPage();
$pdf->hautDePage($user, $invoice_id);
$pdf->tableArticles($reservation, $room);
$pdf->Output('I', 'facture_'.$invoice_id. '.pdf');
