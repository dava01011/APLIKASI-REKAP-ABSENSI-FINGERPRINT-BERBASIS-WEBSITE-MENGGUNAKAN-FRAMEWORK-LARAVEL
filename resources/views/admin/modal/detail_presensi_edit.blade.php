{{-- Modal Edit Presensi --}}
<div class="modal fade" id="editPresensiModal{{ $data->id }}" tabindex="-1"
    aria-labelledby="editPresensiModalLabel{{ $data->id }}" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route(auth()->user()->role == 'guru' ? 'guru.detail_presensi.update' : 'admin.detail_presensi.update', $data->id) }}" method="POST">
@csrf
                @method('PUT')

                <div class="modal-header">
                    <h5 class="modal-title" id="editPresensiModalLabel{{ $data->id }}">
                        <i class="fas fa-edit me-2"></i>Edit Presensi
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    {{-- Info Siswa --}}
                    <div class="alert alert-info">
                        <div class="row">
                            <div class="col-md-6">
                                <strong>Nama Siswa:</strong><br>
                                {{ $data->user->nama ?? 'N/A' }}
                            </div>
                            <div class="col-md-6">
                                <strong>Kelas:</strong><br>
                                {{ $data->user->kelas->nama_kelas ?? '-' }}
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-6">
                                <strong>Tanggal:</strong><br>
                                {{ $data->presensi->tanggal ?? 'N/A' }}
                            </div>
                            <div class="col-md-6">
                                <strong>Status Saat Ini:</strong><br>
                                <span
                                    class="badge bg-{{ $data->status == 'hadir' ? 'success' : ($data->status == 'izin' ? 'warning' : ($data->status == 'sakit' ? 'info' : 'danger')) }}">
                                    {{ ucfirst($data->status) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    {{-- Form Edit Status --}}
                    <div class="mb-3">
                        <label for="status{{ $data->id }}" class="form-label">
                            <strong>Status Presensi *</strong>
                        </label>
                        <select name="status" id="status{{ $data->id }}" class="form-select" required>
                            <option value="hadir" {{ $data->status == 'hadir' ? 'selected' : '' }}>Hadir</option>
                            <option value="izin" {{ $data->status == 'izin' ? 'selected' : '' }}>Izin</option>
                            <option value="sakit" {{ $data->status == 'sakit' ? 'selected' : '' }}>Sakit</option>
                            <option value="alpha" {{ $data->status == 'alpha' ? 'selected' : '' }}>Alpha</option>
                        </select>
                    </div>

                    {{-- Form Edit Dispensasi --}}
                    <div class="mb-3">
                        <label for="dispensasi{{ $data->id }}" class="form-label">
                            <strong>Dispensasi</strong>
                        </label>
                        <textarea name="dispensasi" id="dispensasi{{ $data->id }}" class="form-control" rows="3"
                            placeholder="Masukkan keterangan dispensasi (opsional)" maxlength="150">{{ $data->dispensasi ?? '' }}</textarea>
                        <div class="form-text">Maksimal 150 karakter</div>
                    </div>

                    {{-- Informasi Jam (Readonly) --}}
                    <div class="row">
                        <div class="col-md-6">
                            <label class="form-label"><strong>Jam Masuk</strong></label>
                            <p class="form-control bg-light">
                                {{ $data->jam_masuk ? \Carbon\Carbon::parse($data->jam_masuk)->format('H:i') : 'Belum absen' }}
                            </p>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label"><strong>Jam Pulang</strong></label>
                            <p class="form-control bg-light">
                                {{ $data->jam_pulang ? \Carbon\Carbon::parse($data->jam_pulang)->format('H:i') : 'Belum absen' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        <i class="fas fa-times me-1"></i>Batal
                    </button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-1"></i>Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
