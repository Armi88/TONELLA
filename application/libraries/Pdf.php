<?php
defined('BASEPATH') OR exit('No direct script access allowed');

use Dompdf\Dompdf;
use Dompdf\Options;

class Pdf
{
    protected $dompdf;

    public function __construct()
    {
        // Load dompdf
        require_once FCPATH . 'vendor/autoload.php';
        
        // Configure dompdf
        $options = new Options();
        $options->set('isRemoteEnabled', true);
        $options->set('isHtml5ParserEnabled', true);
        $options->set('defaultFont', 'Arial');
        
        $this->dompdf = new Dompdf($options);
    }

    public function loadHtml($html, $encoding = 'UTF-8')
    {
        $this->dompdf->loadHtml($html, $encoding);
    }

    public function setPaper($size, $orientation = 'portrait')
    {
        $this->dompdf->setPaper($size, $orientation);
    }

    public function render()
    {
        $this->dompdf->render();
    }

    public function stream($filename, $options = array())
    {
        $this->dompdf->stream($filename, $options);
    }

    public function output($options = null)
    {
        return $this->dompdf->output($options);
    }

    public function getDompdf()
    {
        return $this->dompdf;
    }
}