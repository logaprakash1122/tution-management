<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Report extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->library('pdf'); // Load custom TCPDF library
    }

    public function generate() {
        // Simulate dynamic data (in real case, use model)
        $data['title'] = 'Monthly Report';
        $data['items'] = [
            ['name' => 'Product A', 'amount' => 150],
            ['name' => 'Product B', 'amount' => 200],
            ['name' => 'Product C', 'amount' => 320],
        ];

        // Load HTML view as string
        $html = $this->load->view('pdf_template', $data, true);

        // PDF settings
        $this->pdf->SetCreator(PDF_CREATOR);
        $this->pdf->SetAuthor('CodeIgniter');
        $this->pdf->SetTitle('Dynamic Report');
        $this->pdf->AddPage();

        // Write the HTML content
        $this->pdf->writeHTML($html, true, false, true, false, '');

        // Output PDF (I = inline, D = download)
        $this->pdf->Output('report.pdf', 'I');
    }
}
