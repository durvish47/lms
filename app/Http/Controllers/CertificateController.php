<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class CertificateController extends Controller
{
    public function index(Request $request)
    {
        abort_unless(
            auth()->user()->isLearner(),
            403
        );

        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $search = trim((string) $request->query('search', ''));

        $certificates = Certificate::with([
            'topic',
            'user'
        ])
        ->where(
            'user_id',
            auth()->id()
        )
        ->when($search !== '', function ($query) use ($search) {
            $query->where(function ($nested) use ($search) {
                $nested->where('certificate_number', 'like', "%{$search}%")
                    ->orWhereHas('topic', fn ($topicQuery) => $topicQuery->where('title', 'like', "%{$search}%"));
            });
        })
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
