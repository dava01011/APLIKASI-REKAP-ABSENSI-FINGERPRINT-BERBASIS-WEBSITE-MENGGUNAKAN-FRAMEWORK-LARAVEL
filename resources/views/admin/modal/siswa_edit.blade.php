<!-- Modal Edit User -->
<div class="modal fade" id="ubahsiswa{{ $data->id }}" tabindex="-1" aria-labelledby="ubahUserLabel{{ $data->id }}"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('ubah_siswa', $data->id) }}" method="post">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="ubahUserLabel{{ $data->id }}">Edit Siswa - {{ $data->nama }}
                    </h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="NIS{{ $data->id }}" class="form-label">NIS</label>
                        <input type="number" class="form-control" name="NIS" id="NIS{{ $data->id }}"
                            value="{{ $data->NIS }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="nama{{ $data->id }}" class="form-label">Nama Siswa</label>
                        <input type="text" class="form-control" name="nama" id="nama{{ $data->id }}"
                            value="{{ $data->nama }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="email{{ $data->id }}" class="form-label">Email</label>
                        <input type="email" class="form-control" name="email" id="email{{ $data->id }}"
                            value="{{ $data->email }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="kelas_id{{ $data->id }}" class="form-label">Kelas</label>
                        <select name="kelas_id" id="kelas_id{{ $data->id }}" class="form-select" required>
                            <option value="" disabled>Pilih kelas....</option>
                            @foreach ($kelas as $list)
                                <option value="{{ $list->id }}"
                                    {{ $data->kelas_id == $list->id ? 'selected' : '' }}>
                                    {{ $list->nama_kelas }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>
