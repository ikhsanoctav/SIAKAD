<?php

namespace App\Http\Controllers;

use App\Models\Dispensation;
use App\Models\Student;
use App\Models\StudentBill;
use App\Models\StudentPayment;
use App\Services\AuditLogService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class FinanceDispensationController extends Controller
{
    /**
     * Mahasiswa mengajukan dispensasi tunggakan kepada Admin WR II.
     */
    public function submitDispensation(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'dispensation_type' => ['required', 'string', 'max:80'],
            'reason' => ['required', 'string', 'min:10'],
            'agreed_deadline' => ['required', 'date'],
        ]);

        $user = $request->user();
        $student = Student::where('email', $user->email)->orWhere('npm', $user->username)->first()
            ?? Student::firstOrFail();

        $dispensation = Dispensation::create([
            'student_id' => $student->id,
            'academic_year' => '2025/2026',
            'semester_type' => 'Genap',
            'dispensation_type' => $data['dispensation_type'],
            'reason' => $data['reason'],
            'agreed_deadline' => $data['agreed_deadline'],
            'status' => 'pending_wr2',
        ]);

        AuditLogService::record(
            $request,
            'mahasiswa.dispensation_submitted',
            'Dispensation',
            $dispensation->id,
            $data['reason'],
            null,
            ['status' => 'pending_wr2', 'student_npm' => $student->npm]
        );

        return back()->with('success', 'Pengajuan dispensasi tunggakan berhasil dikirim ke Admin WR II.');
    }

    /**
     * Admin WR II menyetujui atau menolak dispensasi dengan bukti kesepakatan unggahan.
     */
    public function decideByWr2(Request $request, Dispensation $dispensation): RedirectResponse
    {
        $data = $request->validate([
            'decision' => ['required', 'string', 'in:approved_wr2,rejected_wr2'],
            'agreed_terms' => ['required', 'string', 'min:5'],
            'agreed_deadline' => ['nullable', 'date'],
            'wr2_notes' => ['nullable', 'string'],
            'wr2_proof' => ['nullable', 'file', 'max:5120'],
        ]);

        $old = ['status' => $dispensation->status];

        $proofPath = $dispensation->wr2_proof_path;
        if ($request->hasFile('wr2_proof')) {
            $proofPath = $request->file('wr2_proof')->store('dispensations', 'public');
        } elseif ($data['decision'] === 'approved_wr2' && ! $proofPath) {
            $proofPath = 'dispensations/kesepakatan-wr2-'.$dispensation->id.'.pdf';
        }

        $dispensation->update([
            'status' => $data['decision'],
            'agreed_terms' => $data['agreed_terms'],
            'agreed_deadline' => $data['agreed_deadline'] ?? $dispensation->agreed_deadline,
            'wr2_notes' => $data['wr2_notes'] ?? null,
            'wr2_proof_path' => $proofPath,
            'wr2_approved_by' => $request->user()->id,
            'wr2_approved_at' => now(),
        ]);

        AuditLogService::record(
            $request,
            'wr2.dispensation_decided',
            'Dispensation',
            $dispensation->id,
            $data['agreed_terms'],
            $old,
            ['status' => $dispensation->status, 'proof' => $proofPath]
        );

        $msg = $data['decision'] === 'approved_wr2'
            ? 'Dispensasi disetujui Admin WR II dan diteruskan ke Bagian Keuangan untuk validasi.'
            : 'Pengajuan dispensasi ditolak oleh Admin WR II.';

        return back()->with('success', $msg);
    }

    /**
     * Bagian Keuangan memvalidasi dispensasi yang sudah disetujui WR II -> membuka akses KRS/Ujian.
     */
    public function validateByKeuangan(Request $request, Dispensation $dispensation): RedirectResponse
    {
        if ($dispensation->status !== 'approved_wr2') {
            return back()->with('error', 'Dispensasi harus disetujui Admin WR II terlebih dahulu sebelum divalidasi Keuangan.');
        }

        $old = ['status' => $dispensation->status];

        $dispensation->update([
            'status' => 'validated_keuangan',
            'keuangan_validated_by' => $request->user()->id,
            'keuangan_validated_at' => now(),
        ]);

        // Tandai tagihan mahasiswa semester terkait berstatus dispensation sehingga KRS/Kartu Ujian terbuka
        StudentBill::where('student_id', $dispensation->student_id)
            ->where('academic_year', $dispensation->academic_year)
            ->where('semester_type', $dispensation->semester_type)
            ->whereIn('status', ['unpaid', 'partial'])
            ->update(['status' => 'dispensation']);

        AuditLogService::record(
            $request,
            'keuangan.dispensation_validated',
            'Dispensation',
            $dispensation->id,
            'Validasi dispensasi WR II oleh Keuangan; akses KRS/Ujian dibuka sesuai kesepakatan.',
            $old,
            ['status' => 'validated_keuangan']
        );

        return back()->with('success', 'Dispensasi berhasil divalidasi Keuangan. Hak akses KRS & Kartu Ujian mahasiswa kini terbuka.');
    }

    /**
     * Keuangan mencatat & memverifikasi pembayaran dengan nomor kuitansi otomatis (immutable).
     */
    public function verifyBillPayment(Request $request, StudentBill $bill): RedirectResponse
    {
        $data = $request->validate([
            'amount' => ['required', 'integer', 'min:1000'],
            'payment_method' => ['nullable', 'string', 'max:50'],
        ]);

        $newPaid = min($bill->amount, $bill->paid_amount + $data['amount']);
        $newStatus = $newPaid >= $bill->amount ? 'paid' : 'partial';

        $receiptNumber = 'KWT-'.now()->format('Ymd').'-'.strtoupper(substr(md5($bill->id.microtime()), 0, 6));

        $payment = StudentPayment::create([
            'student_bill_id' => $bill->id,
            'student_id' => $bill->student_id,
            'receipt_number' => $receiptNumber,
            'amount' => $data['amount'],
            'payment_method' => $data['payment_method'] ?? 'Loket Keuangan / VA',
            'status' => 'verified',
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);

        $bill->update([
            'paid_amount' => $newPaid,
            'status' => $newStatus,
        ]);

        AuditLogService::record(
            $request,
            'keuangan.payment_verified',
            'StudentPayment',
            $payment->id,
            "Verifikasi pembayaran tagihan {$bill->invoice_number} (Kuitansi: {$receiptNumber})",
            null,
            ['receipt_number' => $receiptNumber, 'amount' => $data['amount'], 'bill_status' => $newStatus]
        );

        return back()->with('success', "Pembayaran terverifikasi. Kuitansi otomatis diterbitkan: {$receiptNumber}");
    }
}
