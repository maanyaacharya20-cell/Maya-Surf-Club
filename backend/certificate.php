<?php
header('Content-Type: text/plain; charset=utf-8');
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/../fpdf/fpdf.php';

$email = isset($_POST['email']) ? trim((string)$_POST['email']) : '';
if ($email === '') {
    http_response_code(400);
    echo 'Please enter your email.';
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    http_response_code(400);
    echo 'Please enter a valid email address.';
    exit;
}

$stmt = $conn->prepare("SELECT booking_id, name, activity, course_type, date FROM bookings WHERE email = ? AND status = 'confirmed' AND activity NOT IN ('Café', 'Campfire', 'Flow show') ORDER BY booking_id DESC LIMIT 1");
if (!$stmt) {
    error_log('Certificate query prepare failed: ' . $conn->error);
    http_response_code(500);
    echo 'Unable to process your request currently.';
    exit;
}
$stmt->bind_param('s', $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $row        = $result->fetch_assoc();
    $bookingId  = (int)$row['booking_id'];
    $name       = trim((string)$row['name']);
    $activity   = trim((string)$row['activity']);
    $courseType = trim((string)$row['course_type']);
    $date       = (string)$row['date'];

    // Level: dedicated column first, then course_type, then activity
    $levelRaw = trim((string)($row['level'] ?? ''));
    $level    = $levelRaw ?: ($courseType ?: $activity);

    $certificateDir = __DIR__ . '/../certificates';
    if (!is_dir($certificateDir) && !mkdir($certificateDir, 0755, true)) {
        error_log('Certificate directory creation failed: ' . $certificateDir);
        http_response_code(500);
        echo 'Unable to save certificate at this time.';
        exit;
    }

    $safeFilename = preg_replace('/[^a-zA-Z0-9._-]/', '_', $name);
    $filename     = $safeFilename . '_certificate.pdf';
    $filePath     = $certificateDir . DIRECTORY_SEPARATOR . $filename;
    $signaturePath = __DIR__ . '/signature_clean.png';

    // ══════════════════════════════════════════════════════════════
    // FPDF extension: RoundedRect + DrawWave helper
    // ══════════════════════════════════════════════════════════════
    class CertPDF extends FPDF {

        // Draw a rounded rectangle
        public function RoundedRect($x, $y, $w, $h, $r, $style = 'S') {
            $k   = $this->k;
            $hp  = $this->h;
            $op  = ($style === 'F') ? 'f' : (($style === 'FD' || $style === 'DF') ? 'B' : 'S');
            $arc = 4/3*(sqrt(2)-1);
            $this->_out(sprintf('%.2F %.2F m', ($x+$r)*$k, ($hp-$y)*$k));
            $xc=$x+$w-$r; $yc=$y+$r;
            $this->_out(sprintf('%.2F %.2F l', $xc*$k, ($hp-$y)*$k));
            $this->_Arc($xc+$r*$arc,$yc-$r,$xc+$r,$yc-$r*$arc,$xc+$r,$yc);
            $xc=$x+$w-$r; $yc=$y+$h-$r;
            $this->_out(sprintf('%.2F %.2F l', ($x+$w)*$k, ($hp-$yc)*$k));
            $this->_Arc($xc+$r,$yc+$r*$arc,$xc+$r*$arc,$yc+$r,$xc,$yc+$r);
            $xc=$x+$r; $yc=$y+$h-$r;
            $this->_out(sprintf('%.2F %.2F l', $xc*$k, ($hp-($y+$h))*$k));
            $this->_Arc($xc-$r*$arc,$yc+$r,$xc-$r,$yc+$r*$arc,$xc-$r,$yc);
            $xc=$x+$r; $yc=$y+$r;
            $this->_out(sprintf('%.2F %.2F l', $x*$k, ($hp-$yc)*$k));
            $this->_Arc($xc-$r,$yc-$r*$arc,$xc-$r*$arc,$yc-$r,$xc,$yc-$r);
            $this->_out($op);
        }

        private function _Arc($x1,$y1,$x2,$y2,$x3,$y3) {
            $h = $this->h;
            $this->_out(sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c',
                $x1*$this->k, ($h-$y1)*$this->k,
                $x2*$this->k, ($h-$y2)*$this->k,
                $x3*$this->k, ($h-$y3)*$this->k));
        }

        // Draw a sine-wave decorative line using Bezier segments
        // $x,$y = start point; $totalW = total width; $amplitude = wave height; $waves = number of wave cycles
        public function DrawWave($x, $y, $totalW, $amplitude = 1.5, $waves = 6) {
            $k  = $this->k;
            $hp = $this->h;
            $segW = $totalW / $waves;
            $this->_out(sprintf('%.2F %.2F m', $x*$k, ($hp-$y)*$k));
            for ($i = 0; $i < $waves; $i++) {
                $x0  = $x + $i * $segW;
                $cx1 = $x0 + $segW * 0.25;
                $cy1 = $y - $amplitude;
                $cx2 = $x0 + $segW * 0.75;
                $cy2 = $y + $amplitude;
                $x1  = $x0 + $segW;
                $this->_out(sprintf('%.2F %.2F %.2F %.2F %.2F %.2F c',
                    $cx1*$k, ($hp-$cy1)*$k,
                    $cx2*$k, ($hp-$cy2)*$k,
                    $x1*$k,  ($hp-$y)*$k));
            }
            $this->_out('S');
        }

        // Draw a corner bracket ornament (top-left orientation)
        public function CornerBracket($x, $y, $size, $r, $g, $b) {
            $this->SetDrawColor($r, $g, $b);
            $this->SetLineWidth(0.8);
            // Outer L
            $this->Line($x, $y + $size, $x, $y + 4);
            $this->Line($x, $y,  $x + $size, $y);
            // Inner L (offset inward)
            $inset = 3;
            $this->SetLineWidth(0.3);
            $this->Line($x + $inset, $y + $size - $inset, $x + $inset, $y + $inset + 4);
            $this->Line($x + $inset, $y + $inset, $x + $size - $inset, $y + $inset);
            // Dot at corner
            $this->SetFillColor($r, $g, $b);
            $this->Circle($x, $y, 1.2);
        }

        // Draw a filled circle
        public function Circle($cx, $cy, $r) {
            $this->Ellipse($cx - $r, $cy - $r, 2*$r, 2*$r, 'F');
        }

        // Ellipse helper
        public function Ellipse($x, $y, $rx, $ry, $style = 'S') {
            $lx = 4/3 * (M_SQRT2 - 1) * $rx;
            $ly = 4/3 * (M_SQRT2 - 1) * $ry;
            $k  = $this->k;
            $h  = $this->h;
            $cx = $x + $rx;
            $cy = $y + $ry;
            $op = ($style === 'F') ? 'f' : (($style === 'FD' || $style === 'DF') ? 'B' : 'S');
            $this->_out(sprintf('%.2F %.2F m', ($cx+$rx)*$k, ($h-$cy)*$k));
            $this->_Arc($cx+$rx,$cy-$ly,$cx+$lx,$cy-$ry,$cx,$cy-$ry);
            $this->_Arc($cx-$lx,$cy-$ry,$cx-$rx,$cy-$ly,$cx-$rx,$cy);
            $this->_Arc($cx-$rx,$cy+$ly,$cx-$lx,$cy+$ry,$cx,$cy+$ry);
            $this->_Arc($cx+$lx,$cy+$ry,$cx+$rx,$cy+$ly,$cx+$rx,$cy);
            $this->_out($op);
        }
    }

    // ══════════════════════════════════════════════════════════════
    // COLOURS (Premium Tropical palette)
    // ══════════════════════════════════════════════════════════════
    // Deep Navy   #062B4A  →  r=6,   g=43,  b=74
    // Ocean Teal  #1CA9C9  →  r=28,  g=169, b=201
    // Sunset Orange #E8703A→  r=232, g=112, b=58
    // Cream BG    #FDF6EE  →  r=253, g=246, b=238

    // ══════════════════════════════════════════════════════════════
    // PAGE SETUP — Landscape A4 (297 × 210 mm)
    // ══════════════════════════════════════════════════════════════
    $pdf = new CertPDF('L', 'mm', 'A4');
    $pdf->AddPage();
    $pdf->SetAutoPageBreak(false);

    $W = 297;
    $H = 210;

    // ─── CREAM BACKGROUND ─────────────────────────────────────────
    $pdf->SetFillColor(253, 246, 238);
    $pdf->Rect(0, 0, $W, $H, 'F');

    // ─── OUTER DOUBLE BORDER ──────────────────────────────────────
    // Outer thick navy border
    $pdf->SetDrawColor(6, 43, 74);
    $pdf->SetLineWidth(1.2);
    $pdf->Rect(5, 5, $W-10, $H-10, 'S');
    // Inner thin teal border
    $pdf->SetDrawColor(28, 169, 201);
    $pdf->SetLineWidth(0.4);
    $pdf->Rect(7.5, 7.5, $W-15, $H-15, 'S');

    // ─── TOP NAVY BANNER ──────────────────────────────────────────
    $bannerH = 30;
    $pdf->SetFillColor(6, 43, 74);
    $pdf->Rect(5, 5, $W-10, $bannerH, 'F');

    // ─── BOTTOM NAVY BANNER ───────────────────────────────────────
    $footerH = 13;
    $pdf->SetFillColor(6, 43, 74);
    $pdf->Rect(5, $H-5-$footerH, $W-10, $footerH, 'F');

    // ─── LEFT TEAL ACCENT BAR ─────────────────────────────────────
    $pdf->SetFillColor(28, 169, 201);
    $pdf->Rect(5, 35, 6, $H-10-$bannerH-$footerH, 'F');

    // ─── RIGHT ORANGE ACCENT BAR ──────────────────────────────────
    $pdf->SetFillColor(232, 112, 58);
    $pdf->Rect($W-11, 35, 6, $H-10-$bannerH-$footerH, 'F');

    // ─── CORNER BRACKET ORNAMENTS ─────────────────────────────────
    // Top-left  (teal)
    $pdf->CornerBracket(10, 10, 12, 28, 169, 201);
    // Top-right (mirror via Line calls)
    $pdf->SetDrawColor(28, 169, 201);
    $pdf->SetLineWidth(0.8);
    $pdf->Line($W-10, 10+12, $W-10, 14); $pdf->Line($W-10, 10, $W-22, 10);
    $pdf->SetLineWidth(0.3);
    $pdf->Line($W-13, 10+9, $W-13, 13+4); $pdf->Line($W-13, 13, $W-22+3, 13);
    $pdf->SetFillColor(28, 169, 201);
    $pdf->Circle($W-10, 10, 1.2);
    // Bottom-left (orange)
    $pdf->SetDrawColor(232, 112, 58);
    $pdf->SetLineWidth(0.8);
    $pdf->Line(10, $H-10-12, 10, $H-14); $pdf->Line(10, $H-10, 22, $H-10);
    $pdf->SetLineWidth(0.3);
    $pdf->Line(13, $H-13-9, 13, $H-13-4); $pdf->Line(13, $H-13, 22-3, $H-13);
    $pdf->SetFillColor(232, 112, 58);
    $pdf->Circle(10, $H-10, 1.2);
    // Bottom-right (orange)
    $pdf->Line($W-10, $H-10-12, $W-10, $H-14); $pdf->Line($W-10, $H-10, $W-22, $H-10);
    $pdf->SetLineWidth(0.3);
    $pdf->Line($W-13, $H-13-9, $W-13, $H-13-4); $pdf->Line($W-13, $H-13, $W-22+3, $H-13);
    $pdf->SetFillColor(232, 112, 58);
    $pdf->Circle($W-10, $H-10, 1.2);

    // ─── BRAND TITLE ──────────────────────────────────────────────
    $pdf->SetFont('Arial', 'B', 24);
    $pdf->SetTextColor(253, 246, 238);
    $pdf->SetXY(11, 11);
    $pdf->Cell($W-22, 10, 'MAYA SURF CLUB', 0, 1, 'C');

    // ─── TAGLINE under brand ──────────────────────────────────────
    $pdf->SetFont('Arial', 'B', 6.5);
    $pdf->SetTextColor(28, 169, 201);
    $pdf->SetXY(11, 22.5);
    $pdf->Cell($W-22, 4.5, chr(126) . chr(126) . chr(126) . '   RIDE THE WAVES  *  EMBRACE THE OCEAN  *  MULKI COAST, KARNATAKA   ' . chr(126) . chr(126) . chr(126), 0, 1, 'C');

    // ══════════════════════════════════════════════════════════════
    // VERTICAL LAYOUT MAP  (all Y in mm, landscape A4 297×210)
    //
    //   Top banner:      Y=5  →  Y=35   (30mm)
    //   Body area:       Y=35 →  Y=192  (157mm usable)
    //   Bottom footer:   Y=192→  Y=205  (13mm)
    //
    //   Row  1 – wave divider:          Y=37
    //   Row  2 – CERTIFICATE title:     Y=39  h=14
    //   Row  3 – of Completion line:    Y=54  h=6
    //   Row  4 – PRESENTED TO:          Y=62  h=4
    //   Row  5 – Name:                  Y=67  h=11
    //   Row  6 – name underline:        Y=79
    //   Row  7 – for completing:        Y=82  h=5
    //   Row  8 – course pill:           Y=88  h=9
    //   Row  9 – dot divider:           Y=100
    //   Row 10 – metadata grid:         Y=104 h=16
    //   Row 11 – thin rule:             Y=122
    //   Row 12 – sig + seal block:      Y=130 h=28
    //   Row 13 – bottom wave:           Y=190
    // ══════════════════════════════════════════════════════════════

    $centerX = $W / 2;

    // ─── WAVE DIVIDER (top, below banner) ─────────────────────────
    $pdf->SetDrawColor(28, 169, 201);
    $pdf->SetLineWidth(0.5);
    $pdf->DrawWave(16, 37, $W-32, 1.1, 14);

    // ─── CERTIFICATE HEADING ──────────────────────────────────────
    $pdf->SetFont('Arial', 'B', 40);
    $pdf->SetTextColor(6, 43, 74);
    $pdf->SetXY(16, 39);
    $pdf->Cell($W-32, 14, 'CERTIFICATE', 0, 1, 'C');

    // ─── "OF COMPLETION" with flanking lines + dots ───────────────
    $ofY = 54;
    $pdf->SetDrawColor(28, 169, 201);
    $pdf->SetLineWidth(0.4);
    $pdf->Line($centerX - 52, $ofY + 3, $centerX - 30, $ofY + 3);
    $pdf->Line($centerX + 30, $ofY + 3, $centerX + 52, $ofY + 3);
    $pdf->SetFillColor(28, 169, 201);
    $pdf->Circle($centerX - 52, $ofY + 3, 0.9);
    $pdf->Circle($centerX + 52, $ofY + 3, 0.9);

    $pdf->SetFont('Arial', 'BI', 10.5);
    $pdf->SetTextColor(28, 169, 201);
    $pdf->SetXY(16, $ofY);
    $pdf->Cell($W-32, 6, 'of Completion', 0, 1, 'C');

    // ─── PRESENTED TO ─────────────────────────────────────────────
    $pdf->SetFont('Arial', 'B', 6.5);
    $pdf->SetTextColor(150, 150, 130);
    $pdf->SetXY(16, 62);
    $pdf->Cell($W-32, 4, 'P  R  E  S  E  N  T  E  D     T  O', 0, 1, 'C');

    // ─── RECIPIENT NAME ───────────────────────────────────────────
    $pdf->SetFont('Arial', 'BI', 28);
    $pdf->SetTextColor(232, 112, 58);
    $pdf->SetXY(16, 67);
    $pdf->Cell($W-32, 11, $name, 0, 1, 'C');

    // Name underline: lines + dot composition
    $lineY = 79;
    $pdf->SetDrawColor(6, 43, 74);
    $pdf->SetLineWidth(0.35);
    $pdf->Line($centerX - 58, $lineY, $centerX - 4, $lineY);
    $pdf->Line($centerX + 4,  $lineY, $centerX + 58, $lineY);
    $pdf->SetFillColor(6, 43, 74);
    $pdf->Circle($centerX, $lineY, 1.2);
    $pdf->SetFillColor(28, 169, 201);
    $pdf->Circle($centerX - 61, $lineY, 0.9);
    $pdf->Circle($centerX + 61, $lineY, 0.9);

    // ─── CONTEXT PHRASE ───────────────────────────────────────────
    $pdf->SetFont('Arial', 'I', 8);
    $pdf->SetTextColor(110, 110, 100);
    $pdf->SetXY(16, 82);
    $pdf->Cell($W-32, 5, 'for successfully completing the', 0, 1, 'C');

    // ─── COURSE PILL ──────────────────────────────────────────────
    $pillText  = strtoupper($activity . ($courseType ? '   *   ' . $courseType : ''));
    $pdf->SetFont('Arial', 'B', 9);
    $pillWidth = max(90, $pdf->GetStringWidth($pillText) + 26);
    $pillX     = $centerX - ($pillWidth / 2);
    $pillY     = 88;

    $pdf->SetFillColor(28, 169, 201);
    $pdf->RoundedRect($pillX, $pillY, $pillWidth, 9, 4.5, 'F');
    $pdf->SetTextColor(253, 246, 238);
    $pdf->SetXY($pillX, $pillY + 0.5);
    $pdf->Cell($pillWidth, 8, $pillText, 0, 1, 'C');

    // ─── METADATA GRID: Date | Location | Level ───────────────────
    $gridY     = 101;
    $colW      = 54;
    $gapX      = 12;
    $totalGrid = 3 * $colW + 2 * $gapX;
    $g1X       = ($W - $totalGrid) / 2;
    $g2X       = $g1X + $colW + $gapX;
    $g3X       = $g2X + $colW + $gapX;

    $drawMeta = function($x, $label, $val1, $val2 = '') use ($pdf, $gridY, $colW) {
        $pdf->SetFont('Arial', 'B', 6.5);
        $pdf->SetTextColor(28, 169, 201);
        $pdf->SetXY($x, $gridY);
        $pdf->Cell($colW, 4, strtoupper($label), 0, 1, 'C');
        $pdf->SetFont('Arial', '', 9);
        $pdf->SetTextColor(6, 43, 74);
        $pdf->SetXY($x, $gridY + 5);
        $pdf->Cell($colW, 4.5, $val1, 0, 1, 'C');
        if ($val2 !== '') {
            $pdf->SetXY($x, $gridY + 9.5);
            $pdf->Cell($colW, 4, $val2, 0, 1, 'C');
        }
    };

    $formattedDate = $date ? date('j M Y', strtotime($date)) : date('j M Y');
    $drawMeta($g1X, 'Date',     $formattedDate);
    $drawMeta($g2X, 'Location', 'Mulki Coast,', 'Karnataka');
    $drawMeta($g3X, 'Level',    ucfirst(strtolower($level)));

    // Vertical dividers
    $pdf->SetDrawColor(6, 43, 74);
    $pdf->SetLineWidth(0.25);
    $divTop = $gridY - 1; $divBot = $gridY + 16;
    $pdf->Line($g2X - $gapX/2, $divTop, $g2X - $gapX/2, $divBot);
    $pdf->Line($g3X - $gapX/2, $divTop, $g3X - $gapX/2, $divBot);

    // ─── THIN SEPARATOR RULE ──────────────────────────────────────
    $pdf->SetDrawColor(6, 43, 74);
    $pdf->SetLineWidth(0.2);
    $ruleY = 124;
    $pdf->Line($centerX - 80, $ruleY, $centerX + 80, $ruleY);
    // small teal center diamond on rule
    $pdf->SetFillColor(28, 169, 201);
    $pdf->Circle($centerX, $ruleY, 0.9);

    // ─── SIGNATURE + SEAL BLOCK ───────────────────────────────────
    // Usable bottom zone: Y=126 → Y=188 (62mm — split evenly)
    // Sig block: center-X at W/2-50, Y starts at 130
    // Seal:      center-X at W/2+40, center-Y at 154

    $sigTop    = 130;
    $sigCX     = $centerX - 50;
    $sigBlockW = 58;
    $sigBlockX = $sigCX - $sigBlockW / 2;

    if (file_exists($signaturePath)) {
        [$imgW, $imgH] = getimagesize($signaturePath);
        $smW = 46;
        $smH = $smW * $imgH / $imgW;
        $pdf->Image($signaturePath, $sigBlockX + ($sigBlockW - $smW)/2, $sigTop, $smW, $smH, 'PNG');
        $lineAbove = $sigTop + $smH + 1;
    } else {
        $pdf->SetFont('Arial', 'BI', 20);
        $pdf->SetTextColor(6, 43, 74);
        $pdf->SetXY($sigBlockX, $sigTop + 1);
        $pdf->Cell($sigBlockW, 10, 'Maanya', 0, 1, 'C');
        $lineAbove = $sigTop + 12;
    }

    // Signature underline
    $pdf->SetDrawColor(6, 43, 74);
    $pdf->SetLineWidth(0.6);
    $pdf->Line($sigBlockX, $lineAbove, $sigBlockX + $sigBlockW, $lineAbove);

    $pdf->SetFont('Arial', 'B', 7);
    $pdf->SetTextColor(6, 43, 74);
    $pdf->SetXY($sigBlockX, $lineAbove + 1.5);
    $pdf->Cell($sigBlockW, 4, 'MAANYA', 0, 1, 'C');

    $pdf->SetFont('Arial', '', 6.5);
    $pdf->SetTextColor(100, 100, 100);
    $pdf->SetXY($sigBlockX, $lineAbove + 6);
    $pdf->Cell($sigBlockW, 3.5, 'Head Instructor', 0, 1, 'C');
    $pdf->SetXY($sigBlockX, $lineAbove + 9.5);
    $pdf->Cell($sigBlockW, 3.5, 'Maya Surf Club', 0, 1, 'C');

    // ─── SEAL ─────────────────────────────────────────────────────
    $sealCX = $centerX + 42;
    $sealCY = $sigTop + 14;   // vertically centered in sig block
    $sealR  = 15;
    $sealX  = $sealCX - $sealR;
    $sealY  = $sealCY - $sealR;

    $pdf->SetDrawColor(6, 43, 74);
    $pdf->SetLineWidth(0.9);
    $pdf->Ellipse($sealX, $sealY, $sealR, $sealR, 'S');
    $pdf->SetLineWidth(0.25);
    $inset = 2;
    $pdf->Ellipse($sealX + $inset, $sealY + $inset, $sealR - $inset, $sealR - $inset, 'S');

    $sealDiam = $sealR * 2;
    // MAYA SURF CLUB
    $pdf->SetFont('Arial', 'B', 5);
    $pdf->SetTextColor(6, 43, 74);
    $pdf->SetXY($sealX, $sealCY - 10);
    $pdf->Cell($sealDiam, 4.5, 'MAYA SURF CLUB', 0, 1, 'C');
    // teal rule
    $pdf->SetDrawColor(28, 169, 201);
    $pdf->SetLineWidth(0.35);
    $pdf->Line($sealCX - 7, $sealCY - 5, $sealCX + 7, $sealCY - 5);
    // wave text
    $pdf->SetFont('Arial', 'B', 6.5);
    $pdf->SetTextColor(28, 169, 201);
    $pdf->SetXY($sealX, $sealCY - 6);
    $pdf->Cell($sealDiam, 6, '~ ~ ~', 0, 1, 'C');
    // teal rule
    $pdf->Line($sealCX - 7, $sealCY + 0.5, $sealCX + 7, $sealCY + 0.5);
    // MULKI COAST
    $pdf->SetFont('Arial', '', 4.5);
    $pdf->SetTextColor(6, 43, 74);
    $pdf->SetXY($sealX, $sealCY + 1.5);
    $pdf->Cell($sealDiam, 4, 'MULKI COAST', 0, 1, 'C');
    // KARNATAKA
    $pdf->SetFont('Arial', '', 4);
    $pdf->SetXY($sealX, $sealCY + 5.5);
    $pdf->Cell($sealDiam, 3.5, 'KARNATAKA', 0, 1, 'C');

    // ─── FOOTER BANNER TEXT ───────────────────────────────────────
    $pdf->SetFont('Arial', 'I', 7);
    $pdf->SetTextColor(200, 220, 230);
    $pdf->SetXY(16, $H - 5 - $footerH + 2);
    $pdf->Cell($W-32, 5.5, 'The ocean is our playground  *  respect it, protect it, and enjoy every wave.', 0, 0, 'C');

    // ─── WAVE DIVIDER (bottom, above footer) ──────────────────────
    $pdf->SetDrawColor(232, 112, 58);
    $pdf->SetLineWidth(0.4);
    $pdf->DrawWave(16, $H - 5 - $footerH - 2, $W-32, 1.0, 14);

    // ─── OUTPUT ───────────────────────────────────────────────────
    try {
        $pdf->Output('F', $filePath);
    } catch (Exception $e) {
        error_log('Certificate PDF generation failed: ' . $e->getMessage());
        http_response_code(500);
        echo 'Unable to generate certificate at this time.';
        exit;
    }

    // Serve the PDF file directly with proper headers
    if (file_exists($filePath)) {
        header('Content-Type: application/pdf');
        header('Content-Disposition: attachment; filename="' . basename($filePath) . '"');
        header('Content-Length: ' . filesize($filePath));
        header('Cache-Control: no-cache, no-store, must-revalidate');
        readfile($filePath);
        exit;
    } else {
        error_log('Certificate file not found after generation: ' . $filePath);
        http_response_code(500);
        echo 'Certificate generated but could not be served.';
        exit;
    }

} else {
    http_response_code(404);
    echo 'No confirmed booking found for this email. Please check your email and ensure the booking has been confirmed.';
}
$stmt->close();
?>`