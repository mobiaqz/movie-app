@extends("Admin.layouts.master")
@section("content")
    <div class="card">
        <div class="d-flex justify-content-between align-items-center card-header">
            <h5 class="mb-0">نظرات کاربران</h5>
        </div>

        @if (session('status'))
            <div class="alert alert-success m-3">{{ session('status') }}</div>
        @endif

        <div class="table-responsive text-nowrap">
            <table class="table">
                <thead>
                <tr>
                    <th>#</th>
                    <th>کاربر</th>
                    <th>فیلم</th>
                    <th>متن نظر</th>
                    <th>تاریخ</th>
                    <th>عملیات</th>
                </tr>
                </thead>
                <tbody class="table-border-bottom-0">
                @forelse($comments as $item)
                    <tr>
                        <td>{{ $loop->iteration + ($comments->currentPage() - 1) * $comments->perPage() }}</td>
                        <td>{{ $item->user->name ?? '—' }}</td>
                        <td>{{ $item->movie->title ?? '—' }}</td>
                        <td>{{ \Illuminate\Support\Str::limit($item->massage, 60) }}</td>
                        <td>{{ $item->created_at->format('Y/m/d H:i') }}</td>
                        <td>
                            <form action="{{ route('comments.destroy', $item->id) }}" method="POST"
                                  onsubmit="return confirm('آیا از حذف این نظر مطمئن هستید؟')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-label-danger">
                                    <i class="ti ti-trash me-1"></i> حذف
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-3">هیچ نظری ثبت نشده است.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-3">
            {{ $comments->links() }}
        </div>
    </div>
@endsection
