<!-- Modal Delete User -->
<div class="modal fade" id="hapususer{{ $data->id }}" tabindex="-1" aria-labelledby="hapusUserLabel{{ $data->id }}" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">

      <div class="modal-header">
        <h1 class="modal-title fs-5" id="hapusUserLabel{{ $data->id }}">Hapus User</h1>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>

      <form action="/hapus_user/{{ $data->id }}" method="post">
        @csrf
        @method('DELETE')

        <div class="modal-body">
          Apakah anda yakin ingin menghapus data ini? <br>
          User : <strong>{{ $data->nama }}</strong>
        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tidak</button>
          <button type="submit" class="btn btn-danger">Iya</button>
        </div>
      </form>

    </div>
  </div>
</div>
