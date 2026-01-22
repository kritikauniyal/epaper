<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once APPPATH . 'third_party/dompdf/autoload.inc.php';

use Dompdf\Dompdf;
use Dompdf\Options;

class Pdf {

    public function create()
    {
        $options = new Options();
        $options->set('isRemoteEnabled', true); // images allow
        $options->set('isHtml5ParserEnabled', true);

        return new Dompdf($options);
    }
}
