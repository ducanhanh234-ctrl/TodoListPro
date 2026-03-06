@extends('Tasks.layout')

@section('content')
@if (session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
  {{session('success')}}
  <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="close"></button>
</div>
@endif
<div class="card shadow-sm">
    <div class="card-header bg-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Danh sách công việc</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('tasks.create') }}" class="btn btn-sm btn-primary">+ Thêm Task</a>
            @if (request()->has('search') || request()->has('status') || request()->has('sort_option') )
              <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-danger">x Xóa Bộ Lọc</a>
            @endif
            <a href="{{ route('tasks.trash') }}" class="btn btn-sm btn-danger">Thùng Rác</a>
        </div>
    </div>
    <div class="card-body">
        <form action="{{ route('tasks.index') }}" method="get" class="row mb-3">
            <div class="col-md-4">
                <input type="text" name="search" value="{{request('search')}}"
                class="form-control" placeholder="Tìm Kiếm Task....">
            </div>

            <div class="col-md-3">
                <select name="status" id="" class="form-select">
                    <option value="">-- Lọc Theo Trạng Thái --</option>
                    <option value="0" @if (request('status') === "0" ) selected @endif>Chưa Bắt Đầu</option>
                    <option value="1" @if (request('status') === "1" ) selected @endif>Đang Làm</option>
                    <option value="2" @if (request('status') === "2" ) selected @endif>Hoàn Thành</option>
                </select>
            </div>

            <div class="col-md-3">
                <select name="sort_option" id="" class="form-select">
                    <option value="">-- Sắp Xếp Theo --</option>
                    <option value="due_date_asc"   @if (request('sort_option') === "due_date_asc" ) selected @endif>Deadline Mới Nhất</option>
                    <option value="due_date_desc"  @if (request('sort_option') === "due_date_desc" ) selected @endif>Deadline Cũ Nhất</option>
                    <option value="created_at_desc"@if (request('sort_option') === "created_at_desc" ) selected @endif>Ngày Tạo Mới Nhất</option>
                    <option value="created_at_asc" @if (request('sort_option') === "created_at_asc" ) selected @endif>Ngày Tạo Cũ Nhất</option>
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn btn-primary w-100">Lọc</button>
            </div>
        </form>
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Công việc</th>
                    <th>Hạn chót</th>
                    <th>Trạng thái</th>
                    <th></th>
                    <th>Thời Gian Tạo</th>
                    <th>Người Tạo</th>
                    <th class="text-end">Hành động</th>
                </tr>
            </thead>
            <tbody>
                <!-- Demo static -->
                @forelse ($tasks as $key => $task)
                    <tr data-id="{{$task->id}}">
                    <td>{{$key + 1}}</td>
                    <td>{{$task->title}}</td>
                    <td>{{$task->due_date}}</td>
                    <td>
                        @switch($task->status)
                            @case(0)
                                <span class="badge bg-info badge-status">Chưa Bắt Đầu</span>
                            @break
                            @case(1)
                                <span class="badge bg-warning badge-status">Đang Làm</span>
                            @break
                            @default
                                <span class="badge bg-success badge-status">Hoàn Thành</span>
                        @endswitch
                        
                    </td>
                    <td>
                        <div class="dropdown">
                            <button class="btn btn-sm btn-outline-primary dropdown-toggle" data-bs-toggle="dropdown">Đổi Trạng Thái</button>
                            <ul class="dropdown-menu">
                                <li>
                                    <a href="" class="dropdown-item change-status" data-status="0">Chưa Bắt Đầu</a>
                                </li>
                                <li>
                                    <a href="" class="dropdown-item change-status" data-status="1">Đang Làm</a>
                                </li>
                                <li>
                                    <a href="" class="dropdown-item change-status" data-status="2">Hoàn Thành</a>
                                </li>
                            </ul>
                        </div>
                    </td>
                    <td>
                        {{$task->created_at->format('Y-m-d')}}
                    </td>
                    <td>{{$task->user->name}}</td>
                    <td class="text-end">
                        <a href="{{ route('tasks.show', $task->id) }}" class="btn btn-sm btn-info text-white">Xem</a>
                        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-warning">Sửa</a>
                        <form action="{{ route('tasks.destroy', $task->id) }}" method="post"
                            style="display: inline-block;"
                            onsubmit="return confirm('Bạn có chắc muốn xóa task này không?')">
                            @csrf
                            @method('DELETE')
                           <button type="submit" class="btn btn-sm btn-danger">Xóa</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" align="center">Hiện Tại Chưa Có Task Nào!</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <div>
            {{$tasks->links('vendor.pagination.bootstrap-5')}}
        </div>
    </div>
</div>
@endsection

@push('scripts')
   <script>
       $(document).ready(function(){
          $('.change-status').click(function(e){
            e.preventDefault();
            const taskRow = $(this).closest('tr');
            const taskId = taskRow.data('id');
            const newStatus = $(this).data('status');

            $.ajax({
                url: `/tasks/${taskId}/status`,
                type: `patch`,
                data: {
                    status: newStatus,
                    _token: "{{csrf_token()}}",
                },
                success: function (response){
                    if (response.success){
                        const badge = taskRow.find('.badge-status');
                        let badgeText = '';
                        let badgeClass = 'badge ';
                        switch(response.status){
                          case '0':
                            badgeText = 'Chưa Bắt Đầu';
                            badgeClass += 'bg-info';
                          break;
                          case '1':
                            badgeText = 'Đang Làm';
                            badgeClass += 'bg-warning';
                          break;
                          case '2':
                            badgeText = 'Hoàn Thành';
                            badgeClass += 'bg-success';
                          break;
                        }

                        badge.attr('class', badgeClass + ' badge-status').text(badgeText);

                        toastr.success(response.message);
                    }
                },
                error: function(error){
                    toastr.error("Cập Nhật Trạng Thái Thất Bại");
                }
            })
          })
       }) 
   </script> 
@endpush