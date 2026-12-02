<?php

namespace App\Http\Controllers;

use App\Models\Intern;
use App\Support\QrCode;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InternCertificateController extends Controller
{
    /**
     * Show the intern's certificate: the file the admin uploaded, or else the one generated from the template.
     *
     * The generated certificate is an A4 landscape page that the visitor prints or saves as a PDF from the browser.
     */
    public function __invoke(Intern $intern): View|StreamedResponse
    {
        if ($intern->hasUploadedCertificate()) {
            return Storage::disk('public')->download($intern->certificate_path, $intern->certificateDownloadName());
        }

        abort_unless($intern->hasCertificate(), 404);

        return view('interns.certificate', [
            'intern' => $intern,
            'qrCode' => QrCode::svgDataUri($intern->verificationUrl()),
        ]);
    }
}
