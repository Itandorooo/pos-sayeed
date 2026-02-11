<div>
    <button type="button" class="btn {{ $id ? 'btn-default' : 'btn-primary' }}" data-toggle="modal" data-target="#formUser{{ $id ?? '' }}">
        @if ($id)
        <i class="fas fa-edit"></i>
        @else
        <i class="fas fa-plus"></i>
        @endif
    </button>
    <div class="modal fade" id="formUser{{ $id ?? '' }}">
         <form action="{{ $action }}" method="POST">
            @csrf
            <input type="hidden" name="id" value="{{ $id ?? '' }}">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h4 class="modal-title">{{ $id ? 'Form Edit User' : 'Form Tambah User' }}</h4>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="form-group my-1">
                            <label for="">Email</label>
                            <input type="email" name="email" id="email" class="form-control" value="{{ $id ? $email : old('email') }}">
                        </div>
                        <div class="form-group">
                            <label for="">Name</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ $id ? $name : old('name') }}">
                        </div>
                            @if ($showRole)
                        <div class="form-group">
                            <label for="">Role</label>
                            <select name="role" class="form-control">
                                <option value="petugas" {{ ($id && $role == 'petugas') ? 'selected' : '' }}>Petugas</option>
                                <option value="admin" {{ ($id && $role == 'admin') ? 'selected' : '' }}>Admin</option>
                            </select>
                        </div>
                            @endif
                    </div>
                    <div class="modal-footer justify-content-between">
                        <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </div>
                <!-- /.modal-content -->
            </div>
        </form>
        <!-- /.modal-dialog -->
    </div>
    <!-- /.modal -->
</div>
