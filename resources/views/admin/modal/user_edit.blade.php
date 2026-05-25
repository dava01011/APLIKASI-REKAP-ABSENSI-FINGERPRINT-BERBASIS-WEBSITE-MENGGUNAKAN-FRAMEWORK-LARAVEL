<!-- Modal Edit User -->
<div class="modal fade" id="ubahuser{{ $data->id }}" tabindex="-1" aria-labelledby="ubahUserLabel{{ $data->id }}"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('ubah_user', $data->id) }}" method="post">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="ubahUserLabel{{ $data->id }}">Edit User</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama{{ $data->id }}" class="form-label">Nama User</label>
                        <input type="text" class="form-control" name="nama" id="nama{{ $data->id }}"
                            value="{{ $data->nama }}">
                    </div>
                    <div class="mb-3">
                        <label for="email{{ $data->id }}" class="form-label">Email</label>
                        <input type="text" class="form-control" name="email" id="email{{ $data->id }}"
                            value="{{ $data->email }}">
                    </div>
                    <div class="mb-3">
                        <label for="role{{ $data->id }}" class="form-label">Role</label>
                        <input type="text" class="form-control" name="role" id="role{{ $data->id }}"
                            value="{{ $data->role }}">
                    </div>
                </div>

                {{-- <div class="mb-3">
            <label for="kelas_id" class="form-label">Kelas</label>
                <select name="kelas_id" id="kelas_id" class="form-select" required>
                    <option value="" selected disabled>Pilih kelas....</option>
                    @foreach ($kelas as $list)
                        <option value="{{ $list->id }}">{{ $list->nama_kelas }}</option>
                    @endforeach
                </select>
        </div> --}}

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>

            </form>
        </div>
    </div>
</div>
