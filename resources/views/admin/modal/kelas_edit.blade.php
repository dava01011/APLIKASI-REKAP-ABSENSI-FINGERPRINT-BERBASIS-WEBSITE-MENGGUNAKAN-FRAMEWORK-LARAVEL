<!-- Modal Edit User -->
<div class="modal fade" id="ubahkelas{{ $data->id }}" tabindex="-1" aria-labelledby="ubahKelasLabel{{ $data->id }}"
    aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <form action="{{ route('ubah_kelas', $data->id) }}" method="post">
                @csrf
                @method('PUT')

                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="ubahKelasLabel{{ $data->id }}">Edit User</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body">
                    <div class="mb-3">
                        <label for="nama_kelas{{ $data->id }}" class="form-label">Nama Kelas</label>
                        <input type="text" class="form-control" name="nama_kelas" id="nama_kelas{{ $data->id }}"
                            value="{{ $data->nama_kelas }}">
                    </div>
                    <div class="mb-3">
                        <label for="deskripsi{{ $data->id }}" class="form-label">Deskripsi</label>
                        <input type="text" class="form-control" name="deskripsi" id="deskripsi{{ $data->id }}"
                            value="{{ $data->deskripsi }}">
                    </div>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>

            </form>
        </div>
    </div>
</div>
