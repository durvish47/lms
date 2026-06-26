<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificateController extends Controller
{
    public function index()
    {
        abort_unless(
            auth()->user()->isLearner(),
            403
        );

        $certificates = Certificate::with([
            'topic',
            'user'
        ])
        ->where(
            'user_id',
            auth()->id()
        )
        ->latest()
        ->paginate(12)
        ->withQueryString();

        return view(
            'certificates.index',
            compact('certificates')
        );
    }

    public function show(
        Certificate $certificate
    ) {

        abort_unless(
            $certificate->user_id === auth()->id(),
            403
        );

        $certificate->load(
            'topic'
        );

        return view(
            'certificates.show',
            compact('certificate')
        );
    }

    public function verify(
    string $certificateNumber
)
{
    $certificate =
        Certificate::with([
            'topic'
        ])
        ->where(
            'certificate_number',
            $certificateNumber
        )
        ->first();

    return view(
        'certificates.verify',
        compact('certificate')
    );
}

    public function download(
    Certificate $certificate
)
{
    abort_unless(
        $certificate->user_id == auth()->id(),
        403
    );

    $certificate->load(
        'user',
        'topic'
    );

    $pdf = Pdf::loadView(
        'certificates.pdf',
        compact('certificate')
    );

    return $pdf->download(
        $certificate->topic->title .
        '-certificate.pdf'
    );
}
}
