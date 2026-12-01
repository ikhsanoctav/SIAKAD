<?php

use App\Http\Controllers\AkademikController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\FinanceDispensationController;
use App\Http\Controllers\LecturerGradingAsdosController;
use App\Http\Controllers\RoleSwitchController;
use App\Http\Controllers\SiakadPortalController;
use App\Http\Controllers\SuperadminController;
use App\Http\Controllers\TuHelpdeskController;
use App\Http\Controllers\Wr3Controller;
use Illuminate\Support\Facades\Route;

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/captcha/refresh', [AuthController::class, 'refreshCaptcha'])->name('captcha.refresh');

// Portal SIAKAD UKRI - Wajib Login (Guest otomatis diarahkan ke /login)
Route::middleware('auth')->group(function () {
    Route::get('/', [SiakadPortalController::class, 'portal'])->name('siakad.portal');
    Route::get('/dashboard', [SiakadPortalController::class, 'dashboard'])->name('siakad.dashboard');
});

// Halaman Dashboard Spesifik Tiap Peran (Multi-Role Dedicated Routes)
Route::middleware(['auth', 'role:superadmin'])->get('/superadmin/dashboard', [SiakadPortalController::class, 'superadminDashboard'])->name('siakad.superadmin');
Route::middleware(['auth', 'role:akademik,superadmin'])->get('/akademik/dashboard', [SiakadPortalController::class, 'akademikDashboard'])->name('siakad.akademik');
Route::middleware(['auth', 'role:admin_siakad,superadmin'])->get('/admin/dashboard', [SiakadPortalController::class, 'adminDashboard'])->name('siakad.admin');
Route::middleware(['auth', 'role:tu,superadmin'])->get('/tu/dashboard', [SiakadPortalController::class, 'tuDashboard'])->name('siakad.tu');
Route::middleware(['auth', 'role:keuangan,superadmin'])->get('/keuangan/dashboard', [SiakadPortalController::class, 'keuanganDashboard'])->name('siakad.keuangan');
Route::middleware(['auth', 'role:admin_wr2,superadmin'])->get('/wr2/dashboard', [SiakadPortalController::class, 'wr2Dashboard'])->name('siakad.wr2');
Route::middleware(['auth', 'role:admin_wr3,superadmin'])->get('/wr3/dashboard', [SiakadPortalController::class, 'wr3Dashboard'])->name('siakad.wr3');
Route::middleware(['auth', 'role:dosen,superadmin'])->get('/dosen/dashboard', [SiakadPortalController::class, 'lecturerDashboard'])->name('siakad.dosen');
Route::middleware(['auth', 'role:asisten_dosen,superadmin'])->get('/asdos/dashboard', [SiakadPortalController::class, 'asdosDashboard'])->name('siakad.asdos');

// Halaman Fitur Per-Menu Tiap Peran (Dedicated Standalone Pages)
Route::middleware(['auth', 'role:superadmin'])->group(function () {
    Route::get('/superadmin/users', [SiakadPortalController::class, 'superadminUsers'])->name('siakad.superadmin.users');
    Route::get('/superadmin/audit-logs', [SiakadPortalController::class, 'superadminAuditLogs'])->name('siakad.superadmin.audit-logs');
});
Route::middleware(['auth', 'role:akademik,superadmin'])->group(function () {
    Route::get('/akademik/periode-nilai', [SiakadPortalController::class, 'akademikPeriodeNilai'])->name('siakad.akademik.periode-nilai');
    Route::get('/akademik/koreksi-presensi', [SiakadPortalController::class, 'akademikKoreksiPresensi'])->name('siakad.akademik.koreksi-presensi');
});
Route::middleware(['auth', 'role:admin_siakad,superadmin'])->get('/admin/helpdesk', [SiakadPortalController::class, 'adminHelpdesk'])->name('siakad.admin.helpdesk');
Route::middleware(['auth', 'role:tu,superadmin'])->group(function () {
    Route::get('/tu/layanan-surat', [SiakadPortalController::class, 'tuLayananSurat'])->name('siakad.tu.layanan-surat');
    Route::get('/tu/nilai', [SiakadPortalController::class, 'tuNilai'])->name('siakad.tu.nilai');
});
Route::middleware(['auth', 'role:keuangan,superadmin'])->group(function () {
    Route::get('/keuangan/tagihan', [SiakadPortalController::class, 'keuanganTagihan'])->name('siakad.keuangan.tagihan');
    Route::get('/keuangan/dispensasi', [SiakadPortalController::class, 'keuanganDispensasi'])->name('siakad.keuangan.dispensasi');
});
Route::middleware(['auth', 'role:admin_wr2,superadmin'])->group(function () {
    Route::get('/wr2/tunggakan', [SiakadPortalController::class, 'wr2Tunggakan'])->name('siakad.wr2.tunggakan');
    Route::get('/wr2/dispensasi', [SiakadPortalController::class, 'wr2Dispensasi'])->name('siakad.wr2.dispensasi');
});
Route::middleware(['auth', 'role:admin_wr3,superadmin'])->get('/wr3/cari-mahasiswa', [SiakadPortalController::class, 'wr3CariMahasiswa'])->name('siakad.wr3.cari-mahasiswa');
Route::middleware(['auth', 'role:dosen,superadmin'])->group(function () {
    Route::get('/dosen/penilaian', [SiakadPortalController::class, 'dosenPenilaian'])->name('siakad.dosen.penilaian');
    Route::get('/dosen/asisten-dosen', [SiakadPortalController::class, 'dosenAsistenDosen'])->name('siakad.dosen.asisten-dosen');
});
Route::middleware(['auth', 'role:asisten_dosen,superadmin'])->get('/asdos/nilai-draft', [SiakadPortalController::class, 'asdosNilaiDraft'])->name('siakad.asdos.nilai-draft');

// Multi-Role Switcher & Impersonation Stop
Route::middleware('auth')->group(function () {
    Route::post('/role/switch', [RoleSwitchController::class, 'switch'])->name('siakad.role.switch');
    Route::post('/biodata', [SiakadPortalController::class, 'updateBiodata'])
        ->middleware('role:tu,admin_siakad,akademik,superadmin')
        ->name('siakad.biodata.update');
    Route::post('/profile/photo', [SiakadPortalController::class, 'updatePhoto'])->name('siakad.profile.photo');
    Route::post('/superadmin/stop-impersonate', [SuperadminController::class, 'stopImpersonate'])->name('siakad.superadmin.stop-impersonate');

    // Superadmin (UPT IT) - Full User CRUD, Override & Impersonation
    Route::middleware('role:superadmin')->prefix('superadmin')->name('siakad.superadmin.')->group(function () {
        Route::post('/users', [SuperadminController::class, 'storeUser'])->name('users.store');
        Route::put('/users/{user}', [SuperadminController::class, 'updateUser'])->name('users.update');
        Route::post('/users/{user}/toggle', [SuperadminController::class, 'toggleUserStatus'])->name('users.toggle');
        Route::delete('/users/{user}', [SuperadminController::class, 'deleteUser'])->name('users.delete');
        Route::post('/users/{userId}/restore', [SuperadminController::class, 'restoreUser'])->name('users.restore');
        Route::post('/override/unlock', [SuperadminController::class, 'overrideUnlock'])->name('override.unlock');
        Route::post('/impersonate/{user}', [SuperadminController::class, 'impersonate'])->name('impersonate');
    });

    // Admin Akademik (BAAK) - Periode, Koreksi Presensi (Audit Logged), Kunci Nilai
    Route::middleware('role:akademik,superadmin')->prefix('akademik')->name('siakad.akademik.')->group(function () {
        Route::post('/periods/{period}/toggle', [AkademikController::class, 'togglePeriod'])->name('periods.toggle');
        Route::post('/attendance/{attendance}/correct', [AkademikController::class, 'correctAttendance'])->name('attendance.correct');
        Route::post('/meetings/{meeting}/attendance', [AkademikController::class, 'upsertMeetingAttendance'])->name('attendance.upsert');
        Route::post('/attendance/{attendance}/move', [AkademikController::class, 'moveAttendance'])->name('attendance.move');
        Route::delete('/attendance/{attendance}', [AkademikController::class, 'deleteAttendance'])->name('attendance.delete');
        Route::post('/classes/{courseClass}/grades/lock', [AkademikController::class, 'lockClassGrades'])->name('grades.lock');
        Route::post('/replacement-classes/{meeting}/decide', [SiakadPortalController::class, 'decideReplacementClass'])->name('replacement.decide');
    });

    // Admin WR II (Dispensasi Tunggakan)
    Route::middleware('role:admin_wr2,superadmin')->prefix('wr2')->name('siakad.wr2.')->group(function () {
        Route::post('/dispensations/{dispensation}/decide', [FinanceDispensationController::class, 'decideByWr2'])->name('dispensations.decide');
    });

    // Keuangan (Validasi Dispensasi & Verifikasi Pembayaran dengan Kuitansi Otomatis)
    Route::middleware('role:keuangan,superadmin')->prefix('keuangan')->name('siakad.keuangan.')->group(function () {
        Route::post('/dispensations/{dispensation}/validate', [FinanceDispensationController::class, 'validateByKeuangan'])->name('dispensations.validate');
        Route::post('/bills/{bill}/verify-payment', [FinanceDispensationController::class, 'verifyBillPayment'])->name('bills.verify-payment');
    });

    // Admin WR III (Statistik Kemahasiswaan & Pencarian NPM Audit Logged)
    Route::middleware('role:admin_wr3,superadmin')->prefix('wr3')->name('siakad.wr3.')->group(function () {
        Route::get('/students/search', [Wr3Controller::class, 'searchStudentByNpm'])->name('students.search');
    });

    // Tata Usaha (Penerbitan Surat Nomor Otomatis + QR, Ekspor & Pembaruan Nilai Sesuai Lingkup)
    Route::middleware('role:tu,superadmin')->prefix('tu')->name('siakad.tu.')->group(function () {
        Route::post('/letters/{letter}/issue', [TuHelpdeskController::class, 'issueLetter'])->name('letters.issue');
        Route::post('/grades/{grade}/update', [TuHelpdeskController::class, 'updateGrade'])->name('grades.update');
        Route::get('/grades/export', [TuHelpdeskController::class, 'exportGradesCsv'])->name('grades.export');
    });

    // Dosen & Asisten Dosen (Penugasan Asdos & Input Nilai Draft / Final)
    Route::middleware('role:dosen,superadmin')->prefix('dosen')->name('siakad.dosen.')->group(function () {
        Route::post('/asdos/assign', [LecturerGradingAsdosController::class, 'assignAsdos'])->name('asdos.assign');
        Route::post('/asdos/{assignment}/revoke', [LecturerGradingAsdosController::class, 'revokeAsdos'])->name('asdos.revoke');
    });
    Route::middleware('role:dosen,asisten_dosen,superadmin')->post('/classes/{courseClass}/grades/save', [LecturerGradingAsdosController::class, 'saveClassGrades'])->name('siakad.grades.save');

    // Layanan Mandiri Mahasiswa (Pengajuan Dispensasi WR II & Surat TU)
    Route::post('/mahasiswa/dispensations', [FinanceDispensationController::class, 'submitDispensation'])->name('siakad.mahasiswa.dispensations.store');
    Route::post('/mahasiswa/letters', [TuHelpdeskController::class, 'submitLetterRequest'])->name('siakad.mahasiswa.letters.store');

    // Helpdesk Tiket (Semua user buat tiket; Admin SIAKAD / Superadmin tindak lanjut)
    Route::post('/helpdesk/tickets', [TuHelpdeskController::class, 'storeTicket'])->name('siakad.helpdesk.store');
    Route::middleware('role:admin_siakad,superadmin')->post('/helpdesk/tickets/{ticket}/update', [TuHelpdeskController::class, 'updateTicket'])->name('siakad.helpdesk.update');
});

Route::middleware('auth')->group(function () {
    Route::get('/biodata', [SiakadPortalController::class, 'biodata'])->name('siakad.biodata');
    Route::get('/dhs', [SiakadPortalController::class, 'dhs'])->name('siakad.dhs');
    Route::get('/history-pembayaran', [SiakadPortalController::class, 'historyPembayaran'])->name('siakad.history-pembayaran');
    Route::get('/jadwal', [SiakadPortalController::class, 'jadwal'])->name('siakad.jadwal');
    Route::post('/jadwal/{courseClass}/update', [SiakadPortalController::class, 'updateSchedule'])
        ->middleware('role:akademik,admin_siakad,superadmin')
        ->name('siakad.jadwal.update');
    Route::get('/kalender-akademik', [SiakadPortalController::class, 'kalenderAkademik'])->name('siakad.kalender-akademik');
    Route::get('/kartu-ujian', [SiakadPortalController::class, 'kartuUjian'])->name('siakad.kartu-ujian');
    Route::get('/kehadiran', [SiakadPortalController::class, 'kehadiran'])->name('siakad.kehadiran');
    Route::get('/khs', [SiakadPortalController::class, 'khs'])->name('siakad.khs');
    Route::get('/krs', [SiakadPortalController::class, 'krs'])->name('siakad.krs');
    Route::get('/pengajuan-cuti', [SiakadPortalController::class, 'pengajuanCuti'])->name('siakad.pengajuan-cuti');
    Route::get('/perjanjian-pembayaran', [SiakadPortalController::class, 'perjanjianPembayaran'])->name('siakad.perjanjian-pembayaran');
    Route::get('/perwalian', [SiakadPortalController::class, 'perwalian'])->name('siakad.perwalian');
    Route::get('/api-gateway', [SiakadPortalController::class, 'apiGateway'])->name('siakad.api-gateway');

    Route::post('/study-plans/{studyPlan}/toggle-approval', [SiakadPortalController::class, 'toggleApproval'])->name('siakad.study-plans.toggle');
    Route::post('/perwalian/submit', [SiakadPortalController::class, 'submitPerwalian'])->name('siakad.perwalian.submit');

    // Presensi Kelas & Perkuliahan (Mode Barcode QR & Manual Dropdown)
    Route::post('/classes/meetings/{meeting}/open-qr', [SiakadPortalController::class, 'openQrSession'])->name('siakad.attendance.open-qr');
    Route::post('/classes/meetings/{meeting}/close-qr', [SiakadPortalController::class, 'closeQrSession'])->name('siakad.attendance.close-qr');
    Route::post('/classes/meetings/{meeting}/save-manual', [SiakadPortalController::class, 'saveManualAttendance'])->name('siakad.attendance.save-manual');
    Route::post('/classes/{courseClass}/replacement-request', [SiakadPortalController::class, 'requestReplacementClass'])->name('siakad.attendance.replacement.request');
    Route::post('/attendance/submit-token', [SiakadPortalController::class, 'submitAttendanceToken'])->name('siakad.attendance.submit-token');
});
