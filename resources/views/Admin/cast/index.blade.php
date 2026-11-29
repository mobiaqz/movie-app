@extends("Admin.layouts.master")
@section("content")
<div class="card">
    <div class="d-flex justify-content-between align-items-center card-header">
        <h5 class="mb-0">بازیگران و کارگردان‌ها</h5>
        <a href="{{ route('cast.create') }}" class="btn btn-primary">
            <i class="ti ti-plus me-1"></i> افزودن
        </a>
    </div>

    @if (session('status'))
        <div class="alert alert-success m-3">{{ session('status') }}</div>
    @endif

    <div class="table-responsive text-nowrap">
        <table class="table">
            <thead>
                <tr>
                    <th>#</th>
                    <th>تصویر</th>
                    <th>نام کامل</th>
                    <th>نقش</th>
                    <th>توضیحات</th>
                    <th>عملیات</th>
                </tr>
            </thead>
            <tbody class="table-border-bottom-0">
                @forelse($casts as $item)
                <tr>
                    <td>{{ $loop->iteration + ($casts->currentPage() - 1) * $casts->perPage() }}</td>
                    <td>
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}"
                                 alt="{{ $item->full_name }}"
                                 width="50" height="50" style="object-fit: cover;" class="rounded-circle" />
                        @else
                            <img src="{{ asset('storage/cast/images.png') }}"
                                 alt="بدون تصویر"
                                 width="50" height="50" style="object-fit: cover;" class="rounded-circle" />
                        @endif
                    </td>
                    <td><span class="fw-medium">{{ $item->full_name }}</span></td>
                    <td>
                        @if($item->role === 'actor')
                            <span class="badge bg-label-primary">بازیگر</span>
                        @elseif($item->role === 'director')
                            <span class="badge bg-label-warning">کارگردان</span>
                        @endif
                    </td>
                    <td>{{ \Illuminate\Support\Str::limit($item->description, 50) }}</td>
                    <td>
                        <div class="dropdown">
                            <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                <i class="ti ti-dots-vertical"></i>
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item" href="{{ route('cast.edit', $item->id) }}">
                                    <i class="ti ti-pencil me-1"></i> ویرایش
                                </a>
                                <form action="{{ route('cast.destroy', $item->id) }}" method="POST"
                                      onsubmit="return confirm('آیا از حذف این مورد مطمئن هستید؟')">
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
                    <td colspan="6" class="text-center text-muted py-3">هیچ موردی ثبت نشده است.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-3">
        {{ $casts->links() }}
    </div>
</div>
@endsection