<?php

namespace App\Http\Controllers;

use App\Models\StudentPayments;
use App\Models\PaymentPhases;
use App\Models\PaymentTypes;
use App\Models\StudentStatus;
use App\Models\PaymentGroups;
use App\Models\KomponenBiaya;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;

class StudentPaymentsController extends Controller
{
    /**
     * Get dropdown data for form
     */
    public function getFormData(): JsonResponse
    {
        return response()->json([
            'payment_groups' => PaymentGroups::select('id', 'name')
                ->orderBy('name')
                ->get(),
            'jurusan' => KomponenBiaya::select('id_jurusan')
                ->with('programStudi:kode_programstudi,programstudi')
                ->distinct()
                ->orderBy('id_jurusan')
                ->get()
                ->map(function ($item) {
                    return [
                        'id_jurusan' => $item->id_jurusan,
                        'nama_programstudi' => $item->programStudi->programstudi ?? '-',
                    ];
                }),
            'payment_types' => PaymentTypes::select('id', 'name')
                ->orderBy('name')
                ->get(),
            'student_statuses' => StudentStatus::select('id', 'name')
                ->orderBy('name')
                ->get(),
        ]);
    }

    /**
     * Get semester codes based on payment group and jurusan
     */
    public function getSemesterCodes(Request $request): JsonResponse
    {
        $paymentGroupId = $request->input('payment_group_id');
        $jurusan = $request->input('jurusan');

        if (!$paymentGroupId || !$jurusan) {
            return response()->json(['semester_codes' => []]);
        }

        $semesterCodes = PaymentPhases::select('semester_code')
            ->distinct()
            ->whereHas('studyProgramPayment', function ($q) use ($paymentGroupId, $jurusan) {
                $q->where('payment_group_id', $paymentGroupId)
                    ->whereHas('komponenBiaya', function ($q2) use ($jurusan) {
                        $q2->where('id_jurusan', $jurusan);
                    });
            })
            ->orderBy('semester_code', 'desc')
            ->pluck('semester_code');

        return response()->json(['semester_codes' => $semesterCodes]);
    }

    /**
     * Get phases based on payment group, jurusan, and semester
     */
    public function getPhases(Request $request): JsonResponse
    {
        $paymentGroupId = $request->input('payment_group_id');
        $jurusan = $request->input('jurusan');
        $semesterCode = $request->input('semester_code');

        if (!$paymentGroupId || !$jurusan || !$semesterCode) {
            return response()->json(['phases' => []]);
        }

        $phases = PaymentPhases::select('id', 'phase', 'start_datetime_payment', 'end_datetime_payment')
            ->where('semester_code', $semesterCode)
            ->whereHas('studyProgramPayment', function ($q) use ($paymentGroupId, $jurusan) {
                $q->where('payment_group_id', $paymentGroupId)
                    ->whereHas('komponenBiaya', function ($q2) use ($jurusan) {
                        $q2->where('id_jurusan', $jurusan);
                    });
            })
            ->orderBy('phase')
            ->get();

        return response()->json(['phases' => $phases]);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->input('per_page', 50);
        $search = $request->input('search');

        $query = StudentPayments::with([
            'paymentPhase:id,phase,semester_code,start_datetime_payment,end_datetime_payment,study_program_payment_id',
            'paymentPhase.studyProgramPayment:id,payment_group_id,komponen_biaya_id',
            'paymentPhase.studyProgramPayment.paymentGroup:id,name',
            'paymentPhase.studyProgramPayment.komponenBiaya:id,id_jurusan',
            'paymentPhase.studyProgramPayment.komponenBiaya.programStudi:kode_programstudi,programstudi',
            'paymentType:id,name',
            'studentStatus:id,name',
        ]);

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('id', 'like', "%{$search}%")
                    ->orWhere('custcode_metadata', 'like', "%{$search}%")
                    ->orWhere('nama', 'like', "%{$search}%")
                    ->orWhere('amount', 'like', "%{$search}%")
                    ->orWhere('generated', 'like', "%{$search}%")
                    ->orWhereHas('paymentPhase', function ($q) use ($search) {
                        $q->where('phase', 'like', "%{$search}%");
                    })
                    ->orWhereHas('paymentType', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })
                    ->orWhereHas('studentStatus', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $payments = $query->latest()->paginate($perPage);

        return response()->json($payments);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'payment_phase_id' => 'required|exists:payment_phases,id',
            'payment_type_id' => 'required|exists:payment_types,id',
            'student_status_id' => 'required|exists:student_statuses,id',
            'custcode_metadata' => 'required|string|max:255',
            'nama' => 'required|string|max:255',
            'amount' => 'required|numeric|min:0',
            'generated' => 'required|in:0,1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $payment = StudentPayments::create($request->only([
            'payment_phase_id',
            'payment_type_id',
            'student_status_id',
            'custcode_metadata',
            'nama',
            'amount',
            'generated',
        ]));

        return response()->json([
            'message' => 'Payment created successfully',
            'data' => $payment->load(['paymentPhase', 'paymentType', 'studentStatus']),
        ], 201);
    }

    /**
     * Display the specified resource.
     */
    public function show($id): JsonResponse
    {
        $payment = StudentPayments::with(['paymentPhase', 'paymentType', 'studentStatus'])
            ->findOrFail($id);

        return response()->json([
            'data' => $payment,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id): JsonResponse
    {
        $payment = StudentPayments::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'payment_phase_id' => 'sometimes|required|exists:payment_phases,id',
            'payment_type_id' => 'sometimes|required|exists:payment_types,id',
            'student_status_id' => 'sometimes|required|exists:student_statuses,id',
            'custcode_metadata' => 'sometimes|required|string|max:255',
            'nama' => 'sometimes|required|string|max:255',
            'amount' => 'sometimes|required|numeric|min:0',
            'generated' => 'sometimes|required|in:0,1',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validation error',
                'errors' => $validator->errors(),
            ], 422);
        }

        $payment->update($request->only([
            'payment_phase_id',
            'payment_type_id',
            'student_status_id',
            'custcode_metadata',
            'nama',
            'amount',
            'generated',
        ]));

        return response()->json([
            'message' => 'Payment updated successfully',
            'data' => $payment->load(['paymentPhase', 'paymentType', 'studentStatus']),
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id): JsonResponse
    {
        $payment = StudentPayments::findOrFail($id);
        $payment->delete();

        return response()->json([
            'message' => 'Payment deleted successfully',
        ], 200);
    }
}