<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Consultation;
use App\Models\Patient;
use Illuminate\Http\Request;

class ConsultationController extends Controller
{
    /**
     * Créer une consultation
     * POST /api/consultations
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id'        => 'required|exists:patients,id',
            'user_id'           => 'nullable|integer',
            'date_consultation' => 'required|date',
            'symptoms'          => 'nullable|string',
            'diagnosis'         => 'nullable|string',
            'prescription'      => 'nullable|string',
        ]);

        try {
            $consultation = Consultation::create($validated);

            return response()->json([
                'message' => 'Consultation créée avec succès ✅',
                'consultation' => $consultation
            ], 201);

        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erreur lors de la création de la consultation ❌',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Liste des consultations d’un patient
     * GET /api/patients/{patientId}/consultations
     */
    public function indexByPatient($patientId)
    {
        $patient = Patient::with('consultations')->findOrFail($patientId);

        return response()->json([
            'patient' => $patient,
            'consultations' => $patient->consultations
        ]);
    }

    /**
     * Afficher une consultation spécifique
     * GET /api/consultations/{id}
     */
    public function show($id)
    {
        $consultation = Consultation::with('patient')->findOrFail($id);

        return response()->json($consultation);
    }

    /**
     * Mettre à jour une consultation
     * PUT /api/consultations/{id}
     */
    public function update(Request $request, $id)
    {
        $consultation = Consultation::findOrFail($id);

        $validated = $request->validate([
            'date_consultation' => 'sometimes|date',
            'symptoms'          => 'nullable|string',
            'diagnosis'         => 'nullable|string',
            'prescription'      => 'nullable|string',
        ]);

        $consultation->update($validated);

        return response()->json([
            'message' => 'Consultation mise à jour avec succès ✅',
            'consultation' => $consultation
        ]);
    }

    /**
     * Supprimer une consultation
     * DELETE /api/consultations/{id}
     */
    public function destroy($id)
    {
        $consultation = Consultation::findOrFail($id);
        $consultation->delete();

        return response()->json([
            'message' => 'Consultation supprimée avec succès 🗑️'
        ]);
    }
}
