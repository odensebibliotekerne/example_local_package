<?php

namespace Drupal\example_local_package\Controller;

use Dompdf\Dompdf;
use Drupal\Core\Controller\ControllerBase;
use Symfony\Component\HttpFoundation\Response;

class PdfController extends ControllerBase {



  public function generatePdf(): Response {

    require_once DRUPAL_ROOT . '/modules/local/example_local_package/lib/dompdf/autoload.inc.php';

    $html = '<h1>PDF package example.</h1>';
    $html .= '<p>This PDF was generated using the Dompdf package included in a local module.</p>';

    $dompdf = new Dompdf();
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render();

    return new Response(
      $dompdf->output(),
      200,
      [
        'Content-Type' => 'application/pdf',
        'Content-Disposition' => 'inline; filename="example_local_package.pdf"',
      ]
    );
  }

}
