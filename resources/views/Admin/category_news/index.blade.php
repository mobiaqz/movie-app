@extends("Admin.layouts.master")
@section("content")
<div class="card">
    <div class="d-flex justify-content-between align-items-center card-header">
        <h5 class="mb-0">دسته‌بندی اخبار</h5>
        <a href="{{ route('category_news.create') }}" class="btn btn-primary">
            <i class="ti ti-plus me-1"></i> افزودن دسته‌بندی
        </a>
    </div>

    @if (session('status'))
        <div class="alert alert-success m-3">{{ session('status') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger m-3">{{ session('error') }}</div>
    @endif

    <div class="table-responsive text-nowrap">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>عنوان</th>
                    <th>توضیحات</th>
                    <th>تعداد خبر</th>
                    <th>وضعیت</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @forelse($categories as $item)
                <tr>
                    <td>{{ $loop->iteration + ($categories->currentPage() - 1) * $categories->perPage() }}</td>
                    <td><span class="fw-medium">{{ $item->title }}</span></td>
                    <td>{{ $item->description ? \Illuminate\Support\Str::limit($item->description, 50) : '—' }}</td>
                    <td>
                        <span class="badge bg-label-info">{{ $item->news_count }}</span>
                    </td>
                    <td>
                        @if($item->status)
                            <span class="badge bg-label-success">فعال</span>
                        @else
                            <span class="badge bg-label-danger">غیرفعال</span>
                        @endif
                    </td>
                    <td>
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                <i class="ti ti-dots-vertical"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{ route('category_news.edit', $item->id) }}">
                                    <i class="ti ti-pencil me-1"></i> ویرایش
                                </a>
                                <form action="{{ route('category_news.destroy', $item->id) }}" method="POST"
                                      onsubmit="return confirm('آیا از حذف این دسته‌بندی مطمئن هستید؟')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="dropdown-item text-danger">
                                        <i class="ti ti-trash me-1"></i> حذف
                                    </button>
                                </form>
                            </div>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-3">هیچ دسته‌بندی ثبت نشده است.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-3">
        {{ $categories->links() }}
    </div>
</div>
@endsection