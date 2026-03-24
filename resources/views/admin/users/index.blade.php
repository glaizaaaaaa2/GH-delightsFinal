@extends('layouts.admin')
@section('title', 'Users')
@section('page-title', 'User Management')

@section('content')
<div class="card-gh">
  <div class="card-gh-header">
    <h3 class="card-gh-title">All Users</h3>
    <a href="{{ route('admin.users.create') }}" class="btn btn-gh btn-gh-primary">+ Add User</a>
  </div>
  <table id="usersTable" class="table table-hover w-100">
    <thead>
      <tr><th>Avatar</th><th>Name</th><th>Email</th><th>Role</th><th>Status</th><th>Joined</th><th>Actions</th></tr>
    </thead>
  </table>
</div>
@endsection

@push('scripts')
<script>
$('#usersTable').DataTable({
  processing: true, serverSide: true,
  ajax: '{{ route('admin.users.index') }}',
  columns: [
    { data: 'avatar', orderable: false, searchable: false },
    { data: 'name' },
    { data: 'email' },
    { data: 'role_badge', orderable: false, searchable: false },
    { data: 'status_badge', orderable: false, searchable: false },
    { data: 'created_at', render: d => d ? d.substring(0,10) : '-' },
    { data: 'actions', orderable: false, searchable: false },
  ],
  pageLength: 15,
});

function toggleStatus(userId) {
  fetch(`/admin/users/${userId}/toggle-status`, {
    method: 'PATCH',
    headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content }
  }).then(() => $('#usersTable').DataTable().ajax.reload());
}
</script>
@endpush
