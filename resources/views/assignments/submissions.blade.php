@extends('layouts.app')

@section('title', 'Daftar Pengumpulan — ' . $assignment->judul)

@section('content')
<div style="margin-bottom: 1.25rem;">
    <a href="{{ route('courses.show', $assignment->course_id) }}" class="btn btn-secondary btn-sm">
        Kembali ke Mata Kuliah
    </a>
</div>

@php
    $gradedSubmissions = $submissions->whereNotNull('nilai');
    $averageScore = $gradedSubmissions->count() > 0 ? round($gradedSubmissions->avg('nilai'), 1) : null;
@endphp

<!-- Header Penugasan -->
<div class="card" style="margin-bottom: 1.5rem;">
    <div class="card-header" style="flex-wrap: wrap; gap: 1rem;">
        <div>
            <div style="display: flex; align-items: center; gap: 0.5rem; margin-bottom: 0.25rem;">
                <span class="code-pill">{{ $assignment->course->kode_mk }}</span>
                <span style="font-size: 0.85rem; color: var(--text-muted);">{{ $assignment->course->nama_mk }}</span>
            </div>
            <h1 class="card-title">{{ $assignment->judul }}</h1>
            <p class="card-subtitle">
                Batas Pengumpulan: <strong>{{ $assignment->deadline ? $assignment->deadline->translatedFormat('l, d F Y — H:i') . ' WIB' : '-' }}</strong>
                @if($assignment->isOverdue())
                    <span style="color: #dc2626; font-size: 0.8125rem; font-weight: 600; margin-left: 0.5rem;">Batas Waktu Terlewat</span>
                @else
                    <span style="color: #059669; font-size: 0.8125rem; font-weight: 600; margin-left: 0.5rem;">Sedang Berlangsung</span>
                @endif
            </p>
        </div>

        <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
            
            {{-- TODO 7b: Tambahkan tombol Export CSV yang mengarah ke route('assignments.export-csv', $assignment) --}}
            <a href="{{ route('assignments.exportCsv', $assignment->id)}}" class="btn btn-danger btn-sm">">>
                Export CSV
            </a> 

            <a href="{{ route('assignments.edit', $assignment->id) }}" class="btn btn-secondary btn-sm">
                Edit Tugas
            </a>
        </div>
    </div>

    <div class="card-body" style="background-color: #f8fafc; border-top: 1px solid var(--border-color); padding: 1rem 1.25rem;">
        <div style="font-size: 0.85rem; font-weight: 600; color: var(--text-muted); margin-bottom: 0.25rem;">PETUNJUK PENUGASAN:</div>
        <div style="font-size: 0.925rem; color: var(--text-main); white-space: pre-wrap; line-height: 1.6;">{{ $assignment->deskripsi }}</div>
    </div>
</div>

<!-- Statistik Pengumpulan & Nilai -->
{{-- TODO 7a: Tampilkan kartu ringkasan Total Mahasiswa, Jumlah Mengumpulkan, dan Rata-rata Nilai --}}
    @php
        $totalMahasiswa = isset($students) ?$students->count() : $assignment->course->approvedStudents->count();
        $sudahMengumpulkan = $submissions->count();
        $rataRataNilai = $submissions->whereNotNull('nilai')->avg('nilai');
    @endphp

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 my-6">
    <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm">
        <p class="text-sm text-gray-500">Total Mahasiswa</p>
        <p class="text-2xl font-bold text-gray-800 mt-1">{{ $totalMahasiswa }}</p>
    </div>
    <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm">
        <p class="text-sm text-gray-500">Sudah Mengumpulkan</p>
        <p class="text-2xl font-bold text-green-600 mt-1">{{ $sudahMengumpulkan }}</p>
    </div>
    <div class="bg-white p-4 rounded-xl border border-gray-200 shadow-sm">
        <p class="text-sm text-gray-500">Rata-rata Nilai</p>
        <p class="text-2xl font-bold text-blue-600 mt-1">
            {{ !is_null($rataRataNilai) ? round($rataRataNilai, 1) : '-' }}
        </p>
    </div>
</div>

<!-- Daftar Pengumpulan Mahasiswa -->
<div class="card">
    <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 1rem;">
        <div>
            <h2 class="card-title" style="font-size: 1.1rem;">Rekapitulasi Pengumpulan &amp; Penilaian Mahasiswa</h2>
            <p class="card-subtitle">Semua mahasiswa yang terdaftar resmi di kelas mata kuliah ini</p>
        </div>
    </div>

    <div class="card-body" style="padding: 0;">
        @if($students->isEmpty())
            <div class="empty-state" style="padding: 3rem 1.5rem;">
                <p style="font-weight: 600; margin-bottom: 0.25rem;">Belum ada mahasiswa yang disetujui.</p>
                <p style="font-size: 0.875rem; color: var(--slate-500);">Mahasiswa perlu mengajukan pendaftaran dan disetujui untuk mengikuti kelas mata kuliah ini terlebih dahulu.</p>
            </div>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th style="width: 45px;">No</th>
                            <th>Mahasiswa</th>
                            <th style="width: 130px;">NIM</th>
                            <th style="width: 160px;">Status &amp; Waktu</th>
                            <th>Jawaban Teks</th>
                            <th style="min-width: 280px;">Penilaian Dosen</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($students as $index => $student)
                            @php
                                $sub = $submissions->get($student->id);
                            @endphp
                            <tr>
                                <td style="color: var(--text-muted); font-size: 0.875rem;">{{ $index + 1 }}</td>
                                <td>
                                    <div style="font-weight: 600; color: var(--text-main);">{{ $student->name }}</div>
                                    <div style="font-size: 0.8rem; color: var(--text-muted);">{{ $student->email }}</div>
                                </td>
                                <td>
                                    <span class="code-pill">{{ $student->nomor_induk ?? '-' }}</span>
                                </td>
                                <td>
                                    @if($sub)
                                        <div style="color: #059669; font-weight: 600; font-size: 0.8125rem;">Sudah Mengumpulkan</div>
                                        <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.125rem;">
                                            {{ $sub->submitted_at ? $sub->submitted_at->translatedFormat('d M Y, H:i') : $sub->updated_at->translatedFormat('d M Y, H:i') }} WIB
                                        </div>
                                        <div style="margin-top: 0.35rem;">
                                            @if($sub->nilai !== null)
                                                <span style="display: inline-block; padding: 0.15rem 0.5rem; border-radius: 4px; font-size: 0.75rem; font-weight: 600; background-color: {{ $sub->nilai >= 70 ? '#d1fae5' : '#fef3c7' }}; color: {{ $sub->nilai >= 70 ? '#065f46' : '#92400e' }};">
                                                    {{ $sub->nilai }}/100 ({{ $sub->status_nilai }})
                                                </span>
                                            @else
                                                <span style="display: inline-block; padding: 0.15rem 0.5rem; border-radius: 4px; font-size: 0.75rem; font-weight: 600; background-color: #f1f5f9; color: #475569;">
                                                    {{ $sub->status_nilai }}
                                                </span>
                                            @endif
                                        </div>
                                    @else
                                        <span style="color: #d97706; font-weight: 600; font-size: 0.8125rem;">Belum Mengumpulkan</span>
                                    @endif
                                </td>
                                <td>
                                    @if($sub)
                                        <details style="cursor: pointer;">
                                            <summary style="font-weight: 600; color: var(--tel-red); font-size: 0.875rem; outline: none;">
                                                Lihat Jawaban ({{ strlen($sub->jawaban) }} Karakter)
                                            </summary>
                                            <div style="margin-top: 0.75rem; padding: 0.875rem; background: #f8fafc; border: 1px solid var(--border-color); border-radius: 6px; font-size: 0.9rem; line-height: 1.6; white-space: pre-wrap; max-height: 300px; overflow-y: auto;">{{ $sub->jawaban }}</div>
                                        </details>
                                    @else
                                        <span style="font-size: 0.85rem; color: var(--text-muted); font-style: italic;">Tidak ada kiriman</span>
                                    @endif
                                </td>
                            <td>
                @if($sub)
                    {{-- TODO 7c: Tambahkan form PATCH untuk input nilai (0-100) dan catatan_dosen --}}
                    <form action="{{ route('submissions.grade', $sub->id) }}" method="POST" class="flex items-center gap-2">
                        @csrf
                        @method('PATCH')

                        <input type="number" name="nilai" min="0" max="100" required
                            class="w-20 rounded-lg border-gray-300 text-sm focus:border-red-500 focus:ring-red-500"
                            placeholder="0-100" value="{{ old('nilai', $sub->nilai) }}">

                        <input type="text" name="catatan_dosen"
                            class="w-44 rounded-lg border-gray-300 text-sm focus:border-red-500 focus:ring-red-500"
                            placeholder="Catatan dosen..." value="{{ old('catatan_dosen', $sub->catatan_dosen) }}">

                        <button type="submit"
                                class="bg-red-700 hover:bg-red-800 text-white text-xs font-semibold px-3 py-2 rounded-lg whitespace-nowrap">
                            Simpan Nilai
                        </button>
                    </form>
                @else
                    <span class="text-xs text-gray-400 italic">Menunggu pengumpulan</span>
                            @endif
                        </td>
                            </tr>
                        @endforeach
                        </tbody>

                            <span class="text-xs text-gray-400 italic">Menunggu pengumpulan</span>
                                @endif
                        </td>
                            </tr>
                            </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endsection
