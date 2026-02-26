<?php
/* Version: 1.86   ||  Date:    2023-01-31       */

define('FPDF_VERSION','1.86');

class FPDF
{
    protected $page;
    protected $n;
    protected $offsets;
    protected $buffer;
    protected $pages;
    protected $state;
    protected $compress;
    protected $k;
    protected $DefOrientation;
    protected $CurOrientation;
    protected $StdPageSizes;
    protected $DefPageSize;
    protected $CurPageSize;
    protected $CurRotation;
    protected $PageInfo;
    protected $wPt, $hPt;
    protected $w, $h;
    protected $lMargin;
    protected $tMargin;
    protected $rMargin;
    protected $bMargin;
    protected $cMargin;
    protected $x, $y;
    protected $lasth;
    protected $LineWidth;
    protected $fontpath;
    protected $CoreFonts;
    protected $fonts;
    protected $FontFiles;
    protected $encodings;
    protected $cmaps;
    protected $FontFamily;
    protected $FontStyle;
    protected $underline;
    protected $CurrentFont;
    protected $FontSizePt;
    protected $FontSize;
    protected $DrawColor;
    protected $FillColor;
    protected $TextColor;
    protected $ColorFlag;
    protected $WithAlpha;
    protected $ws;
    protected $images;
    protected $PageLinks;
    protected $links;
    protected $AutoPageBreak;
    protected $PageBreakTrigger;
    protected $InHeader;
    protected $InFooter;
    protected $AliasNbPages;
    protected $ZoomMode;
    protected $LayoutMode;
    protected $metadata;
    protected $PDFVersion;

    function __construct($orientation='P', $unit='mm', $size='A4')
    {
        $this->_dochecks();
        $this->state = 0;
        $this->page = 0;
        $this->n = 2;
        $this->buffer = '';
        $this->pages = array();
        $this->PageInfo = array();
        $this->fonts = array();
        $this->FontFiles = array();
        $this->encodings = array();
        $this->cmaps = array();
        $this->images = array();
        $this->links = array();
        $this->InHeader = false;
        $this->InFooter = false;
        $this->lasth = 0;
        $this->FontFamily = '';
        $this->FontStyle = '';
        $this->FontSizePt = 12;
        $this->underline = false;
        $this->DrawColor = '0 G';
        $this->FillColor = '0 g';
        $this->TextColor = '0 g';
        $this->ColorFlag = false;
        $this->WithAlpha = false;
        $this->ws = 0;
        $this->fontpath = '';
        $this->CoreFonts = array('courier', 'helvetica', 'times', 'symbol', 'zapfdingbats');
        
        if($unit=='pt')
            $this->k = 1;
        elseif($unit=='mm')
            $this->k = 72/25.4;
        elseif($unit=='cm')
            $this->k = 72/2.54;
        elseif($unit=='in')
            $this->k = 72;
        else
            $this->Error('Incorrect unit: '.$unit);
        
        $this->StdPageSizes = array('a3'=>array(841.89,1190.55), 'a4'=>array(595.28,841.89), 'a5'=>array(420.94,595.28),
            'letter'=>array(612,792), 'legal'=>array(612,1008));
        $size = $this->_getpagesize($size);
        $this->DefPageSize = $size;
        $this->CurPageSize = $size;
        
        $orientation = strtolower($orientation);
        if($orientation=='p' || $orientation=='portrait')
        {
            $this->DefOrientation = 'P';
            $this->w = $size[0];
            $this->h = $size[1];
        }
        elseif($orientation=='l' || $orientation=='landscape')
        {
            $this->DefOrientation = 'L';
            $this->w = $size[1];
            $this->h = $size[0];
        }
        else
            $this->Error('Incorrect orientation: '.$orientation);
        
        $this->CurOrientation = $this->DefOrientation;
        $this->wPt = $this->w*$this->k;
        $this->hPt = $this->h*$this->k;
        $this->CurRotation = 0;
        
        $margin = 28.35/$this->k;
        $this->SetMargins($margin,$margin);
        $this->cMargin = $margin/10;
        $this->LineWidth = .567/$this->k;
        $this->SetAutoPageBreak(true,2*$margin);
        $this->SetDisplayMode('default');
        $this->SetCompression(true);
        $this->PDFVersion = '1.3';
        $this->metadata = array();
    }

    function SetMargins($left, $top, $right=null)
    {
        $this->lMargin = $left;
        $this->tMargin = $top;
        if($right===null)
            $right = $left;
        $this->rMargin = $right;
    }

    function SetAutoPageBreak($auto, $margin=0)
    {
        $this->AutoPageBreak = $auto;
        $this->bMargin = $margin;
        $this->PageBreakTrigger = $this->h-$margin;
    }

    function SetDisplayMode($zoom, $layout='default')
    {
        if($zoom=='fullpage' || $zoom=='fullwidth' || $zoom=='real' || $zoom=='default' || !is_string($zoom))
            $this->ZoomMode = $zoom;
        else
            $this->Error('Incorrect zoom display mode: '.$zoom);
        
        if($layout=='single' || $layout=='continuous' || $layout=='two' || $layout=='default')
            $this->LayoutMode = $layout;
        else
            $this->Error('Incorrect layout display mode: '.$layout);
    }

    function SetCompression($compress)
    {
        if(function_exists('gzcompress'))
            $this->compress = $compress;
        else
            $this->compress = false;
    }

    function Error($msg)
    {
        throw new Exception('FPDF error: '.$msg);
    }

    function Close()
    {
        if($this->state==3)
            return;
        if($this->page==0)
            $this->AddPage();
        $this->InFooter = true;
        $this->Footer();
        $this->InFooter = false;
        $this->_endpage();
        $this->_enddoc();
    }

    function AddPage($orientation='', $size='', $rotation=0)
    {
        if($this->state==3)
            $this->Error('The document is closed');
        
        $family = $this->FontFamily;
        $style = $this->FontStyle.($this->underline ? 'U' : '');
        $fontsize = $this->FontSizePt;
        $lw = $this->LineWidth;
        $dc = $this->DrawColor;
        $fc = $this->FillColor;
        $tc = $this->TextColor;
        $cf = $this->ColorFlag;
        
        if($this->page>0)
        {
            $this->InFooter = true;
            $this->Footer();
            $this->InFooter = false;
            $this->_endpage();
        }
        
        $this->_beginpage($orientation,$size,$rotation);
        $this->_out('2 J');
        $this->LineWidth = $lw;
        $this->_out(sprintf('%.2F w',$lw*$this->k));
        
        if($family)
            $this->SetFont($family,$style,$fontsize);
        
        $this->DrawColor = $dc;
        if($dc!='0 G')
            $this->_out($dc);
        $this->FillColor = $fc;
        if($fc!='0 g')
            $this->_out($fc);
        $this->TextColor = $tc;
        $this->ColorFlag = $cf;
        
        $this->InHeader = true;
        $this->Header();
        $this->InHeader = false;
        
        if($this->LineWidth!=$lw)
        {
            $this->LineWidth = $lw;
            $this->_out(sprintf('%.2F w',$lw*$this->k));
        }
        
        if($family)
            $this->SetFont($family,$style,$fontsize);
        
        if($this->DrawColor!=$dc)
        {
            $this->DrawColor = $dc;
            $this->_out($dc);
        }
        if($this->FillColor!=$fc)
        {
            $this->FillColor = $fc;
            $this->_out($fc);
        }
        $this->TextColor = $tc;
        $this->ColorFlag = $cf;
    }

    function Header()
    {
    }

    function Footer()
    {
    }

    function PageNo()
    {
        return $this->page;
    }

    function SetDrawColor($r, $g=null, $b=null)
    {
        if(($r==0 && $g==0 && $b==0) || $g===null)
            $this->DrawColor = sprintf('%.3F G',$r/255);
        else
            $this->DrawColor = sprintf('%.3F %.3F %.3F RG',$r/255,$g/255,$b/255);
        if($this->page>0)
            $this->_out($this->DrawColor);
    }

    function SetFillColor($r, $g=null, $b=null)
    {
        if(($r==0 && $g==0 && $b==0) || $g===null)
            $this->FillColor = sprintf('%.3F g',$r/255);
        else
            $this->FillColor = sprintf('%.3F %.3F %.3F rg',$r/255,$g/255,$b/255);
        $this->ColorFlag = ($this->FillColor!=$this->TextColor);
        if($this->page>0)
            $this->_out($this->FillColor);
    }

    function SetTextColor($r, $g=null, $b=null)
    {
        if(($r==0 && $g==0 && $b==0) || $g===null)
            $this->TextColor = sprintf('%.3F g',$r/255);
        else
            $this->TextColor = sprintf('%.3F %.3F %.3F rg',$r/255,$g/255,$b/255);
        $this->ColorFlag = ($this->FillColor!=$this->TextColor);
    }

    function GetStringWidth($s)
    {
        $s = (string)$s;
        $cw = &$this->CurrentFont['cw'];
        $w = 0;
        $l = strlen($s);
        for($i=0;$i<$l;$i++)
            $w += isset($cw[$s[$i]]) ? $cw[$s[$i]] : 0;
        return $w*$this->FontSize/1000;
    }

    function SetFont($family, $style='', $size=0)
    {
        if($family=='')
            $family = $this->FontFamily;
        else
            $family = strtolower($family);
        
        $style = strtoupper($style);
        if(strpos($style,'U')!==false)
        {
            $this->underline = true;
            $style = str_replace('U','',$style);
        }
        else
            $this->underline = false;
        
        if($style=='IB')
            $style = 'BI';
        
        if($size==0)
            $size = $this->FontSizePt;
        
        if($this->FontFamily==$family && $this->FontStyle==$style && $this->FontSizePt==$size)
            return;
        
        $fontkey = $family.$style;
        if(!isset($this->fonts[$fontkey]))
        {
            if($family=='arial')
                $family = 'helvetica';
            
            if(in_array($family,$this->CoreFonts))
            {
                if($family=='symbol' || $family=='zapfdingbats')
                    $style = '';
                $fontkey = $family.$style;
                if(!isset($this->fonts[$fontkey]))
                    $this->AddCoreFont($family,$style);
            }
            else
                $this->Error('Undefined font: '.$family.' '.$style);
        }
        
        $this->FontFamily = $family;
        $this->FontStyle = $style;
        $this->FontSizePt = $size;
        $this->FontSize = $size/$this->k;
        $this->CurrentFont = &$this->fonts[$fontkey];
        if($this->page>0)
            $this->_out(sprintf('BT /F%d %.2F Tf ET',$this->CurrentFont['i'],$this->FontSizePt));
    }

    function AddCoreFont($family, $style='')
    {
        $fontkey = $family.$style;
        if(isset($this->fonts[$fontkey]))
            return;
        
        $cw = $this->_getcorefontwidths($family);
        $name = ucfirst($family);
        if($style=='B')
            $name .= '-Bold';
        elseif($style=='I')
            $name .= '-Oblique';
        elseif($style=='BI')
            $name .= '-BoldOblique';
        
        $info = array(
            'i' => count($this->fonts)+1,
            'type' => 'Core',
            'name' => $name,
            'up' => -100,
            'ut' => 50,
            'cw' => $cw
        );
        
        $this->fonts[$fontkey] = $info;
    }

    function Cell($w, $h=0, $txt='', $border=0, $ln=0, $align='', $fill=false, $link='')
    {
        $k = $this->k;
        if($this->y+$h>$this->PageBreakTrigger && !$this->InHeader && !$this->InFooter && $this->AcceptPageBreak())
        {
            $x = $this->x;
            $ws = $this->ws;
            if($ws>0)
            {
                $this->ws = 0;
                $this->_out('0 Tw');
            }
            $this->AddPage($this->CurOrientation,$this->CurPageSize,$this->CurRotation);
            $this->x = $x;
            if($ws>0)
            {
                $this->ws = $ws;
                $this->_out(sprintf('%.3F Tw',$ws*$k));
            }
        }
        
        if($w==0)
            $w = $this->w-$this->rMargin-$this->x;
        
        $s = '';
        if($fill || $border==1)
        {
            if($fill)
                $op = ($border==1) ? 'B' : 'f';
            else
                $op = 'S';
            $s = sprintf('%.2F %.2F %.2F %.2F re %s ',$this->x*$k,($this->h-$this->y)*$k,$w*$k,-$h*$k,$op);
        }
        
        if(is_string($border))
        {
            $x = $this->x;
            $y = $this->y;
            if(strpos($border,'L')!==false)
                $s .= sprintf('%.2F %.2F m %.2F %.2F l S ',$x*$k,($this->h-$y)*$k,$x*$k,($this->h-($y+$h))*$k);
            if(strpos($border,'T')!==false)
                $s .= sprintf('%.2F %.2F m %.2F %.2F l S ',$x*$k,($this->h-$y)*$k,($x+$w)*$k,($this->h-$y)*$k);
            if(strpos($border,'R')!==false)
                $s .= sprintf('%.2F %.2F m %.2F %.2F l S ',($x+$w)*$k,($this->h-$y)*$k,($x+$w)*$k,($this->h-($y+$h))*$k);
            if(strpos($border,'B')!==false)
                $s .= sprintf('%.2F %.2F m %.2F %.2F l S ',$x*$k,($this->h-($y+$h))*$k,($x+$w)*$k,($this->h-($y+$h))*$k);
        }
        
        if($txt!=='')
        {
            if(!isset($this->CurrentFont))
                $this->Error('No font has been set');
            
            if($align=='R')
                $dx = $w-$this->cMargin-$this->GetStringWidth($txt);
            elseif($align=='C')
                $dx = ($w-$this->GetStringWidth($txt))/2;
            else
                $dx = $this->cMargin;
            
            if($this->ColorFlag)
                $s .= 'q '.$this->TextColor.' ';
            
            $txt2 = str_replace(')','\\)',str_replace('(','\\(',str_replace('\\','\\\\',$txt)));
            $s .= sprintf('BT %.2F %.2F Td (%s) Tj ET',($this->x+$dx)*$k,($this->h-($this->y+.5*$h+.3*$this->FontSize))*$k,$txt2);
            
            if($this->underline)
                $s .= ' '.$this->_dounderline($this->x+$dx,$this->y+.5*$h+.3*$this->FontSize,$txt);
            
            if($this->ColorFlag)
                $s .= ' Q';
        }
        
        if($s)
            $this->_out($s);
        
        $this->lasth = $h;
        if($ln>0)
        {
            $this->y += $h;
            if($ln==1)
                $this->x = $this->lMargin;
        }
        else
            $this->x += $w;
    }

    function Ln($h=null)
    {
        $this->x = $this->lMargin;
        if($h===null)
            $this->y += $this->lasth;
        else
            $this->y += $h;
    }

    function AcceptPageBreak()
    {
        return $this->AutoPageBreak;
    }

    function Output($dest='', $name='', $isUTF8=false)
    {
        $this->Close();
        
        if(strlen($name)==1 && strlen($dest)!=1)
        {
            $tmp = $dest;
            $dest = $name;
            $name = $tmp;
        }
        
        if($dest=='')
            $dest = 'I';
        if($name=='')
            $name = 'doc.pdf';
        
        switch(strtoupper($dest))
        {
            case 'I':
                $this->_checkoutput();
                if(PHP_SAPI!='cli')
                {
                    header('Content-Type: application/pdf');
                    header('Content-Disposition: inline; filename="'.$name.'"');
                    header('Cache-Control: private, max-age=0, must-revalidate');
                    header('Pragma: public');
                }
                echo $this->buffer;
                break;
            case 'D':
                $this->_checkoutput();
                header('Content-Type: application/x-download');
                header('Content-Disposition: attachment; filename="'.$name.'"');
                header('Cache-Control: private, max-age=0, must-revalidate');
                header('Pragma: public');
                echo $this->buffer;
                break;
            case 'F':
                if(!file_put_contents($name,$this->buffer))
                    $this->Error('Unable to create output file: '.$name);
                break;
            case 'S':
                return $this->buffer;
            default:
                $this->Error('Incorrect output destination: '.$dest);
        }
        return '';
    }

    protected function _dochecks()
    {
        if(ini_get('mbstring.func_overload') & 2)
            $this->Error('mbstring overloading must be disabled');
    }

    protected function _getpagesize($size)
    {
        if(is_string($size))
        {
            $size = strtolower($size);
            if(!isset($this->StdPageSizes[$size]))
                $this->Error('Unknown page size: '.$size);
            $a = $this->StdPageSizes[$size];
            return array($a[0]/$this->k, $a[1]/$this->k);
        }
        else
        {
            if($size[0]>$size[1])
                return array($size[1], $size[0]);
            else
                return $size;
        }
    }

    protected function _beginpage($orientation, $size, $rotation)
    {
        $this->page++;
        $this->pages[$this->page] = '';
        $this->state = 2;
        $this->x = $this->lMargin;
        $this->y = $this->tMargin;
        $this->FontFamily = '';
        
        if($orientation=='')
            $orientation = $this->DefOrientation;
        else
            $orientation = strtoupper($orientation[0]);
        
        if($size=='')
            $size = $this->DefPageSize;
        else
            $size = $this->_getpagesize($size);
        
        if($orientation!=$this->CurOrientation || $size[0]!=$this->CurPageSize[0] || $size[1]!=$this->CurPageSize[1])
        {
            if($orientation=='P')
            {
                $this->w = $size[0];
                $this->h = $size[1];
            }
            else
            {
                $this->w = $size[1];
                $this->h = $size[0];
            }
            $this->wPt = $this->w*$this->k;
            $this->hPt = $this->h*$this->k;
            $this->PageBreakTrigger = $this->h-$this->bMargin;
            $this->CurOrientation = $orientation;
            $this->CurPageSize = $size;
        }
        
        if($orientation!=$this->DefOrientation || $size[0]!=$this->DefPageSize[0] || $size[1]!=$this->DefPageSize[1])
            $this->PageInfo[$this->page]['size'] = array($this->wPt, $this->hPt);
        
        if($rotation!=0)
        {
            if($rotation%90!=0)
                $this->Error('Incorrect rotation value: '.$rotation);
            $this->CurRotation = $rotation;
            $this->PageInfo[$this->page]['rotation'] = $rotation;
        }
    }

    protected function _endpage()
    {
        $this->state = 1;
    }

    protected function _dounderline($x, $y, $txt)
    {
        $up = $this->CurrentFont['up'];
        $ut = $this->CurrentFont['ut'];
        $w = $this->GetStringWidth($txt)+$this->ws*substr_count($txt,' ');
        return sprintf('%.2F %.2F %.2F %.2F re f',$x*$this->k,($this->h-($y-$up/1000*$this->FontSize))*$this->k,$w*$this->k,-$ut/1000*$this->FontSizePt);
    }

    protected function _out($s)
    {
        if($this->state==2)
            $this->pages[$this->page] .= $s."\n";
        elseif($this->state==1)
            $this->_put($s);
        elseif($this->state==0)
            $this->Error('No page has been added yet');
        elseif($this->state==3)
            $this->Error('The document is closed');
    }

    protected function _put($s)
    {
        $this->buffer .= $s."\n";
    }

    protected function _getoffset()
    {
        return strlen($this->buffer);
    }

    protected function _newobj($n=null)
    {
        if($n===null)
            $n = ++$this->n;
        $this->offsets[$n] = $this->_getoffset();
        $this->_put($n.' 0 obj');
        return $n;
    }

    protected function _putstream($data)
    {
        $this->_put('stream');
        $this->_put($data);
        $this->_put('endstream');
    }

    protected function _putstreamobject($data)
    {
        if($this->compress)
        {
            $entries = '/Filter /FlateDecode ';
            $data = gzcompress($data);
        }
        else
            $entries = '';
        
        $entries .= '/Length '.strlen($data);
        $this->_newobj();
        $this->_put('<<'.$entries.'>>');
        $this->_putstream($data);
        $this->_put('endobj');
    }

    protected function _putpage($n)
    {
        $this->_newobj();
        $this->_put('<</Type /Page');
        $this->_put('/Parent 1 0 R');
        
        if(isset($this->PageInfo[$n]['size']))
            $this->_put(sprintf('/MediaBox [0 0 %.2F %.2F]',$this->PageInfo[$n]['size'][0],$this->PageInfo[$n]['size'][1]));
        
        if(isset($this->PageInfo[$n]['rotation']))
            $this->_put('/Rotate '.$this->PageInfo[$n]['rotation']);
        
        $this->_put('/Resources 2 0 R');
        $this->_put('/Contents '.($this->n+1).' 0 R>>');
        $this->_put('endobj');
        
        $this->_putstreamobject($this->pages[$n]);
    }

    protected function _putpages()
    {
        $nb = $this->page;
        for($n=1;$n<=$nb;$n++)
            $this->_putpage($n);
        
        $this->_newobj(1);
        $this->_put('<</Type /Pages');
        $kids = '/Kids [';
        for($n=1;$n<=$nb;$n++)
            $kids .= (3+2*($n-1)).' 0 R ';
        $this->_put($kids.']');
        $this->_put('/Count '.$nb);
        $this->_put(sprintf('/MediaBox [0 0 %.2F %.2F]',$this->DefPageSize[0]*$this->k,$this->DefPageSize[1]*$this->k));
        $this->_put('>>');
        $this->_put('endobj');
    }

    protected function _putfonts()
    {
        foreach($this->fonts as $k=>$font)
        {
            $this->fonts[$k]['n'] = $this->n+1;
            $type = $font['type'];
            $name = $font['name'];
            
            if($type=='Core')
            {
                $this->_newobj();
                $this->_put('<</Type /Font');
                $this->_put('/BaseFont /'.$name);
                $this->_put('/Subtype /Type1');
                if($name!='Symbol' && $name!='ZapfDingbats')
                    $this->_put('/Encoding /WinAnsiEncoding');
                $this->_put('>>');
                $this->_put('endobj');
            }
        }
    }

    protected function _putresources()
    {
        $this->_putfonts();
        
        $this->_newobj(2);
        $this->_put('<<');
        $this->_put('/ProcSet [/PDF /Text /ImageB /ImageC /ImageI]');
        $this->_put('/Font <<');
        foreach($this->fonts as $font)
            $this->_put('/F'.$font['i'].' '.$font['n'].' 0 R');
        $this->_put('>>');
        $this->_put('>>');
        $this->_put('endobj');
    }

    protected function _putinfo()
    {
        $this->_put('/Producer '.chr(40).'FPDF '.FPDF_VERSION.chr(41));
        if(!empty($this->metadata['Title']))
            $this->_put('/Title '.chr(40).$this->metadata['Title'].chr(41));
        if(!empty($this->metadata['Subject']))
            $this->_put('/Subject '.chr(40).$this->metadata['Subject'].chr(41));
        if(!empty($this->metadata['Author']))
            $this->_put('/Author '.chr(40).$this->metadata['Author'].chr(41));
        if(!empty($this->metadata['Keywords']))
            $this->_put('/Keywords '.chr(40).$this->metadata['Keywords'].chr(41));
        if(!empty($this->metadata['Creator']))
            $this->_put('/Creator '.chr(40).$this->metadata['Creator'].chr(41));
        $this->_put('/CreationDate '.chr(40).'D:'.@date('YmdHis').chr(41));
    }

    protected function _putcatalog()
    {
        $this->_put('/Type /Catalog');
        $this->_put('/Pages 1 0 R');
        
        if($this->ZoomMode=='fullpage')
            $this->_put('/OpenAction [3 0 R /Fit]');
        elseif($this->ZoomMode=='fullwidth')
            $this->_put('/OpenAction [3 0 R /FitH null]');
        elseif($this->ZoomMode=='real')
            $this->_put('/OpenAction [3 0 R /XYZ null null 1]');
        elseif(!is_string($this->ZoomMode))
            $this->_put('/OpenAction [3 0 R /XYZ null null '.sprintf('%.2F',$this->ZoomMode/100).']');
        
        if($this->LayoutMode=='single')
            $this->_put('/PageLayout /SinglePage');
        elseif($this->LayoutMode=='continuous')
            $this->_put('/PageLayout /OneColumn');
        elseif($this->LayoutMode=='two')
            $this->_put('/PageLayout /TwoColumnLeft');
    }

    protected function _putheader()
    {
        $this->_put('%PDF-'.$this->PDFVersion);
    }

    protected function _puttrailer()
    {
        $this->_put('/Size '.($this->n+1));
        $this->_put('/Root '.$this->n.' 0 R');
        $this->_put('/Info '.($this->n-1).' 0 R');
    }

    protected function _enddoc()
    {
        $this->state = 1;
        $this->_putheader();
        $this->_putpages();
        $this->_putresources();
        
        $this->_newobj();
        $this->_put('<<');
        $this->_putinfo();
        $this->_put('>>');
        $this->_put('endobj');
        
        $this->_newobj();
        $this->_put('<<');
        $this->_putcatalog();
        $this->_put('>>');
        $this->_put('endobj');
        
        $offset = $this->_getoffset();
        $this->_put('xref');
        $this->_put('0 '.($this->n+1));
        $this->_put('0000000000 65535 f ');
        for($i=1;$i<=$this->n;$i++)
            $this->_put(sprintf('%010d 00000 n ',$this->offsets[$i]));
        
        $this->_put('trailer');
        $this->_put('<<');
        $this->_puttrailer();
        $this->_put('>>');
        $this->_put('startxref');
        $this->_put($offset);
        $this->_put('%%EOF');
        $this->state = 3;
    }

    protected function _checkoutput()
    {
        if(PHP_SAPI!='cli')
        {
            if(headers_sent($file,$line))
                $this->Error("Some data has already been output, can't send PDF file (output started at $file:$line)");
        }
        if(ob_get_length())
        {
            if(preg_match('/^(\xEF\xBB\xBF)?\s*$/',ob_get_contents()))
                ob_clean();
            else
                $this->Error("Some data has already been output, can't send PDF file");
        }
    }

    protected function _getcorefontwidths($font)
    {
        $widths = array();
        for($i=0;$i<256;$i++)
            $widths[chr($i)] = 500;
        
        if($font=='helvetica' || $font=='arial')
        {
            $widths[chr(32)] = 278;
            $widths['!'] = 278; $widths['"'] = 355; $widths['#'] = 556; $widths['$'] = 556;
            $widths['%'] = 889; $widths['&'] = 667; $widths["'"] = 191; $widths['('] = 333;
            $widths[')'] = 333; $widths['*'] = 389; $widths['+'] = 584; $widths[','] = 278;
            $widths['-'] = 333; $widths['.'] = 278; $widths['/'] = 278;
            $widths['0'] = 556; $widths['1'] = 556; $widths['2'] = 556; $widths['3'] = 556;
            $widths['4'] = 556; $widths['5'] = 556; $widths['6'] = 556; $widths['7'] = 556;
            $widths['8'] = 556; $widths['9'] = 556; $widths[':'] = 278; $widths[';'] = 278;
            $widths['<'] = 584; $widths['='] = 584; $widths['>'] = 584; $widths['?'] = 556;
            $widths['@'] = 1015;
            $widths['A'] = 667; $widths['B'] = 667; $widths['C'] = 722; $widths['D'] = 722;
            $widths['E'] = 667; $widths['F'] = 611; $widths['G'] = 778; $widths['H'] = 722;
            $widths['I'] = 278; $widths['J'] = 500; $widths['K'] = 667; $widths['L'] = 556;
            $widths['M'] = 833; $widths['N'] = 722; $widths['O'] = 778; $widths['P'] = 667;
            $widths['Q'] = 778; $widths['R'] = 722; $widths['S'] = 667; $widths['T'] = 611;
            $widths['U'] = 722; $widths['V'] = 667; $widths['W'] = 944; $widths['X'] = 667;
            $widths['Y'] = 667; $widths['Z'] = 611;
            $widths['['] = 278; $widths['\\'] = 278; $widths[']'] = 278; $widths['^'] = 469;
            $widths['_'] = 556; $widths['`'] = 333;
            $widths['a'] = 556; $widths['b'] = 556; $widths['c'] = 500; $widths['d'] = 556;
            $widths['e'] = 556; $widths['f'] = 278; $widths['g'] = 556; $widths['h'] = 556;
            $widths['i'] = 222; $widths['j'] = 222; $widths['k'] = 500; $widths['l'] = 222;
            $widths['m'] = 833; $widths['n'] = 556; $widths['o'] = 556; $widths['p'] = 556;
            $widths['q'] = 556; $widths['r'] = 333; $widths['s'] = 500; $widths['t'] = 278;
            $widths['u'] = 556; $widths['v'] = 500; $widths['w'] = 722; $widths['x'] = 500;
            $widths['y'] = 500; $widths['z'] = 500;
            $widths['{'] = 334; $widths['|'] = 260; $widths['}'] = 334; $widths['~'] = 584;
        }
        
        return $widths;
    }
}
?>
