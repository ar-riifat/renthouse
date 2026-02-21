<?php
class SimplePDF {
    private $objects = [];
    private $pages = [];
    private $fontObjId = 0;

    private function addObject($content){
        $this->objects[] = $content;
        return count($this->objects);
    }

    public function __construct(){
        $this->fontObjId = $this->addObject("<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>");
    }

    public function addPageWithText($lines){
        $y = 760;
        $stream = "BT\n/F1 12 Tf\n";
        foreach($lines as $line){
            $safe = str_replace(["\\","(",")"], ["\\\\","\(","\)"], $line);
            $stream .= "72 $y Td ($safe) Tj\n";
            $y -= 18;
        }
        $stream .= "ET\n";
        $content = "<< /Length ".strlen($stream)." >>\nstream\n".$stream."endstream";
        $contentId = $this->addObject($content);

        $pageId = $this->addObject("<< /Type /Page /Parent 0 0 R /MediaBox [0 0 612 792] /Resources << /Font << /F1 ".$this->fontObjId." 0 R >> >> /Contents ".$contentId." 0 R >>");
        $this->pages[] = $pageId;
    }

    public function output(){
        $kids = [];
        foreach($this->pages as $pid){ $kids[] = "$pid 0 R"; }
        $pagesTreeId = $this->addObject("<< /Type /Pages /Kids [ ".implode(" ",$kids)." ] /Count ".count($this->pages)." >>");

        foreach($this->pages as $pid){
            $this->objects[$pid-1] = str_replace("/Parent 0 0 R", "/Parent $pagesTreeId 0 R", $this->objects[$pid-1]);
        }

        $catalogId = $this->addObject("<< /Type /Catalog /Pages $pagesTreeId 0 R >>");

        $pdf = "%PDF-1.4\n";
        $offsets = [0];
        for($i=1;$i<=count($this->objects);$i++){
            $offsets[$i] = strlen($pdf);
            $pdf .= $i." 0 obj\n".$this->objects[$i-1]."\nendobj\n";
        }
        $xrefPos = strlen($pdf);
        $pdf .= "xref\n0 ".(count($this->objects)+1)."\n";
        $pdf .= "0000000000 65535 f \n";
        for($i=1;$i<=count($this->objects);$i++){
            $pdf .= sprintf("%010d 00000 n ", $offsets[$i])."\n";
        }
        $pdf .= "trailer\n<< /Size ".(count($this->objects)+1)." /Root $catalogId 0 R >>\nstartxref\n$xrefPos\n%%EOF";
        return $pdf;
    }
}
?>
