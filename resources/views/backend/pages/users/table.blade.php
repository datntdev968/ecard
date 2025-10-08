<div class="ibox-content">
    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th style="width: 3%" class="text-center"><input type="checkbox" id="checkAll"></th>
                <th style="width: 10%"># | Ngày tạo</th>
                <th style="width: 10%">Ảnh đại diện</th>
                <th style="width: 25%">Họ tên</th>
                <th style="width: 25%">Email</th>
                <th>Số điện thoại</th>
                <th style="width: 18%">Hành động</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td class="text-center center-middle"><input type="checkbox" class="checkboxItem"
                            value="{{ $user->id }}"></td>
                    <td class="center-middle">{{ $users->firstItem() + $loop->index }} |
                        {{ $user->created_at->format('d/m/Y') }}
                    </td>
                    <td class="center-middle text-center">
                        <img src="{{ showImage($user->avatar) }}" alt="{{ $user->full_name }}" class="img-thumbnail"
                            style="width: 60px; height: 60px; object-fit: cover; border-radius: 50%;">
                    </td>
                    <td class="center-middle">{{ $user->full_name }}</td>
                    <td class="center-middle">{{ $user->email }}</td>
                    <td class="center-middle">{{ $user->phone }}</td>
                    <td class="center-middle">
                        <button class="btn btn-sm btn-primary btn-show-pass"
                            data-plain_password="{{ $user->plain_password }}">Xem mật khẩu</button>
                        <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-sm btn-warning">
                            <i class="fa fa-edit"></i>
                        </a>
                        <button type="button" data-id="{{ $user->id }}" class="btn btn-sm btn-danger btn-delete">
                            <i class="fa fa-trash"></i>
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

<div class="ibox-footer">
    {{ $users->links() }}
</div>
