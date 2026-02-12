<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class PatientController extends Controller
{
    /**
     * Liste des patients (médecin)
     */
    public function index()
    {
        $patients = Patient::with('consultations')->get();

        return response()->json([
            'patients' => $patients
        ]);
    }

    /**
     * 🔐 Création d’un patient + compte utilisateur
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name'  => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|min:6',
            'birth_date' => 'nullable|date',
            'gender'     => 'nullable|string|max:20',
            'contact'    => 'nullable|string|max:50',
        ]);

        /* -------------------------
           1️⃣ Création du compte USER
        -------------------------- */
        $user = User::create([
            'name'     => $validated['first_name'].' '.$validated['last_name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'patient',
        ]);

        /* -------------------------
           2️⃣ Création du PATIENT
        -------------------------- */
        $patient = Patient::create([
            'first_name' => $validated['first_name'],
            'last_name'  => $validated['last_name'],
            'birth_date' => $validated['birth_date'] ?? null,
            'gender'     => $validated['gender'] ?? null,
            'contact'    => $validated['contact'] ?? null,
            'qr_code'    => Str::uuid(),
            'user_id'    => $user->id,
        ]);

        /* -------------------------
           3️⃣ QR Code
        -------------------------- */
        $qrImage = base64_encode(
            QrCode::format('png')->size(200)->generate($patient->qr_code)
        );

        return response()->json([
            'message' => 'Patient et compte créés avec succès ✅',
            'patient' => $patient,
            'login' => [
                'email' => $validated['email'],
                'password' => '******',
            ],
            'qr_code_image' => $qrImage
        ], 201);
    }

    /**
     * 👤 Patient connecté → voir son dossier
     */
    public function me(Request $request)
    {
        $patient = Patient::where('user_id', $request->user()->id)
            ->with('consultations')
            ->firstOrFail();

        return response()->json([
            'patient' => $patient
        ]);
    }

    /**
     * 🔎 Scan QR Code
     */
    public function scanQr($token)
    {
        $patient = Patient::where('qr_code', $token)
            ->with('consultations')
            ->first();

        if (!$patient) {
            return response()->json(['message' => 'Patient non trouvé ❌'], 404);
        }

        $qrImage = base64_encode(
            QrCode::format('png')->size(200)->generate($patient->qr_code)
        );

        return response()->json([
            'patient' => $patient,
            'consultations' => $patient->consultations,
            'qr_code_image' => $qrImage
        ]);
    }
}
