<?php

namespace Database\Seeders;

use App\Models\Certification;
use App\Models\Document;
use App\Models\Experience;
use App\Models\Project;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Schema::disableForeignKeyConstraints();
        Document::truncate();
        Experience::truncate();
        Project::truncate();
        Certification::truncate();
        Schema::enableForeignKeyConstraints();

        Experience::insert([
            [
                'slug' => 'sig',
                'company' => 'PT Semen Indonesia (Persero) Tbk.',
                'role_en' => 'IT Intern (Corporate Learning & Development)',
                'role_id' => 'IT Intern (Corporate Learning & Development)',
                'period' => 'Jul 2025 – Jan 2026',
                'location' => 'Gresik, Indonesia',
                'highlights_en' => json_encode([
                    'Developed and maintained internal web applications to support corporate learning operations and administrative workflows.',
                    'Collaborated with cross-functional teams to implement new system features, perform debugging, and author technical documentation.',
                    'Conducted application testing and troubleshooting to ensure high reliability for internal users.',
                ]),
                'highlights_id' => json_encode([
                    'Mengembangkan dan memelihara aplikasi web internal untuk mendukung operasional pembelajaran perusahaan dan alur kerja administratif.',
                    'Berkolaborasi lintas tim dalam implementasi fitur baru, debugging, serta penyusunan dokumentasi teknis sistem.',
                    'Melakukan pengujian aplikasi dan troubleshooting untuk menjaga keandalan layanan bagi pengguna internal.',
                ]),
                'sort_order' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'cmlabs',
                'company' => 'PT. CMLABS Indonesia Digital',
                'role_en' => 'Backend Developer Intern',
                'role_id' => 'Backend Developer Intern',
                'period' => 'Feb 2025 – Jul 2025',
                'location' => 'Malang, Indonesia',
                'highlights_en' => json_encode([
                    'Engineered and maintained backend services and RESTful APIs for the CMLABS Connect mobile application.',
                    'Optimized API endpoints and database queries to support marketing analytics and data-driven decision-making.',
                    'Collaborated closely with mobile developers and marketing teams to deliver business-driven technical solutions.',
                ]),
                'highlights_id' => json_encode([
                    'Merancang dan memelihara layanan backend serta RESTful API untuk aplikasi mobile CMLABS Connect.',
                    'Mengoptimalkan endpoint API dan query database untuk mendukung analitik pemasaran dan pengambilan keputusan.',
                    'Berkolaborasi erat dengan tim mobile dan marketing dalam pengiriman solusi teknis berbasis kebutuhan bisnis.',
                ]),
                'sort_order' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'nr',
                'company' => 'NR Studio',
                'role_en' => 'Full Stack Engineer',
                'role_id' => 'Full Stack Engineer',
                'period' => 'Jul 2025 – Present',
                'location' => 'Malang, Indonesia',
                'highlights_en' => json_encode([
                    'Designed, developed, and deployed end-to-end web and mobile applications using Laravel, Next.js, Flutter, and MySQL.',
                ]),
                'highlights_id' => json_encode([
                    'Merancang, membangun, dan men-deploy aplikasi web & mobile end-to-end menggunakan Laravel, Next.js, Flutter, dan MySQL.',
                ]),
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'mediacomp',
                'company' => 'Media Comp & Family Business',
                'role_en' => 'IT Support & Network Administrator',
                'role_id' => 'IT Support & Network Administrator',
                'period' => '2020 – Present',
                'location' => 'Probolinggo, Indonesia',
                'highlights_en' => json_encode([
                    'Performed PC assembly, laptop and printer hardware repairs, OS installation, driver setup, and Windows troubleshooting.',
                    'Designed and maintained local RT/RW Net network systems, resolving connectivity drops and client router issues.',
                ]),
                'highlights_id' => json_encode([
                    'Menangani perakitan PC, perbaikan laptop & printer, instalasi OS/driver, serta troubleshooting sistem Windows.',
                    'Merancang dan memelihara sistem jaringan lokal RT/RW Net serta menyelesaikan kendala konektivitas klien.',
                ]),
                'sort_order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        $p1 = Project::create([
            'slug' => 'personal-finance-ledger',
            'title_en' => 'Personal Finance & Driver Operations',
            'title_id' => 'Sistem Keuangan & Operasional Driver',
            'category' => 'PRODUCTION SYSTEM',
            'year' => '2026',
            'status' => 'Production',
            'is_featured' => true,
            'summary_en' => 'Production-grade financial tracking & shift reconciliation system implementing a double-entry accounting ledger with Rp 1 precision and immutable audit trails.',
            'summary_id' => 'Sistem pencatatan keuangan produksi dengan arsitektur double-entry ledger presisi Rp 1, immutable audit trail, dan rekonsiliasi kas harian.',
            'before_en' => 'Manual tracking across cash, e-wallets, and COD advances caused frequent balance discrepancies and lacked correction history.',
            'before_id' => 'Pencatatan kas fisik, e-wallet, dan talangan COD sebelumnya terpisah sehingga sering terjadi selisih saldo dan tidak ada riwayat koreksi.',
            'after_en' => 'Implemented double-entry accounting (Debit/Credit) using integer Rupiah precision, denomination tracking, and immutable audit logs.',
            'after_id' => 'Menerapkan jurnal berpasangan (Debit/Kredit) dengan integer Rupiah utuh, pelacakan pecahan uang fisik, dan catatan audit permanen.',
            'tech_stack' => ['Laravel', 'MySQL', 'Flutter', 'REST API'],
            'demo_url' => 'https://financenotes.nurulmustofa.my.id/dashboard',
            'github_url' => 'https://github.com/nioke-dev',
            'sort_order' => 1,
        ]);

        $p2 = Project::create([
            'slug' => 'lms-corporate-sig',
            'title_en' => 'LMS Corporate Learning & TNA (SIG)',
            'title_id' => 'LMS Corporate Learning & TNA (SIG)',
            'category' => 'ENTERPRISE WEB',
            'year' => '2026',
            'status' => 'Completed',
            'is_featured' => true,
            'summary_en' => 'Multi-role enterprise Learning Management & Training Need Analysis (TNA) platform featuring interactive Livewire quizzes and organization hierarchy.',
            'summary_id' => 'Platform pembelajaran dan pengajuan pelatihan multi-role lengkap dengan kuis interaktif Livewire dan hierarki organisasi.',
            'before_en' => 'Training submissions and competency tracking across departments were fragmented across spreadsheets.',
            'before_id' => 'Pengajuan pelatihan dan pelacakan kompetensi antar departemen sebelumnya tersebar di berbagai file spreadsheet.',
            'after_en' => 'Built a unified multi-role portal (Employee, Learning Partner, Coordinator, Admin) with real-time TNA workflows and Livewire quizzes.',
            'after_id' => 'Membangun portal terpadu multi-role dengan alur pengajuan TNA real-time dan kuis interaktif Livewire.',
            'tech_stack' => ['Laravel', 'Livewire', 'Tailwind CSS', 'MySQL'],
            'github_url' => 'https://github.com/nioke-dev',
            'sort_order' => 2,
        ]);

        Project::insert([
            [
                'slug' => 'event-management-mern',
                'title_en' => 'Event Management Platform',
                'title_id' => 'Platform Manajemen Event',
                'category' => 'FULLSTACK WEB',
                'year' => '2024',
                'status' => 'Completed',
                'is_featured' => false,
                'summary_en' => 'Multi-role CMS with event approval, ticketing, and payment integration.',
                'summary_id' => 'CMS multi-role dengan persetujuan event, tiket, dan integrasi pembayaran.',
                'tech_stack' => json_encode(['MongoDB', 'Express', 'React', 'Node.js']),
                'sort_order' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'tomascan-mobile',
                'title_en' => 'Tomascan — Plant Disease App',
                'title_id' => 'Tomascan — Deteksi Penyakit Tanaman',
                'category' => 'MOBILE APP',
                'year' => '2024',
                'status' => 'Completed',
                'is_featured' => false,
                'summary_en' => 'Mobile frontend & REST API integration for real-time tomato disease detection.',
                'summary_id' => 'Antarmuka mobile & integrasi REST API untuk deteksi penyakit tanaman tomat real-time.',
                'tech_stack' => json_encode(['Flutter', 'REST API', 'Mobile UI']),
                'sort_order' => 4,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'swap-academy',
                'title_en' => 'Swap Academy Web Platform',
                'title_id' => 'Platform Web Swap Academy',
                'category' => 'BACKEND',
                'year' => '2024',
                'status' => 'Completed',
                'is_featured' => false,
                'summary_en' => 'Backend service enabling credit-point transactions for course creation & access.',
                'summary_id' => 'Layanan backend transaksi poin kredit untuk pembuatan dan akses kursus.',
                'tech_stack' => json_encode(['Backend', 'REST API', 'MySQL']),
                'sort_order' => 5,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'rw04-jatimulyo',
                'title_en' => 'RW 04 Jatimulyo Information System',
                'title_id' => 'Sistem Informasi RW 04 Jatimulyo',
                'category' => 'FULLSTACK WEB',
                'year' => '2023–2024',
                'status' => 'Completed',
                'is_featured' => false,
                'summary_en' => 'Fullstack resident administration web app with system diagrams & transparency tools.',
                'summary_id' => 'Aplikasi administrasi warga fullstack lengkap dengan diagram sistem dan transparansi data.',
                'tech_stack' => json_encode(['PHP', 'MySQL', 'Fullstack']),
                'sort_order' => 6,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'slug' => 'polinema-discipline',
                'title_en' => 'Polinema Student Discipline App',
                'title_id' => 'Aplikasi Tata Tertib Mahasiswa Polinema',
                'category' => 'FULLSTACK WEB',
                'year' => '2023–2024',
                'status' => 'Completed',
                'is_featured' => false,
                'summary_en' => 'Institutional student discipline management web application built with PHP & MySQL.',
                'summary_id' => 'Aplikasi manajemen tata tertib mahasiswa berbasis web dengan PHP & MySQL.',
                'tech_stack' => json_encode(['PHP', 'MySQL', 'Bootstrap']),
                'sort_order' => 7,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);

        Certification::insert([
            ['title' => 'Binar Academy — Fullstack Web JavaScript (MSIB)', 'issuer' => 'Binar Academy', 'year' => '2023–2024', 'category' => 'Bootcamp', 'sort_order' => 1, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Google IT Support Professional Certificate', 'issuer' => 'Google / Coursera', 'year' => '2024', 'category' => 'Sertifikasi', 'sort_order' => 2, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Certified Network Defense Architect (CNDA)', 'issuer' => 'Network Security', 'year' => '2024', 'category' => 'Sertifikasi', 'sort_order' => 3, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Juara 2 LKS Wilker 2 Provinsi Jawa Timur', 'issuer' => 'Provinsi Jawa Timur', 'year' => '2022', 'category' => 'Prestasi', 'sort_order' => 4, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'AWS Cloud Practitioner Essentials', 'issuer' => 'Dicoding / AWS', 'year' => '2024', 'category' => 'Sertifikasi', 'sort_order' => 5, 'created_at' => now(), 'updated_at' => now()],
            ['title' => 'Top 10 Finalist Web Development Competition', 'issuer' => 'Universitas Padjadjaran', 'year' => '2024', 'category' => 'Prestasi', 'sort_order' => 6, 'created_at' => now(), 'updated_at' => now()],
        ]);

        Document::insert([
            ['project_id' => $p1->id, 'title' => 'ERD 3NF — Double-Entry Financial Ledger', 'category' => 'ERD', 'format' => 'PDF / Diagram', 'created_at' => now(), 'updated_at' => now()],
            ['project_id' => $p1->id, 'title' => 'System Flowchart — COD & Shift Reconciliation', 'category' => 'Flowchart', 'format' => 'PNG / Draw.io', 'created_at' => now(), 'updated_at' => now()],
            ['project_id' => $p2->id, 'title' => 'Business Requirement Document (BRD) — LMS & TNA', 'category' => 'BRD', 'format' => 'PDF', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
