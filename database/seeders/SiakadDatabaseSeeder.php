<?php

namespace Database\Seeders;

use App\Models\AcademicPeriod;
use App\Models\Announcement;
use App\Models\AssistantAssignment;
use App\Models\AuditLog;
use App\Models\ClassAttendance;
use App\Models\ClassMeeting;
use App\Models\Course;
use App\Models\CourseClass;
use App\Models\Department;
use App\Models\Dispensation;
use App\Models\Faculty;
use App\Models\FeeComponent;
use App\Models\HelpdeskTicket;
use App\Models\Lecturer;
use App\Models\LetterRequest;
use App\Models\Student;
use App\Models\StudentBill;
use App\Models\StudentGrade;
use App\Models\StudentPayment;
use App\Models\StudyPlan;
use App\Models\StudyPlanItem;
use App\Models\User;
use App\Models\UserRole;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SiakadDatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Fakultas & Program Studi
        $fast = Faculty::firstOrCreate(
            ['code' => 'FAST'],
            ['name' => 'Fakultas Sains dan Terapan']
        );

        $feb = Faculty::firstOrCreate(
            ['code' => 'FEB'],
            ['name' => 'Fakultas Ekonomi dan Bisnis']
        );

        $prodiIF = Department::firstOrCreate(
            ['code' => 'IF'],
            ['faculty_id' => $fast->id, 'name' => 'Teknik Informatika', 'degree' => 'S1']
        );

        $prodiSI = Department::firstOrCreate(
            ['code' => 'SI'],
            ['faculty_id' => $fast->id, 'name' => 'Sistem Informasi', 'degree' => 'S1']
        );

        // 2. Dosen (Pengampu & Dosen Wali)
        $dosenFauzi = Lecturer::updateOrCreate(
            ['email' => 'dosen@ukri.ac.id'],
            [
                'nip' => '198503122010121002',
                'nidn' => '0412038501',
                'name' => 'Dr. Ir. H. Ahmad Fauzi, M.T.',
                'academic_title' => 'Dr. Ir. H. Ahmad Fauzi, M.T.',
                'faculty' => 'Fakultas Sains dan Terapan',
                'department' => 'Teknik Informatika',
                'is_advisor' => true,
                'phone' => '+62 812-2001-3001',
            ]
        );

        $dosenSiti = Lecturer::updateOrCreate(
            ['email' => 'dosen.siti@ukri.ac.id'],
            [
                'nip' => '198807152014042001',
                'nidn' => '0415078802',
                'name' => 'Dr. Siti Nurhaliza, S.Kom., M.Cs.',
                'academic_title' => 'Dr. Siti Nurhaliza, S.Kom., M.Cs.',
                'faculty' => 'Fakultas Sains dan Terapan',
                'department' => 'Teknik Informatika',
                'is_advisor' => true,
                'phone' => '+62 813-2002-4002',
            ]
        );

        $dosenBudi = Lecturer::updateOrCreate(
            ['email' => 'dosen.budi@ukri.ac.id'],
            [
                'nip' => '198611202012101003',
                'nidn' => '0420118603',
                'name' => 'Budi Hartono, S.T., M.Kom.',
                'academic_title' => 'Budi Hartono, S.T., M.Kom.',
                'faculty' => 'Fakultas Sains dan Terapan',
                'department' => 'Teknik Informatika',
                'is_advisor' => true,
                'phone' => '+62 815-2003-5003',
            ]
        );

        $dosenRatna = Lecturer::updateOrCreate(
            ['email' => 'ratna.k@ukri.ac.id'],
            [
                'nip' => '199002102016012002',
                'nidn' => '0410029002',
                'name' => 'Ratna Kusumawati, S.T., M.Kom.',
                'academic_title' => 'Ratna Kusumawati, S.T., M.Kom.',
                'faculty' => 'Fakultas Sains dan Terapan',
                'department' => 'Sistem Informasi',
                'is_advisor' => true,
                'phone' => '+62 817-2004-6004',
            ]
        );

        $dosenPopon = Lecturer::updateOrCreate(
            ['email' => 'popon.dauni@ukri.ac.id'],
            [
                'nip' => '198704152015041005',
                'nidn' => '0415048701',
                'name' => 'Popon Dauni, S.T., M.Kom.',
                'academic_title' => 'Popon Dauni, S.T., M.Kom.',
                'faculty' => 'Fakultas Ilmu Komputer dan Sistem Informasi',
                'department' => 'Sistem Informasi',
                'is_advisor' => true,
                'phone' => '+62 813-2005-5005',
            ]
        );

        // 3. Mahasiswa
        $studentsData = [
            ['npm' => '20241320009', 'name' => 'MOCHAMAD FAUZAN ALFIKRI SUTISNA PUTRA', 'email' => 'fauzan@mhs.ukri.ac.id', 'department' => 'Sistem Informasi', 'advisor_id' => $dosenPopon->id],
            ['npm' => '2210631170000', 'name' => 'Mahasiswa Utama UKRI', 'email' => 'mahasiswa@ukri.ac.id', 'department' => 'Teknik Informatika', 'advisor_id' => $dosenFauzi->id],
            ['npm' => '2210631170001', 'name' => 'Aditya Pratama', 'email' => 'aditya.p@mhs.ukri.ac.id', 'department' => 'Teknik Informatika', 'advisor_id' => $dosenFauzi->id],
            ['npm' => '2210631170002', 'name' => 'Bintang Nurhaliza', 'email' => 'bintang.n@mhs.ukri.ac.id', 'department' => 'Teknik Informatika', 'advisor_id' => $dosenFauzi->id],
            ['npm' => '2210631170003', 'name' => 'Chairul Anwar', 'email' => 'chairul.a@mhs.ukri.ac.id', 'department' => 'Teknik Informatika', 'advisor_id' => $dosenSiti->id],
            ['npm' => '2210631170004', 'name' => 'Dwi Lestari', 'email' => 'dwi.l@mhs.ukri.ac.id', 'department' => 'Teknik Informatika', 'advisor_id' => $dosenSiti->id],
            ['npm' => '2210631170005', 'name' => 'Farhan Ramadhan', 'email' => 'farhan.r@mhs.ukri.ac.id', 'department' => 'Teknik Informatika', 'advisor_id' => $dosenBudi->id],
            ['npm' => '2210631170006', 'name' => 'Gita Gutawa Putri', 'email' => 'gita.g@mhs.ukri.ac.id', 'department' => 'Teknik Informatika', 'advisor_id' => $dosenBudi->id],
            ['npm' => '2210631170007', 'name' => 'Hendra Setiawan', 'email' => 'hendra.s@mhs.ukri.ac.id', 'department' => 'Teknik Informatika', 'advisor_id' => $dosenBudi->id],
            ['npm' => '2210631170008', 'name' => 'Intan Permata', 'email' => 'intan.p@mhs.ukri.ac.id', 'department' => 'Sistem Informasi', 'advisor_id' => $dosenRatna->id],
        ];

        $studentModels = [];
        foreach ($studentsData as $st) {
            $studentModels[$st['npm']] = Student::updateOrCreate(
                ['npm' => $st['npm']],
                [
                    'name' => $st['name'],
                    'email' => $st['email'],
                    'faculty' => 'Fakultas Sains dan Terapan',
                    'department' => $st['department'],
                    'entry_year' => 2022,
                    'semester' => 6,
                    'status' => 'aktif',
                    'advisor_id' => $st['advisor_id'],
                    'phone' => '+62 899-'.rand(1000, 9999).'-'.rand(1000, 9999),
                ]
            );
        }

        // 4. Mata Kuliah (Lengkap Semester 1 s/d 8 untuk Ganjil & Genap)
        $coursesData = [
            // Semester 1 (Ganjil)
            ['code' => 'MKU-101', 'name' => 'Pendidikan Agama & Etika', 'credits' => 2, 'semester' => 1, 'department' => 'Teknik Informatika'],
            ['code' => 'IF-101', 'name' => 'Algoritma dan Pemrograman Dasar', 'credits' => 3, 'semester' => 1, 'department' => 'Teknik Informatika'],
            ['code' => 'IF-102', 'name' => 'Kalkulus I', 'credits' => 3, 'semester' => 1, 'department' => 'Teknik Informatika'],
            // Semester 2 (Genap)
            ['code' => 'SI1501', 'name' => 'Pemrograman Modern (Python)', 'credits' => 3, 'semester' => 2, 'department' => 'Sistem Informasi'],
            ['code' => 'SI1502', 'name' => 'Praktikum Pemrograman Modern (Python)', 'credits' => 1, 'semester' => 2, 'department' => 'Sistem Informasi'],
            ['code' => 'IF-104', 'name' => 'Matematika Diskrit', 'credits' => 3, 'semester' => 2, 'department' => 'Teknik Informatika'],
            // Semester 3 (Ganjil)
            ['code' => 'IF-201', 'name' => 'Struktur Data & Algoritma', 'credits' => 3, 'semester' => 3, 'department' => 'Teknik Informatika'],
            ['code' => 'IF-203', 'name' => 'Sistem Basis Data', 'credits' => 3, 'semester' => 3, 'department' => 'Teknik Informatika'],
            ['code' => 'SI-202', 'name' => 'Sistem Informasi Manajemen', 'credits' => 3, 'semester' => 3, 'department' => 'Sistem Informasi'],
            // Semester 4 (Genap)
            ['code' => 'IF-202', 'name' => 'Jaringan Komputer & Komunikasi Data', 'credits' => 3, 'semester' => 4, 'department' => 'Teknik Informatika'],
            ['code' => 'SI-201', 'name' => 'Tata Kelola TI & Enterprise Architecture', 'credits' => 3, 'semester' => 4, 'department' => 'Sistem Informasi'],
            // Semester 5 (Ganjil)
            ['code' => 'IF-302', 'name' => 'Pemrograman Berorientasi Objek (OOP)', 'credits' => 3, 'semester' => 5, 'department' => 'Teknik Informatika'],
            ['code' => 'SI-301', 'name' => 'Manajemen Proyek Sistem Informasi', 'credits' => 3, 'semester' => 5, 'department' => 'Sistem Informasi'],
            // Semester 6 (Genap)
            ['code' => 'IF-301', 'name' => 'Pemrograman Berbasis Web', 'credits' => 3, 'semester' => 6, 'department' => 'Teknik Informatika'],
            ['code' => 'IF-304', 'name' => 'Rekayasa Perangkat Lunak Terapan', 'credits' => 3, 'semester' => 6, 'department' => 'Teknik Informatika'],
            ['code' => 'IF-402', 'name' => 'Kecerdasan Buatan & Pembelajaran Mesin', 'credits' => 3, 'semester' => 6, 'department' => 'Teknik Informatika'],
            ['code' => 'IF-308', 'name' => 'Basis Data Terdistribusi & Big Data', 'credits' => 3, 'semester' => 6, 'department' => 'Teknik Informatika'],
            ['code' => 'IF-405', 'name' => 'Keamanan Siber & Kriptografi', 'credits' => 3, 'semester' => 6, 'department' => 'Teknik Informatika'],
            ['code' => 'SI-305', 'name' => 'Analisis dan Perancangan Sistem Informasi', 'credits' => 3, 'semester' => 6, 'department' => 'Sistem Informasi'],
            // Semester 7 (Ganjil)
            ['code' => 'IF-401', 'name' => 'Metodologi Penelitian & Seminar Proposal', 'credits' => 2, 'semester' => 7, 'department' => 'Teknik Informatika'],
            ['code' => 'SI-401', 'name' => 'Audit Sistem Informasi', 'credits' => 3, 'semester' => 7, 'department' => 'Sistem Informasi'],
            // Semester 8 (Genap)
            ['code' => 'IF-499', 'name' => 'Tugas Akhir / Skripsi', 'credits' => 6, 'semester' => 8, 'department' => 'Teknik Informatika'],
            ['code' => 'SI-499', 'name' => 'Skripsi Sistem Informasi', 'credits' => 6, 'semester' => 8, 'department' => 'Sistem Informasi'],
        ];

        $courseModels = [];
        foreach ($coursesData as $c) {
            $courseModels[$c['code']] = Course::updateOrCreate(
                ['code' => $c['code']],
                $c
            );
        }

        // 5. Kelas Perkuliahan Resmi SIAKAD
        $classesData = [
            [
                'siakad_class_id' => 'SKD-20252-IF301A',
                'course_code' => 'IF-301',
                'class_code' => 'IF-22-A',
                'lecturer_id' => $dosenFauzi->id,
                'schedule_day' => 'Senin',
                'schedule_time' => '08:00 - 10:30 WIB',
                'room' => 'Lab Komputer 302',
                'quota' => 40,
                'roster' => [
                    ['npm' => '2210631170000', 'status' => 'active'],
                    ['npm' => '2210631170001', 'status' => 'active'],
                    ['npm' => '2210631170002', 'status' => 'active'],
                    ['npm' => '2210631170003', 'status' => 'active'],
                    ['npm' => '2210631170004', 'status' => 'active'],
                    ['npm' => '2210631170005', 'status' => 'active'],
                    ['npm' => '2210631170006', 'status' => 'active'],
                    ['npm' => '2210631170007', 'status' => 'dropped'], // Batal-Tambah
                ],
            ],
            [
                'siakad_class_id' => 'SKD-20252-IF304B',
                'course_code' => 'IF-304',
                'class_code' => 'IF-22-B',
                'lecturer_id' => $dosenFauzi->id,
                'schedule_day' => 'Selasa',
                'schedule_time' => '13:00 - 15:30 WIB',
                'room' => 'Ruang 405 Gedung B UKRI',
                'quota' => 40,
                'roster' => [
                    ['npm' => '2210631170000', 'status' => 'active'],
                    ['npm' => '2210631170001', 'status' => 'active'],
                    ['npm' => '2210631170002', 'status' => 'active'],
                    ['npm' => '2210631170003', 'status' => 'active'],
                    ['npm' => '2210631170004', 'status' => 'active'],
                    ['npm' => '2210631170008', 'status' => 'dropped'],
                ],
            ],
            [
                'siakad_class_id' => 'SKD-20252-IF402A',
                'course_code' => 'IF-402',
                'class_code' => 'IF-21-A',
                'lecturer_id' => $dosenSiti->id,
                'schedule_day' => 'Kamis',
                'schedule_time' => '09:30 - 12:00 WIB',
                'room' => 'Smart Classroom 201',
                'quota' => 40,
                'roster' => [
                    ['npm' => '2210631170000', 'status' => 'active'],
                    ['npm' => '2210631170001', 'status' => 'active'],
                    ['npm' => '2210631170003', 'status' => 'active'],
                    ['npm' => '2210631170005', 'status' => 'active'],
                    ['npm' => '2210631170006', 'status' => 'active'],
                ],
            ],
            [
                'siakad_class_id' => 'SKD-20252-IF308C',
                'course_code' => 'IF-308',
                'class_code' => 'IF-22-C',
                'lecturer_id' => $dosenSiti->id,
                'schedule_day' => 'Rabu',
                'schedule_time' => '10:30 - 13:00 WIB',
                'room' => 'Ruang 304 Gedung A UKRI',
                'quota' => 40,
                'roster' => [
                    ['npm' => '2210631170000', 'status' => 'active'],
                    ['npm' => '2210631170002', 'status' => 'active'],
                    ['npm' => '2210631170004', 'status' => 'active'],
                    ['npm' => '2210631170005', 'status' => 'active'],
                ],
            ],
            [
                'siakad_class_id' => 'SKD-20252-IF405B',
                'course_code' => 'IF-405',
                'class_code' => 'IF-21-B',
                'lecturer_id' => $dosenBudi->id,
                'schedule_day' => 'Jumat',
                'schedule_time' => '08:00 - 10:30 WIB',
                'room' => 'Lab Jaringan & Keamanan Komputer',
                'quota' => 40,
                'roster' => [
                    ['npm' => '2210631170001', 'status' => 'active'],
                    ['npm' => '2210631170003', 'status' => 'active'],
                    ['npm' => '2210631170004', 'status' => 'active'],
                    ['npm' => '2210631170007', 'status' => 'active'],
                ],
            ],
            [
                'siakad_class_id' => 'SKD-20252-IF202A',
                'course_code' => 'IF-202',
                'class_code' => 'IF-23-A',
                'lecturer_id' => $dosenBudi->id,
                'schedule_day' => 'Kamis',
                'schedule_time' => '13:00 - 15:30 WIB',
                'room' => 'Lab Komputer 301 (Kampus Halimun)',
                'quota' => 40,
                'roster' => [
                    ['npm' => '2210631170002', 'status' => 'active'],
                    ['npm' => '2210631170005', 'status' => 'active'],
                    ['npm' => '2210631170006', 'status' => 'active'],
                ],
            ],
            [
                'siakad_class_id' => 'SKD-20252-SI201A',
                'course_code' => 'SI-201',
                'class_code' => 'SI-23-A',
                'lecturer_id' => $dosenRatna->id,
                'schedule_day' => 'Rabu',
                'schedule_time' => '08:00 - 10:30 WIB',
                'room' => 'Ruang 203 Gedung Rektorat UKRI',
                'quota' => 40,
                'roster' => [
                    ['npm' => '2210631170008', 'status' => 'active'],
                    ['npm' => '2210631170002', 'status' => 'active'],
                ],
            ],
            [
                'siakad_class_id' => 'SKD-20252-SI305B',
                'course_code' => 'SI-305',
                'class_code' => 'SI-22-B',
                'lecturer_id' => $dosenRatna->id,
                'schedule_day' => 'Selasa',
                'schedule_time' => '08:00 - 10:30 WIB',
                'room' => 'Smart Classroom 202',
                'quota' => 40,
                'roster' => [
                    ['npm' => '2210631170008', 'status' => 'active'],
                    ['npm' => '2210631170004', 'status' => 'active'],
                    ['npm' => '2210631170006', 'status' => 'active'],
                ],
            ],
            // Tambahan Kelas Semester 2 & 8 (Genap)
            [
                'siakad_class_id' => 'SKD-20252-SI1501A',
                'course_code' => 'SI1501',
                'class_code' => 'SI-25-A',
                'lecturer_id' => $dosenPopon->id,
                'schedule_day' => 'Senin',
                'schedule_time' => '08:41 - 09:50 WIB',
                'room' => 'Kelas 6.06 SI',
                'quota' => 40,
                'roster' => [],
            ],
            [
                'siakad_class_id' => 'SKD-20252-SI1502A',
                'course_code' => 'SI1502',
                'class_code' => 'SI-25-A',
                'lecturer_id' => $dosenPopon->id,
                'schedule_day' => 'Senin',
                'schedule_time' => '10:25 - 12:10 WIB',
                'room' => 'LAB KOMPUTER',
                'quota' => 40,
                'roster' => [],
            ],
            [
                'siakad_class_id' => 'SKD-20252-IF104A',
                'course_code' => 'IF-104',
                'class_code' => 'IF-25-A',
                'lecturer_id' => $dosenBudi->id,
                'schedule_day' => 'Selasa',
                'schedule_time' => '10:00 - 12:30 WIB',
                'room' => 'Ruang 201 Gedung A',
                'quota' => 40,
                'roster' => [],
            ],
            [
                'siakad_class_id' => 'SKD-20252-IF499A',
                'course_code' => 'IF-499',
                'class_code' => 'IF-21-TA',
                'lecturer_id' => $dosenFauzi->id,
                'schedule_day' => 'Jumat',
                'schedule_time' => '13:00 - 15:30 WIB',
                'room' => 'Ruang Sidang 1',
                'quota' => 40,
                'roster' => [],
            ],
            [
                'siakad_class_id' => 'SKD-20252-SI499A',
                'course_code' => 'SI-499',
                'class_code' => 'SI-21-TA',
                'lecturer_id' => $dosenRatna->id,
                'schedule_day' => 'Jumat',
                'schedule_time' => '13:00 - 15:30 WIB',
                'room' => 'Ruang Sidang 2',
                'quota' => 40,
                'roster' => [],
            ],
            // Kelas Semester 1, 3, 5, 7 (Ganjil)
            [
                'siakad_class_id' => 'SKD-20251-MKU101A',
                'course_code' => 'MKU-101',
                'class_code' => 'IF-25-A',
                'lecturer_id' => $dosenBudi->id,
                'schedule_day' => 'Senin',
                'schedule_time' => '08:00 - 09:40 WIB',
                'room' => 'Aula UKRI',
                'quota' => 50,
                'roster' => [],
            ],
            [
                'siakad_class_id' => 'SKD-20251-IF101A',
                'course_code' => 'IF-101',
                'class_code' => 'IF-25-A',
                'lecturer_id' => $dosenFauzi->id,
                'schedule_day' => 'Selasa',
                'schedule_time' => '08:00 - 10:30 WIB',
                'room' => 'Lab Komputer 301',
                'quota' => 40,
                'roster' => [],
            ],
            [
                'siakad_class_id' => 'SKD-20251-IF102A',
                'course_code' => 'IF-102',
                'class_code' => 'IF-25-A',
                'lecturer_id' => $dosenSiti->id,
                'schedule_day' => 'Rabu',
                'schedule_time' => '10:00 - 12:30 WIB',
                'room' => 'Ruang 301',
                'quota' => 40,
                'roster' => [],
            ],
            [
                'siakad_class_id' => 'SKD-20251-IF201A',
                'course_code' => 'IF-201',
                'class_code' => 'IF-24-A',
                'lecturer_id' => $dosenFauzi->id,
                'schedule_day' => 'Kamis',
                'schedule_time' => '08:00 - 10:30 WIB',
                'room' => 'Lab Komputer 302',
                'quota' => 40,
                'roster' => [],
            ],
            [
                'siakad_class_id' => 'SKD-20251-IF203A',
                'course_code' => 'IF-203',
                'class_code' => 'IF-24-A',
                'lecturer_id' => $dosenSiti->id,
                'schedule_day' => 'Jumat',
                'schedule_time' => '08:00 - 10:30 WIB',
                'room' => 'Lab Basis Data',
                'quota' => 40,
                'roster' => [],
            ],
            [
                'siakad_class_id' => 'SKD-20251-SI202A',
                'course_code' => 'SI-202',
                'class_code' => 'SI-24-A',
                'lecturer_id' => $dosenRatna->id,
                'schedule_day' => 'Senin',
                'schedule_time' => '13:00 - 15:30 WIB',
                'room' => 'Ruang 203',
                'quota' => 40,
                'roster' => [],
            ],
            [
                'siakad_class_id' => 'SKD-20251-IF302A',
                'course_code' => 'IF-302',
                'class_code' => 'IF-23-A',
                'lecturer_id' => $dosenBudi->id,
                'schedule_day' => 'Selasa',
                'schedule_time' => '13:00 - 15:30 WIB',
                'room' => 'Lab Komputer 303',
                'quota' => 40,
                'roster' => [],
            ],
            [
                'siakad_class_id' => 'SKD-20251-SI301A',
                'course_code' => 'SI-301',
                'class_code' => 'SI-23-A',
                'lecturer_id' => $dosenPopon->id,
                'schedule_day' => 'Rabu',
                'schedule_time' => '13:00 - 15:30 WIB',
                'room' => 'Smart Classroom 201',
                'quota' => 40,
                'roster' => [],
            ],
            [
                'siakad_class_id' => 'SKD-20251-IF401A',
                'course_code' => 'IF-401',
                'class_code' => 'IF-22-A',
                'lecturer_id' => $dosenFauzi->id,
                'schedule_day' => 'Kamis',
                'schedule_time' => '13:00 - 14:40 WIB',
                'room' => 'Ruang Seminar',
                'quota' => 40,
                'roster' => [],
            ],
            [
                'siakad_class_id' => 'SKD-20251-SI401A',
                'course_code' => 'SI-401',
                'class_code' => 'SI-22-A',
                'lecturer_id' => $dosenRatna->id,
                'schedule_day' => 'Jumat',
                'schedule_time' => '13:00 - 15:30 WIB',
                'room' => 'Smart Classroom 202',
                'quota' => 40,
                'roster' => [],
            ],
        ];

        // 6. Buat Kelas Perkuliahan, Study Plan (KRS Perwalian) & Detail Roster Mahasiswa
        foreach ($classesData as $cls) {
            $courseObj = $courseModels[$cls['course_code']];
            $courseClass = CourseClass::updateOrCreate(
                ['siakad_class_id' => $cls['siakad_class_id']],
                [
                    'course_id' => $courseObj->id,
                    'class_code' => $cls['class_code'],
                    'lecturer_id' => $cls['lecturer_id'],
                    'academic_year' => '2025/2026',
                    'semester_type' => ($courseObj->semester % 2 === 1) ? 'Ganjil' : 'Genap',
                    'schedule_day' => $cls['schedule_day'],
                    'schedule_time' => $cls['schedule_time'],
                    'room' => $cls['room'],
                    'quota' => $cls['quota'],
                ]
            );

            // Masukkan mahasiswa ke study plan & item
            foreach ($cls['roster'] as $roster) {
                $student = $studentModels[$roster['npm']] ?? null;
                if (! $student) {
                    continue;
                }

                // Ambil atau buat KRS Perwalian semester ini
                $studyPlan = StudyPlan::firstOrCreate(
                    [
                        'student_id' => $student->id,
                        'academic_year' => '2025/2026',
                        'semester_type' => 'Genap',
                    ],
                    [
                        'status' => 'approved',
                        'advisor_id' => $student->advisor_id,
                        'approved_at' => now()->subDays(5),
                        'advisor_notes' => 'KRS disetujui (ACC Perwalian) oleh Dosen Wali.',
                    ]
                );

                // Tambahkan mata kuliah ke dalam KRS
                $krsId = 'KRS-'.$cls['siakad_class_id'].'-'.$student->npm;
                StudyPlanItem::updateOrCreate(
                    [
                        'study_plan_id' => $studyPlan->id,
                        'course_class_id' => $courseClass->id,
                    ],
                    [
                        'siakad_krs_id' => $krsId,
                        'status' => $roster['status'],
                    ]
                );
            }
        }

        // Hitung total SKS per Study Plan
        foreach (StudyPlan::all() as $sp) {
            $totalSks = $sp->activeItems()
                ->with('courseClass.course')
                ->get()
                ->sum(fn ($item) => $item->courseClass->course->credits);

            $sp->update(['total_credits' => $totalSks]);
        }

        // 6. Buat Sesi Pertemuan Kuliah (Class Meetings) & Presensi Mahasiswa (Barcode QR & Manual)
        $topics = [
            1 => 'Pengantar Perkuliahan, Kontrak Kuliah & Silabus Pembelajaran',
            2 => 'Konsep Dasar & Arsitektur Sistem Terdistribusi',
            3 => 'Implementasi Modul Praktik & Studi Kasus Lapangan',
            4 => 'Pengembangan Fitur & Analisis Kebutuhan Sistem',
            5 => 'Review Materi Perkuliahan Pra-UTS & Evaluasi Kinerja',
        ];

        foreach (CourseClass::all() as $cClass) {
            $activeStudents = $cClass->activeRoster()->with('studyPlan.student')->get()
                ->map(fn ($item) => $item->studyPlan?->student)
                ->filter();

            for ($mNum = 1; $mNum <= 5; $mNum++) {
                $isMeeting5 = ($mNum === 5);
                $meetingDate = now()->subWeeks(5 - $mNum)->toDateString();
                $qrToken = 'QR-ATT-'.$cClass->siakad_class_id.'-P'.str_pad($mNum, 2, '0', STR_PAD_LEFT).'-'.strtoupper(substr(md5($cClass->id.$mNum), 0, 4));

                $meeting = ClassMeeting::updateOrCreate(
                    [
                        'course_class_id' => $cClass->id,
                        'meeting_number' => $mNum,
                    ],
                    [
                        'meeting_date' => $meetingDate,
                        'start_time' => explode(' - ', $cClass->schedule_time)[0] ?? '08:00',
                        'end_time' => explode(' - ', $cClass->schedule_time)[1] ?? '10:30 WIB',
                        'topic' => $topics[$mNum] ?? 'Materi Pertemuan '.$mNum,
                        'qr_code_token' => $qrToken,
                        'is_qr_active' => $isMeeting5,
                        'qr_expires_at' => $isMeeting5 ? now()->addHours(2) : null,
                        'method' => $isMeeting5 ? 'qr' : 'manual',
                    ]
                );

                // Rekap presensi untuk tiap mahasiswa terdaftar
                foreach ($activeStudents as $idx => $stud) {
                    $status = 'hadir';
                    $method = 'manual_dropdown';

                    if ($isMeeting5) {
                        $method = 'qr_scan';
                        if ($idx === 1) {
                            $status = 'sakit';
                            $method = 'manual_dropdown';
                        } elseif ($idx === 3) {
                            $status = 'izin';
                            $method = 'manual_dropdown';
                        }
                    } else {
                        if (($idx + $mNum) % 7 === 0) {
                            $status = 'izin';
                        } elseif (($idx + $mNum) % 9 === 0) {
                            $status = 'sakit';
                        }
                    }

                    ClassAttendance::updateOrCreate(
                        [
                            'class_meeting_id' => $meeting->id,
                            'student_id' => $stud->id,
                        ],
                        [
                            'status' => $status,
                            'method' => $method,
                            'notes' => $status === 'sakit' ? 'Surat dokter terlampir' : ($status === 'izin' ? 'Izin kegiatan resmi universitas' : null),
                            'scanned_at' => $status === 'hadir' ? now()->subWeeks(5 - $mNum)->addMinutes(10 + $idx) : null,
                        ]
                    );
                }
            }
        }

        // 6. User Akun SIAKAD UKRI Multi-Role (8 Roles Resmi UKRI)
        // A. Super Admin
        User::updateOrCreate(
            ['email' => 'superadmin@ukri.ac.id'],
            [
                'name' => 'Super Administrator UKRI',
                'username' => 'superadmin',
                'role' => User::ROLE_SUPERADMIN,
                'password' => Hash::make('password'),
            ]
        );

        // B. Admin Akademik (BAAK)
        User::updateOrCreate(
            ['email' => 'baak@ukri.ac.id'],
            [
                'name' => 'Admin Akademik & BAAK UKRI',
                'username' => 'akademik',
                'role' => User::ROLE_AKADEMIK,
                'password' => Hash::make('password'),
            ]
        );

        // C. Admin SIAKAD (Puskom)
        User::updateOrCreate(
            ['email' => 'admin@ukri.ac.id'],
            [
                'name' => 'Administrator Sistem SIAKAD UKRI',
                'username' => 'admin',
                'role' => User::ROLE_ADMIN_SIAKAD,
                'password' => Hash::make('password'),
            ]
        );

        // D. Tata Usaha (2 Tingkat: TU Fakultas & TU Prodi)
        User::updateOrCreate(
            ['email' => 'tu@ukri.ac.id'],
            [
                'name' => 'TU Fakultas Sains dan Terapan',
                'username' => 'tu',
                'role' => User::ROLE_TU,
                'scope_level' => 'faculty',
                'scope_faculty' => 'Fakultas Sains dan Terapan',
                'scope_department' => null,
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'tu.if@ukri.ac.id'],
            [
                'name' => 'TU Prodi Teknik Informatika',
                'username' => 'tu_if',
                'role' => User::ROLE_TU,
                'scope_level' => 'department',
                'scope_faculty' => 'Fakultas Sains dan Terapan',
                'scope_department' => 'Teknik Informatika',
                'password' => Hash::make('password'),
            ]
        );

        User::updateOrCreate(
            ['email' => 'tu.si@ukri.ac.id'],
            [
                'name' => 'TU Prodi Sistem Informasi',
                'username' => 'tu_si',
                'role' => User::ROLE_TU,
                'scope_level' => 'department',
                'scope_faculty' => 'Fakultas Sains dan Terapan',
                'scope_department' => 'Sistem Informasi',
                'password' => Hash::make('password'),
            ]
        );

        // E. Bagian Keuangan
        User::updateOrCreate(
            ['email' => 'keuangan@ukri.ac.id'],
            [
                'name' => 'Biro Keuangan & BPP UKRI',
                'username' => 'keuangan',
                'role' => User::ROLE_KEUANGAN,
                'password' => Hash::make('password'),
            ]
        );

        // F. Dosen Pengampu & Wali
        $dosenUser = User::updateOrCreate(
            ['email' => 'dosen@ukri.ac.id'],
            [
                'name' => 'Dr. Ir. H. Ahmad Fauzi, M.T.',
                'username' => '198503122010121002',
                'role' => User::ROLE_DOSEN,
                'password' => Hash::make('password'),
            ]
        );

        $poponUser = User::updateOrCreate(
            ['email' => 'popon.dauni@ukri.ac.id'],
            [
                'name' => 'Popon Dauni, S.T., M.Kom.',
                'username' => '198704152015041005',
                'role' => User::ROLE_DOSEN,
                'faculty' => 'Fakultas Ilmu Komputer dan Sistem Informasi',
                'department' => 'Sistem Informasi',
                'password' => Hash::make('password'),
            ]
        );

        UserRole::updateOrCreate(
            ['user_id' => $poponUser->id, 'role' => User::ROLE_DOSEN],
            ['is_primary' => true]
        );

        $otherDosenAccounts = [
            [
                'email' => 'dosen.siti@ukri.ac.id',
                'name' => 'Dr. Siti Nurhaliza, S.Kom., M.Cs.',
                'username' => '198807152014042001',
                'faculty' => 'Fakultas Sains dan Terapan',
                'department' => 'Teknik Informatika',
            ],
            [
                'email' => 'dosen.budi@ukri.ac.id',
                'name' => 'Budi Hartono, S.T., M.Kom.',
                'username' => '198611202012101003',
                'faculty' => 'Fakultas Sains dan Terapan',
                'department' => 'Teknik Informatika',
            ],
            [
                'email' => 'ratna.k@ukri.ac.id',
                'name' => 'Ratna Kusumawati, S.T., M.Kom.',
                'username' => '199002102016012002',
                'faculty' => 'Fakultas Sains dan Terapan',
                'department' => 'Sistem Informasi',
            ],
        ];

        foreach ($otherDosenAccounts as $dosenAcc) {
            $syncedDosenUser = User::updateOrCreate(
                ['email' => $dosenAcc['email']],
                [
                    'name' => $dosenAcc['name'],
                    'username' => $dosenAcc['username'],
                    'role' => User::ROLE_DOSEN,
                    'faculty' => $dosenAcc['faculty'],
                    'department' => $dosenAcc['department'],
                    'password' => Hash::make('password'),
                ]
            );

            UserRole::updateOrCreate(
                ['user_id' => $syncedDosenUser->id, 'role' => User::ROLE_DOSEN],
                ['is_primary' => true]
            );
        }

        // Multi-role: Dosen sekaligus memiliki akses Admin Akademik
        UserRole::updateOrCreate(
            ['user_id' => $dosenUser->id, 'role' => User::ROLE_DOSEN],
            ['is_primary' => true]
        );
        UserRole::updateOrCreate(
            ['user_id' => $dosenUser->id, 'role' => User::ROLE_AKADEMIK],
            ['is_primary' => false]
        );

        // G. Asisten Dosen (Asdos)
        $asdosUser = User::updateOrCreate(
            ['email' => 'asdos@ukri.ac.id'],
            [
                'name' => 'Asisten Dosen & Lab Komputer',
                'username' => 'asdos',
                'role' => User::ROLE_ASISTEN_DOSEN,
                'password' => Hash::make('password'),
            ]
        );

        // H. Admin WR II (Wakil Rektor 2 - Kepegawaian, Keuangan, Umum)
        User::updateOrCreate(
            ['email' => 'wr2@ukri.ac.id'],
            [
                'name' => 'Admin WR II (Wakil Rektor II)',
                'username' => 'wr2',
                'role' => User::ROLE_ADMIN_WR2,
                'password' => Hash::make('password'),
            ]
        );

        // I. Admin WR III (Wakil Rektor 3 - Kemahasiswaan)
        User::updateOrCreate(
            ['email' => 'wr3@ukri.ac.id'],
            [
                'name' => 'Admin WR III (Kemahasiswaan)',
                'username' => 'wr3',
                'role' => User::ROLE_ADMIN_WR3,
                'password' => Hash::make('password'),
            ]
        );

        // J. Mahasiswa (buat akun login untuk seluruh data mahasiswa di $studentsData)
        $mhsUtamaUser = null;
        foreach ($studentsData as $st) {
            $studentUser = User::updateOrCreate(
                ['username' => $st['npm']],
                [
                    'name' => $st['name'],
                    'email' => $st['email'],
                    'role' => User::ROLE_MAHASISWA,
                    'faculty' => 'Fakultas Sains dan Terapan',
                    'department' => $st['department'],
                    'entry_year' => 2022,
                    'semester' => 6,
                    'password' => Hash::make('password'),
                ]
            );

            if ($st['npm'] === '2210631170000') {
                $mhsUtamaUser = $studentUser;
            }
        }

        // 7. Periode Akademik Aktif
        AcademicPeriod::updateOrCreate(
            ['academic_year' => '2025/2026', 'semester_type' => 'Genap'],
            [
                'is_active' => true,
                'is_krs_open' => true,
                'is_krs_revision_open' => true,
                'is_grading_open' => true,
                'max_sks_default' => 24,
                'min_attendance_percent' => 75,
                'krs_start_date' => now()->subDays(14)->toDateString(),
                'krs_end_date' => now()->addDays(14)->toDateString(),
            ]
        );

        // 8. Penugasan Asisten Dosen (Berbasis Kelas & Periode)
        $firstClass = CourseClass::first();
        if ($firstClass) {
            AssistantAssignment::updateOrCreate(
                [
                    'user_id' => $asdosUser->id,
                    'course_class_id' => $firstClass->id,
                    'academic_year' => '2025/2026',
                    'semester_type' => 'Genap',
                ],
                [
                    'assigned_by_lecturer_id' => $firstClass->lecturer_id,
                    'can_attendance' => true,
                    'can_draft_grade' => true,
                    'can_upload_material' => true,
                    'status' => 'active',
                    'tasks_checklist' => [
                        ['title' => 'Rekap presensi praktikum minggu 1-5', 'done' => true],
                        ['title' => 'Input nilai draft kuis & praktikum', 'done' => false],
                    ],
                    'logged_hours' => 12.50,
                    'assigned_at' => now()->subDays(20),
                ]
            );

            // Mahasiswa Utama juga ditugaskan sebagai Asdos pada kelas lain (contoh 1 akun tanpa akun baru)
            AssistantAssignment::updateOrCreate(
                [
                    'user_id' => $mhsUtamaUser->id,
                    'course_class_id' => $firstClass->id,
                    'academic_year' => '2025/2026',
                    'semester_type' => 'Genap',
                ],
                [
                    'assigned_by_lecturer_id' => $firstClass->lecturer_id,
                    'can_attendance' => true,
                    'can_draft_grade' => true,
                    'can_upload_material' => false,
                    'status' => 'active',
                    'tasks_checklist' => [
                        ['title' => 'Pendampingan praktikum lab komputer', 'done' => true],
                    ],
                    'logged_hours' => 6.00,
                    'assigned_at' => now()->subDays(10),
                ]
            );
        }

        // 9. Komponen Biaya, Tagihan, Pembayaran & Dispensasi Tunggakan (WR II -> Keuangan)
        $bppFee = FeeComponent::updateOrCreate(
            ['code' => 'BPP-GENAP-20252'],
            [
                'name' => 'BPP / UKT Semester Genap',
                'department' => 'Teknik Informatika',
                'entry_year' => 2022,
                'amount' => 4500000,
            ]
        );

        foreach (Student::all() as $idx => $st) {
            $isArrear = in_array($idx, [2, 3], true); // 2 mahasiswa memiliki tunggakan untuk demo WR II & Keuangan
            $bill = StudentBill::updateOrCreate(
                ['invoice_number' => 'INV-20252-'.$st->npm],
                [
                    'student_id' => $st->id,
                    'fee_component_id' => $bppFee->id,
                    'academic_year' => '2025/2026',
                    'semester_type' => 'Genap',
                    'title' => 'Tagihan BPP Semester Genap 2025/2026',
                    'amount' => 4500000,
                    'paid_amount' => $isArrear ? 1500000 : 4500000,
                    'status' => $isArrear ? 'partial' : 'paid',
                    'due_date' => now()->addDays(10)->toDateString(),
                ]
            );

            StudentPayment::updateOrCreate(
                ['receipt_number' => 'KWT-20252-'.$st->npm],
                [
                    'student_bill_id' => $bill->id,
                    'student_id' => $st->id,
                    'amount' => $isArrear ? 1500000 : 4500000,
                    'payment_method' => 'Virtual Account Mandiri',
                    'status' => 'verified',
                    'verified_at' => now()->subDays(7),
                ]
            );
        }

        $arrearStudents = Student::whereHas('studyPlans')->skip(2)->take(2)->get();
        if ($arrearStudents->count() >= 1) {
            Dispensation::updateOrCreate(
                [
                    'student_id' => $arrearStudents[0]->id,
                    'academic_year' => '2025/2026',
                    'semester_type' => 'Genap',
                ],
                [
                    'dispensation_type' => 'Penundaan Bayar Hingga Sebelum UAS',
                    'reason' => 'Orang tua sedang menunggu pencairan dana di akhir bulan Desember.',
                    'agreed_deadline' => now()->addDays(30)->toDateString(),
                    'agreed_terms' => 'Pelunasan sisa BPP Rp 3.000.000 paling lambat 30 hari dari persetujuan WR II.',
                    'status' => 'pending_wr2',
                ]
            );
        }
        if ($arrearStudents->count() >= 2) {
            Dispensation::updateOrCreate(
                [
                    'student_id' => $arrearStudents[1]->id,
                    'academic_year' => '2025/2026',
                    'semester_type' => 'Genap',
                ],
                [
                    'dispensation_type' => 'Cicilan 2 Tahap',
                    'reason' => 'Permohonan angsuran biaya semester genap.',
                    'agreed_deadline' => now()->addDays(21)->toDateString(),
                    'agreed_terms' => 'Tahap 1 sudah dibayar Rp 1.500.000, sisa Rp 3.000.000 dilunasi 21 hari lagi.',
                    'status' => 'approved_wr2',
                    'wr2_proof_path' => 'dispensations/bukti-kesepakatan-wr2.pdf',
                    'wr2_notes' => 'Disetujui WR II berdasarkan surat pernyataan orang tua.',
                    'wr2_approved_at' => now()->subDay(),
                ]
            );
        }

        // 10. Layanan Surat Tata Usaha
        $firstStudent = Student::first();
        if ($firstStudent) {
            LetterRequest::updateOrCreate(
                ['student_id' => $firstStudent->id, 'letter_type' => 'Surat Keterangan Aktif Kuliah'],
                [
                    'purpose' => 'Pengajuan tunjangan BPJS Ketenagakerjaan orang tua',
                    'status' => 'submitted',
                ]
            );
        }

        // 11. Helpdesk Tickets & Announcements
        HelpdeskTicket::updateOrCreate(
            ['ticket_number' => 'TKT-2026-0001'],
            [
                'user_id' => $mhsUtamaUser->id,
                'category' => 'KRS',
                'subject' => 'Kendala kuota kelas IF-301 penuh',
                'description' => 'Mohon penambahan kuota kelas IF-301 karena masih ada 3 mahasiswa yang belum masuk roster.',
                'priority' => 'high',
                'status' => 'open',
                'assigned_to_role' => 'admin_siakad',
            ]
        );

        Announcement::updateOrCreate(
            ['title' => 'Pembukaan Periode Pengisian KRS Semester Genap 2025/2026'],
            [
                'content' => 'Mahasiswa diharapkan segera melakukan perwalian dengan Dosen Wali dan memastikan tidak ada tunggakan BPP atau sudah memiliki dispensasi resmi WR II.',
                'target_role' => null,
                'is_active' => true,
            ]
        );

        // 12. Sample Nilai Mahasiswa (StudentGrade)
        foreach (StudyPlanItem::take(6)->get() as $spi) {
            StudentGrade::updateOrCreate(
                ['study_plan_item_id' => $spi->id],
                [
                    'task_score' => 86,
                    'practicum_score' => 88,
                    'uts_score' => 84,
                    'uas_score' => 88,
                    'final_score' => 86.60,
                    'grade_letter' => 'A',
                    'grade_point' => 4.00,
                    'is_draft_by_asdos' => true,
                    'is_finalized_by_lecturer' => true,
                    'is_locked_by_akademik' => false,
                    'finalized_at' => now()->subDays(2),
                ]
            );
        }

        // 13. Initial Audit Log
        if (AuditLog::count() === 0) {
            AuditLog::create([
                'actor_name' => 'Super Administrator UKRI',
                'actor_role' => 'superadmin',
                'action' => 'system.seed_initialized',
                'target_type' => 'AcademicPeriod',
                'target_id' => '2025/2026-Genap',
                'reason' => 'Inisialisasi sistem multi-role SIAKAD UKRI (10 Role PRD)',
                'ip_address' => '127.0.0.1',
                'created_at' => now(),
            ]);
        }
    }
}
