<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PatientController extends Controller
{
    public function index()
{
    $patients = Patient::with('consultations')->get();

    return response()->json([
        'patients' => $patients
    ]);
}
    /**
     * Créer un patient + QR code
     */
    public function store(Request $request)
    {
        // Validation
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'birth_date' => 'nullable|date',
            'gender'     => 'nullable|string|max:20',
            'contact'    => 'nullable|string|max:50',
        ]);

        // Génération du token QR
        $validated['qr_code'] = Str::uuid();

        // Création du patient
        $patient = Patient::create($validated);

        // Génération du QR code image (base64)
        $qrImage = base64_encode(QrCode::format('png')->size(200)->generate($patient->qr_code));

        return response()->json([
            'message' => 'Patient créé avec succès ✅',
            'patient' => $patient,
            'qr_code_image' => $qrImage
        ], 201);
    }

    /**
     * Afficher un patient + consultations
     */
    public function show($id)
    {
        $patient = Patient::with('consultations')->findOrFail($id);

        return response()->json([
            'patient' => $patient,
            'consultations' => $patient->consultations
        ]);
    }

    /**
     * Scanner le QR code et retourner le dossier
     */
    public function scanQr($token)
    {
        $patient = Patient::where('qr_code', $token)
            ->with('consultations')
            ->first();

        if (!$patient) {
            return response()->json([
                'message' => 'Patient non trouvé ❌'
            ], 404);
        }

        // Génération du QR code image pour le scanner
        $qrImage = base64_encode(QrCode::format('png')->size(200)->generate($patient->qr_code));

        return response()->json([
            'patient' => $patient,
            'consultations' => $patient->consultations,
            'qr_code_image' => $qrImage
        ]);
    }
}
